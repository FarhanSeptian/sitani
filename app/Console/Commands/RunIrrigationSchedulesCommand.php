<?php

namespace App\Console\Commands;

use App\Models\Device;
use App\Models\Schedule;
use App\Models\SensorReading;
use App\Models\ValveLog;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use PhpMqtt\Client\ConnectionSettings;
use PhpMqtt\Client\MqttClient;

class RunIrrigationSchedulesCommand extends Command
{
    protected $signature = 'sitani:run-schedules';
    protected $description = 'Execute active watering schedules with online weather rain check and soil moisture interlock';

    public function handle(): int
    {
        $nowWib = now('Asia/Jakarta');
        $currentHm = $nowWib->format('H:i');
        $dateHmKey = $nowWib->format('Ymd_Hi');

        $schedules = Schedule::with('device')
            ->where('is_active', true)
            ->get()
            ->filter(fn (Schedule $s) => substr($s->time, 0, 5) === $currentHm);

        if ($schedules->isEmpty()) {
            return 0;
        }

        $weatherStatus = $this->checkOnlineRainStatus();

        foreach ($schedules as $schedule) {
            $device = $schedule->device;
            if (!$device) {
                continue;
            }

            // Pastikan setiap jadwal hanya dieksekusi maksimal 1x per menit
            $lockKey = "sitani_sched_run_{$device->id}_{$schedule->id}_{$dateHmKey}";
            if (!Cache::add($lockKey, true, 90)) {
                continue;
            }

            if ($device->auto_irrigation === false) {
                continue;
            }

            // Jika pompa sudah menyala, tidak perlu memicu ulang
            if ((int) $device->pump_status === 1 && $device->pump_turn_off_at && now()->lt($device->pump_turn_off_at)) {
                continue;
            }

            // Lapis 1: Cek cuaca hujan online (Open-Meteo Air Naningan)
            if ($weatherStatus['is_raining']) {
                $this->logSkipped($device, "Dilewati: Hujan ({$weatherStatus['reason']})", 'Cuaca Online', "Jadwal {$currentHm} WIB");
                continue;
            }

            // Lapis 2: Cek kelembapan tanah terbaru (Soil 7-in-1)
            $threshold = (float) ($device->soil_threshold ?? 45);
            $latestReading = SensorReading::where('device_id', $device->id)
                ->where('created_at', '>=', now()->subMinutes(30))
                ->latest('created_at')
                ->first();

            if ($latestReading && $latestReading->moisture >= $threshold) {
                $moistStr = number_format((float) $latestReading->moisture, 1);
                $this->logSkipped($device, "Dilewati: Tanah Basah ({$moistStr}% >= {$threshold}%)", 'Sensor Tanah', "Jadwal {$currentHm} WIB");
                continue;
            }

            // Jika perangkat sedang offline, serahkan ke logika lokal RTC DS3231 di ESP32
            if (!$device->isOnline()) {
                $this->logSkipped($device, 'Menunggu RTC Lokal (Offline)', 'Jadwal Server', "Jadwal {$currentHm} WIB");
                continue;
            }

            $durationMin = max(1, (int) ($schedule->duration_minutes ?? 15));
            $this->activatePump($device, $durationMin, $currentHm);
        }

        return 0;
    }

    /** Periksa apakah wilayah kebun (Air Naningan) sedang hujan via Open-Meteo API. */
    private function checkOnlineRainStatus(): array
    {
        return Cache::remember('sitani_open_meteo_rain_now', 180, function () {
            try {
                $response = Http::timeout(5)->get('https://api.open-meteo.com/v1/forecast', [
                    'latitude' => -5.35,
                    'longitude' => 104.65,
                    'current' => 'rain,precipitation,weather_code',
                    'timezone' => 'Asia/Jakarta',
                ]);

                if (!$response->successful()) {
                    return ['is_raining' => false, 'reason' => 'weather_unavailable'];
                }

                $current = $response->json('current', []);
                $rain = (float) ($current['rain'] ?? 0);
                $precip = (float) ($current['precipitation'] ?? 0);
                $code = (int) ($current['weather_code'] ?? 0);

                // WMO codes >= 51 menandakan gerimis / hujan / badai petir
                if ($rain > 0.1 || $precip > 0.1 || ($code >= 51 && $code <= 99)) {
                    return [
                        'is_raining' => true,
                        'reason' => "rain={$rain}mm, code={$code}",
                    ];
                }
            } catch (\Throwable $e) {
                Log::warning('Open-Meteo rain check failed: ' . $e->getMessage());
            }

            return ['is_raining' => false, 'reason' => 'clear'];
        });
    }

    private function logSkipped(Device $device, string $durationLabel, string $source, string $triggeredBy): void
    {
        ValveLog::create([
            'device_id' => $device->id,
            'device_code' => $device->device_code,
            'status' => 'OFF',
            'duration' => $durationLabel,
            'source' => $source,
            'triggered_by' => $triggeredBy,
            'started_at' => now(),
            'stopped_at' => now(),
        ]);
    }

    private function activatePump(Device $device, int $durationMinutes, string $timeLabel): void
    {
        $device->update([
            'pump_status' => 1,
            'pump_duration' => $durationMinutes,
            'pump_turn_off_at' => now()->addMinutes($durationMinutes),
        ]);

        ValveLog::create([
            'device_id' => $device->id,
            'device_code' => $device->device_code,
            'status' => 'ON',
            'duration' => "{$durationMinutes} menit",
            'source' => 'Jadwal Otomatis',
            'triggered_by' => "Timer {$timeLabel} WIB",
            'started_at' => now(),
        ]);

        try {
            $mqttHost = env('MQTT_HOST', '127.0.0.1');
            $mqttPort = (int) env('MQTT_PORT', 1883);
            $mqtt = new MqttClient($mqttHost, $mqttPort, 'sitani_sched_exec_' . uniqid());
            $settings = (new ConnectionSettings)->setKeepAliveInterval(10);
            $mqtt->connect($settings, true);

            $payload = json_encode([
                'device_id' => $device->device_code,
                'command' => 'ON',
                'duration' => $durationMinutes * 60,
                'user' => "Jadwal {$timeLabel} WIB",
                'timestamp' => now()->toISOString(),
            ]);

            $mqtt->publish('sitani/kebun1/pump/command', $payload, 0);
            $mqtt->disconnect();
        } catch (\Throwable $e) {
            Log::warning("Gagal publish jadwal pompa MQTT: " . $e->getMessage());
        }
    }
}
