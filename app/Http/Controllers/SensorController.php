<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Device;
use App\Models\SensorReading;
use App\Models\ValveLog;
use Symfony\Component\HttpFoundation\StreamedResponse;

class SensorController extends Controller
{
    // Menerima data POST dari ESP32 (Mendukung Sensor Tanah 7-in-1 RS485 Modbus)
    public function store(Request $request)
    {
        $request->validate([
            'device_code' => 'required|exists:devices,device_code',
            'moisture' => 'required|numeric',
            'temperature' => 'required|numeric',
            'ec' => 'required|numeric',
            'ph' => 'nullable|numeric',
            'nitrogen' => 'nullable|numeric',
            'phosphorus' => 'nullable|numeric',
            'potassium' => 'nullable|numeric',
        ]);

        $device = Device::where('device_code', $request->device_code)->first();

        $reading = SensorReading::create([
            'device_id' => $device->id,
            'moisture' => $request->moisture,
            'temperature' => $request->temperature,
            'ec' => $request->ec,
            'ph' => $request->input('ph'),
            'nitrogen' => $request->input('nitrogen'),
            'phosphorus' => $request->input('phosphorus'),
            'potassium' => $request->input('potassium'),
        ]);

        $device->update([
            'status' => 'online',
            'last_seen' => now(),
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Data sensor 7-in-1 Modbus berhasil disimpan!',
            'data' => $reading
        ], 200);
    }

    // Mengambil data sensor terbaru 7-in-1 untuk kartu dashboard secara Real-time
    public function getLatest(Request $request)
    {
        $deviceCode = $request->query('device_code', 'SITANI-01');
        $device = Device::where('device_code', $deviceCode)->first();

        if (!$device) {
            return response()->json([
                'status' => 'error',
                'message' => 'Device not found',
                'device_code' => $deviceCode,
            ], 404);
        }

        $latest = SensorReading::where('device_id', $device->id)->latest()->first();
        $isOnline = $device->isOnline();
        $hasFreshNetworkStatus = $device->hasFreshNetworkStatus();
        $dataFreshnessWindow = max(90, ((int) ($device->interval_sec ?? 30) * 2) + 15);
        $now = now();
        $hasFreshSensorData = $isOnline
            && $latest !== null
            && $latest->created_at->greaterThanOrEqualTo($now->copy()->subSeconds($dataFreshnessWindow))
            && $latest->created_at->lessThanOrEqualTo($now);

        $rssi = $hasFreshNetworkStatus ? $device->wifi_rssi : null;
        $wifiStrength = 'Belum ada data';
        if ($rssi !== null) {
            $wifiStrength = match (true) {
                $rssi < -80 => 'Lemah',
                $rssi < -70 => 'Cukup',
                $rssi < -60 => 'Bagus',
                default => 'Sangat Baik',
            };
        }

        return response()->json([
            'status' => 'success',
            'device_code' => $device->device_code,
            'is_online' => $isOnline,
            'last_seen' => $device->last_seen
                ? $device->last_seen->format('d M Y, H:i:s') . ' WIB'
                : 'Belum pernah aktif',
            'last_seen_diff' => $device->isOnline()
                ? $device->last_seen->diffForHumans()
                : 'Offline',
            'data_available' => $latest !== null,
            'data_is_fresh' => $hasFreshSensorData,
            'data_updated_at' => $latest
                ? $latest->created_at->format('d M Y, H:i:s') . ' WIB'
                : null,
            'data_updated_diff' => $latest?->created_at?->diffForHumans(),
            'available_parameters' => [
                'moisture' => $latest !== null && $latest->moisture !== null,
                'temperature' => $latest !== null && $latest->temperature !== null,
                'ec' => $latest !== null && $latest->ec !== null,
                'ph' => $latest !== null && $latest->ph !== null,
                'nitrogen' => $latest !== null && $latest->nitrogen !== null,
                'phosphorus' => $latest !== null && $latest->phosphorus !== null,
                'potassium' => $latest !== null && $latest->potassium !== null,
            ],
            'wifi' => [
                'ssid_configured' => $device->wifi_ssid,
                'available' => $hasFreshNetworkStatus,
                'rssi' => $rssi,
                'strength' => $wifiStrength,
            ],
            'ip_address' => $hasFreshNetworkStatus ? $device->ip_address : null,
            'mac_address' => $hasFreshNetworkStatus ? $device->mac_address : null,
            'firmware_version' => $hasFreshNetworkStatus ? $device->firmware_version : null,
            // 7 Parameter Modbus RS485 Sensor Tanah Kopi
            'moisture' => $latest?->moisture !== null ? round($latest->moisture, 1) : 0,
            'temperature' => $latest?->temperature !== null ? round($latest->temperature, 1) : 0,
            'ec' => $latest?->ec !== null ? round($latest->ec, 0) : 0,
            'ph' => $latest?->ph !== null ? round($latest->ph, 1) : 0,
            'nitrogen' => $latest?->nitrogen !== null ? round($latest->nitrogen, 0) : 0,
            'phosphorus' => $latest?->phosphorus !== null ? round($latest->phosphorus, 0) : 0,
            'potassium' => $latest?->potassium !== null ? round($latest->potassium, 0) : 0,
            // Status Pompa & Jadwal
            'pump_status' => (int)($device->pump_status ?? 0),
            'pump_duration' => $device->pump_duration ?? null,
            'pump_turn_off_at' => $device->pump_turn_off_at ? $device->pump_turn_off_at->format('H:i') : null,
            'auto_irrigation' => (bool)($device->auto_irrigation ?? true),
        ], 200);
    }

    // Mengambil riwayat data sensor untuk Chart.js (dengan filter: 1d, 7d, 30d)
    public function getHistory(Request $request)
    {
        $deviceCode = $request->query('device_code', 'SITANI-01');
        $range = $request->query('range', '1d'); // Pilihan: '1d', '7d', '30d'

        $query = SensorReading::whereHas('device', function ($q) use ($deviceCode) {
            $q->where('device_code', $deviceCode);
        });

        // Terapkan filter rentang waktu
        if ($range === '7d' || $range === '7days') {
            $query->where('created_at', '>=', now()->subDays(7));
            $dateFormat = 'd M H:i';
            $limit = 70;
        } elseif ($range === '30d' || $range === '1month') {
            $query->where('created_at', '>=', now()->subDays(30));
            $dateFormat = 'd M';
            $limit = 100;
        } else {
            // Default: 1 hari (24 Jam Terakhir)
            $query->where('created_at', '>=', now()->subHours(24));
            $dateFormat = 'H:i';
            $limit = 40;
        }

        $readings = $query->orderBy('created_at', 'desc')->take($limit)->get()->reverse()->values();

        $labels = $readings->map(function ($item) use ($dateFormat) {
            return $item->created_at->format($dateFormat);
        });

        return response()->json([
            'status' => 'success',
            'range' => $range,
            'labels' => $labels,
            'data' => [
                'moisture' => $readings->pluck('moisture'),
                'temperature' => $readings->pluck('temperature'),
                'ec' => $readings->pluck('ec'),
                'ph' => $readings->map(fn($r) => $r->ph ?? 0),
                'nitrogen' => $readings->map(fn($r) => $r->nitrogen ?? 0),
                'phosphorus' => $readings->map(fn($r) => $r->phosphorus ?? 0),
                'potassium' => $readings->map(fn($r) => $r->potassium ?? 0),
            ]
        ]);
    }

    // Mengambil Log Riwayat Penyiraman Real-time (Valve Logs)
    public function getValveLogs(Request $request, $code = 'SITANI-01')
    {
        $deviceCode = $request->query('device_code', $code);
        $device = Device::where('device_code', $deviceCode)->first();

        if (!$device) {
            return response()->json(['status' => 'error', 'message' => 'Device not found'], 404);
        }

        $logs = ValveLog::where(function ($query) use ($device, $deviceCode) {
            $query->where('device_id', $device->id)
                ->orWhere('device_code', $deviceCode);
        })
            ->orderByDesc('started_at')
            ->orderByDesc('created_at')
            ->take(10)
            ->get();

        $formatted = $logs->map(function ($log) {
            return [
                'id' => $log->id,
                'time' => $log->started_at ? $log->started_at->format('d M, H:i') . ' WIB' : $log->created_at->format('d M, H:i') . ' WIB',
                'duration' => $log->duration ?? '15 menit',
                'source' => $log->source ?? 'IoT Otomatis',
                'triggered_by' => $log->triggered_by ?? '-',
                'status' => $log->status ?? 'OFF',
            ];
        });

        return response()->json([
            'status' => 'success',
            'logs' => $formatted
        ]);
    }

    // Dipanggil oleh ESP32 untuk cek status pompa
    public function getPumpStatus($code)
    {
        $device = Device::where('device_code', $code)->first();

        if (!$device) {
            return response()->json(['message' => 'Device not found'], 404);
        }

        return response()->json([
            'device_code' => $device->device_code,
            'pump_status' => (int)($device->pump_status ?? 0)
        ]);
    }

    // Dipanggil dari Web Dashboard saat tombol pompa diklik (ON / OFF)
    public function updatePumpStatus(Request $request)
    {
        $request->validate([
            'device_code' => 'required|exists:devices,device_code',
            'pump_status' => 'required|in:0,1',
            'duration' => 'nullable|integer|min:1' // durasi dalam menit
        ]);

        $device = Device::where('device_code', $request->device_code)->first();
        $device->pump_status = (int)$request->pump_status;
        $duration = $request->duration ? (int)$request->duration : 15;

        if ($request->pump_status == 1) {
            $device->pump_duration = $duration;
            $device->pump_turn_off_at = now()->addMinutes($duration);

            ValveLog::create([
                'device_id' => $device->id,
                'device_code' => $device->device_code,
                'status' => 'ON',
                'duration' => $duration . ' menit',
                'source' => 'Manual Web Admin',
                'triggered_by' => auth()->check() ? auth()->user()->name : 'Admin Irigasi',
                'started_at' => now(),
            ]);
        } else {
            $device->pump_duration = null;
            $device->pump_turn_off_at = null;

            ValveLog::create([
                'device_id' => $device->id,
                'device_code' => $device->device_code,
                'status' => 'OFF',
                'duration' => 'Dimatikan Manual',
                'source' => 'Manual Web Admin',
                'triggered_by' => auth()->check() ? auth()->user()->name : 'Admin Irigasi',
                'started_at' => now(),
                'stopped_at' => now(),
            ]);
        }

        $device->save();

        return response()->json([
            'status' => 'success',
            'message' => $request->pump_status == 1
                ? "Pompa Booster berhasil dinyalakan selama {$duration} menit!"
                : "Pompa Booster berhasil dimatikan.",
            'pump_status' => (int)$device->pump_status
        ]);
    }

    // Unduh Data Sensor 7-in-1 dalam format CSV
    public function exportCsv(Request $request)
    {
        $deviceCode = $request->query('device_code', 'SITANI-01');
        $fileName = 'sitani-sensor-7in1-' . $deviceCode . '-' . now()->format('Ymd_His') . '.csv';

        $readings = SensorReading::whereHas('device', function ($q) use ($deviceCode) {
            $q->where('device_code', $deviceCode);
        })->orderBy('created_at', 'desc')->get();

        $headers = [
            "Content-type" => "text/csv; charset=UTF-8",
            "Content-Disposition" => "attachment; filename={$fileName}",
            "Pragma" => "no-cache",
            "Cache-Control" => "must-revalidate, post-check=0, pre-check=0",
            "Expires" => "0"
        ];

        $callback = function () use ($readings, $deviceCode) {
            $file = fopen('php://output', 'w');
            // Menulis UTF-8 BOM untuk kompatibilitas Microsoft Excel
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));

            // Header kolom CSV
            fputcsv($file, [
                'ID',
                'Waktu Pengukuran (WIB)',
                'Kode Perangkat',
                'Kelembapan Tanah (% VWC)',
                'Suhu Tanah (°C)',
                'Daya Hantar EC (µS/cm)',
                'Derajat Keasaman (pH)',
                'Nitrogen N (mg/kg)',
                'Fosfor P (mg/kg)',
                'Kalium K (mg/kg)'
            ]);

            foreach ($readings as $row) {
                fputcsv($file, [
                    $row->id,
                    $row->created_at->format('Y-m-d H:i:s'),
                    $deviceCode,
                    $row->moisture,
                    $row->temperature,
                    $row->ec,
                    $row->ph ?? 6.2,
                    $row->nitrogen ?? 45,
                    $row->phosphorus ?? 32,
                    $row->potassium ?? 58,
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    // Dipanggil oleh ESP32 untuk mengambil konfigurasi perangkat (WiFi, MQTT, Threshold, OTA)
    public function getDeviceConfig($code)
    {
        $device = Device::where('device_code', $code)->first();

        if (!$device) {
            return response()->json(['status' => 'error', 'message' => 'Device not found'], 404);
        }

        $activeFirmware = \App\Models\Firmware::where('is_active', true)->latest()->first()
            ?? \App\Models\Firmware::latest()->first();

        return response()->json([
            'status' => 'success',
            'device_code' => $device->device_code,
            'name' => $device->name,
            'location' => $device->location,
            'wifi' => [
                'ssid' => $device->wifi_ssid,
                'password' => $device->wifi_password,
                'backup_ssid' => $device->wifi_backup_ssid,
                'backup_password' => $device->wifi_backup_password,
                'mode' => $device->wifi_mode ?? 'sta',
            ],
            'mqtt' => [
                'server' => $device->mqtt_server,
                'port' => $device->mqtt_port ?? 1883,
                'user' => $device->mqtt_user,
                'pass' => $device->mqtt_pass,
            ],
            'telemetry' => [
                'interval_sec' => $device->interval_sec ?? 30,
            ],
            'irrigation' => [
                'soil_threshold' => $device->soil_threshold ?? 45,
                'soil_target' => $device->soil_target ?? 75,
                'auto_irrigation' => (bool)$device->auto_irrigation,
                'duration_min' => $device->irrigation_duration ?? 15,
            ],
            // Parameter Modbus RS485 Ambang Batas
            'sensor_7in1_limits' => [
                'ph_min' => $device->ph_min ?? 5.5,
                'ph_max' => $device->ph_max ?? 6.5,
                'temp_max' => $device->temp_max ?? 35.0,
                'ec_min' => $device->ec_min ?? 300,
                'ec_max' => $device->ec_max ?? 1500,
                'nitrogen_target' => $device->nitrogen_target ?? 40,
                'phosphorus_target' => $device->phosphorus_target ?? 30,
                'potassium_target' => $device->potassium_target ?? 50,
            ],
            'pump_status' => (int)($device->pump_status ?? 0),
            'pending_command' => $device->pending_command,
            'active_firmware' => $activeFirmware ? [
                'version' => $activeFirmware->version,
                'download_url' => asset('storage/' . $activeFirmware->file_path),
                'file_size' => $activeFirmware->file_size,
            ] : null,
        ]);
    }

    // Dipanggil oleh ESP32 untuk pembaruan status heartbeat telemetri (IP, RSSI, MAC, Firmware)
    public function updateDeviceStatus(Request $request, $code)
    {
        $device = Device::where('device_code', $code)->first();

        if (!$device) {
            return response()->json(['status' => 'error', 'message' => 'Device not found'], 404);
        }

        $updateData = [
            'status' => 'online',
            'last_seen' => now(),
        ];

        $hasNetworkStatus = $request->filled('wifi_rssi')
            && $request->filled('ip_address')
            && $request->filled('mac_address');

        if ($request->filled('wifi_rssi')) {
            $updateData['wifi_rssi'] = (int)$request->wifi_rssi;
        }
        if ($request->filled('ip_address')) {
            $updateData['ip_address'] = $request->ip_address;
        }
        if ($request->filled('mac_address')) {
            $updateData['mac_address'] = $request->mac_address;
        }
        if ($request->filled('firmware_version')) {
            $updateData['firmware_version'] = $request->firmware_version;
        }
        if ($hasNetworkStatus) {
            $updateData['network_status_at'] = now();
        }
        if ($request->filled('cleared_command') && $request->cleared_command === $device->pending_command) {
            $updateData['pending_command'] = null;
        }

        $device->update($updateData);

        return response()->json([
            'status' => 'success',
            'message' => 'Status perangkat berhasil diperbarui',
            'pending_command' => $device->pending_command,
        ]);
    }

    public function processLogin(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (auth()->attempt($credentials)) {
            $request->session()->regenerate();

            $user = auth()->user();
            if ($user->role === 'admin') {
                return redirect()->intended('/admin/dashboard');
            }

            return redirect()->intended('/dashboard');
        }

        return back()->withErrors([
            'email' => 'Email atau kata sandi salah.',
        ])->onlyInput('email');
    }
}
