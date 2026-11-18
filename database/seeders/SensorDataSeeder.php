<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Device;
use App\Models\SensorReading;
use App\Models\ValveLog;
use App\Models\Schedule;

class SensorDataSeeder extends Seeder
{
    public function run(): void
    {
        $device = Device::firstOrCreate(['device_code' => 'SITANI-01'], [
            'name' => 'ESP32-S3 Node Kebun Kopi',
            'location' => 'Blok A - Kebun Robusta Naningan',
            'status' => 'online',
            'wifi_ssid' => 'SITANI_Coffee_Router',
            'wifi_rssi' => -62,
            'ip_address' => '192.168.1.105',
            'firmware_version' => 'v1.0.0',
            'last_seen' => now(),
        ]);

        if (SensorReading::count() === 0) {
            $now = now();
            for ($i = 30; $i >= 0; $i--) {
                for ($h = 0; $h < 24; $h += 3) {
                    $time = $now->copy()->subDays($i)->startOfDay()->addHours($h);
                    if ($time->isFuture()) continue;

                    $moisture = round(48 + sin($h / 2.5) * 10 + rand(-2, 3), 1);
                    $temp = round(24.5 + cos($h / 3.5) * 3.5 + rand(-1, 1), 1);
                    $ec = rand(450, 580);
                    $ph = round(6.0 + (rand(-3, 3) * 0.1), 1);
                    $n = rand(42, 58);
                    $p = rand(28, 38);
                    $k = rand(52, 68);

                    SensorReading::create([
                        'device_id' => $device->id,
                        'moisture' => max(20, min(95, $moisture)),
                        'temperature' => $temp,
                        'ec' => $ec,
                        'ph' => $ph,
                        'nitrogen' => $n,
                        'phosphorus' => $p,
                        'potassium' => $k,
                        'created_at' => $time,
                        'updated_at' => $time,
                    ]);
                }
            }
        }

        if (ValveLog::count() === 0) {
            ValveLog::create([
                'device_id' => $device->id,
                'device_code' => $device->device_code,
                'status' => 'OFF',
                'duration' => '15 menit',
                'source' => 'IoT Otomatis',
                'triggered_by' => 'Sensor Kelembapan (< 45%)',
                'started_at' => now()->subHours(4),
                'stopped_at' => now()->subHours(4)->addMinutes(15),
            ]);
            ValveLog::create([
                'device_id' => $device->id,
                'device_code' => $device->device_code,
                'status' => 'OFF',
                'duration' => '20 menit',
                'source' => 'Jadwal Pagi',
                'triggered_by' => 'Timer Otomatis',
                'started_at' => now()->subHours(12),
                'stopped_at' => now()->subHours(12)->addMinutes(20),
            ]);
            ValveLog::create([
                'device_id' => $device->id,
                'device_code' => $device->device_code,
                'status' => 'OFF',
                'duration' => '30 menit',
                'source' => 'Manual Web',
                'triggered_by' => 'Admin SITANI',
                'started_at' => now()->subDay(),
                'stopped_at' => now()->subDay()->addMinutes(30),
            ]);
        }

        if (Schedule::count() === 0) {
            Schedule::create([
                'device_id' => $device->id,
                'time' => '06:30',
                'duration_minutes' => 15,
                'is_active' => true,
            ]);
            Schedule::create([
                'device_id' => $device->id,
                'time' => '16:30',
                'duration_minutes' => 20,
                'is_active' => true,
            ]);
        }
    }
}
