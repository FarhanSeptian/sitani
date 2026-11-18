<?php

namespace App\Http\Controllers;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use App\Models\Device;
use App\Models\Firmware;
use App\Models\SensorReading;
use App\Models\ValveLog;
use App\Models\Schedule;
use App\Models\User;

class AdminController extends Controller
{
    // Halaman Dashboard Utama Khusus Admin
    public function index(Request $request)
    {
        $devices = Device::all();

        // Pastikan minimal ada 1 perangkat jika database belum terisi
        if ($devices->isEmpty()) {
            Device::create([
                'device_code' => 'SITANI-01',
                'name' => 'ESP32-S3 Node Kebun Kopi',
                'location' => 'Blok A - Kebun Robusta Naningan',
                'wifi_ssid' => 'SITANI_Coffee_Router',
                'wifi_password' => 'airnaningan2026',
                'wifi_backup_ssid' => 'Hotspot_Mandor_Tani',
                'wifi_backup_password' => 'kopi12345',
                'wifi_mode' => 'sta',
                'mqtt_server' => 'mqtt.sitani.id',
                'mqtt_port' => 1883,
                'interval_sec' => 30,
                'soil_threshold' => 45,
                'soil_target' => 75,
                'ph_min' => 5.5,
                'ph_max' => 6.5,
                'temp_max' => 35.0,
                'ec_min' => 300,
                'ec_max' => 1500,
                'nitrogen_target' => 40,
                'phosphorus_target' => 30,
                'potassium_target' => 50,
                'auto_irrigation' => true,
                'irrigation_duration' => 15,
                'firmware_version' => 'v1.0.0',
                'status' => 'offline',
            ]);
            $devices = Device::all();
        }

        // Perangkat yang sedang dipilih di panel pengaturan
        $selectedCode = $request->query('device_code', $devices->first()->device_code);
        $selectedDevice = $devices->where('device_code', $selectedCode)->first() ?? $devices->first();

        // Daftar firmware dan firmware aktif
        $firmwares = Firmware::orderBy('created_at', 'desc')->get();
        $activeFirmware = Firmware::where('is_active', true)->latest()->first() ?? Firmware::latest()->first();

        // Statistik dashboard
        $totalDevices = $devices->count();
        $onlineDevices = $devices->filter(fn (Device $device) => $device->isOnline())->count();
        $totalUsers = User::count();

        // Data sensor terakhir (Modbus 7-in-1)
        $latestReading = SensorReading::where('device_id', $selectedDevice->id)->latest()->first();

        // Riwayat penyiraman real-time
        $valveLogs = ValveLog::where(function ($query) use ($selectedDevice) {
            $query->where('device_id', $selectedDevice->id)
                ->orWhere('device_code', $selectedDevice->device_code);
        })->latest('started_at')->take(10)->get();

        // Jadwal otomatis
        $schedules = Schedule::orderBy('time', 'asc')->get();

        return view('admin.dashboard', compact(
            'totalDevices',
            'onlineDevices',
            'totalUsers',
            'latestReading',
            'valveLogs',
            'devices',
            'selectedDevice',
            'firmwares',
            'activeFirmware',
            'schedules'
        ));
    }

    // Update Konfigurasi Perangkat (WiFi, MQTT, Sensor 7-in-1, Otomatisasi)
    public function updateDeviceConfig(Request $request, $id)
    {
        $device = Device::findOrFail($id);

        $validated = $request->validate([
            'name' => 'nullable|string|max:100',
            'location' => 'nullable|string|max:150',
            'wifi_ssid' => 'required|string|max:100',
            'wifi_password' => 'nullable|string|max:100',
            'wifi_backup_ssid' => 'nullable|string|max:100',
            'wifi_backup_password' => 'nullable|string|max:100',
            'wifi_mode' => 'required|in:sta,ap,both',
            'mqtt_server' => 'required|string|max:150',
            'mqtt_port' => 'required|integer|min:1|max:65535',
            'mqtt_user' => 'nullable|string|max:100',
            'mqtt_pass' => 'nullable|string|max:100',
            'interval_sec' => 'required|integer|min:5|max:3600',
            'soil_threshold' => 'required|integer|min:0|max:100',
            'soil_target' => 'required|integer|min:0|max:100',
            'ph_min' => 'nullable|numeric|min:3|max:10',
            'ph_max' => 'nullable|numeric|min:3|max:10',
            'temp_max' => 'nullable|numeric|min:10|max:60',
            'ec_min' => 'nullable|numeric|min:0|max:5000',
            'ec_max' => 'nullable|numeric|min:0|max:5000',
            'nitrogen_target' => 'nullable|numeric|min:0|max:300',
            'phosphorus_target' => 'nullable|numeric|min:0|max:300',
            'potassium_target' => 'nullable|numeric|min:0|max:300',
            'auto_irrigation' => 'nullable|boolean',
            'irrigation_duration' => 'required|integer|min:1|max:120',
        ]);

        $validated['auto_irrigation'] = $request->has('auto_irrigation');

        $device->update($validated);

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'status' => 'success',
                'message' => "Pengaturan alat & parameter 7-in-1 [{$device->device_code}] berhasil disimpan!",
                'device' => $device
            ]);
        }

        return redirect()->to(route('admin.dashboard') . '?tab=pengaturan&device_code=' . $device->device_code)
            ->with('success', "Pengaturan alat & parameter 7-in-1 [{$device->device_code}] berhasil disimpan!");
    }

    // Kirim Perintah Jarak Jauh ke ESP32 (Reboot, OTA Trigger, Reset, Sinkronisasi)
    public function sendDeviceCommand(Request $request, $id)
    {
        $device = Device::findOrFail($id);

        $request->validate([
            'command' => 'required|in:reboot,ota,reset_defaults,sync'
        ]);

        $command = $request->command;
        $message = '';

        if ($command === 'reset_defaults') {
            $device->update([
                'wifi_ssid' => 'SITANI_Coffee_Router',
                'wifi_password' => 'airnaningan2026',
                'wifi_backup_ssid' => null,
                'wifi_backup_password' => null,
                'wifi_mode' => 'sta',
                'mqtt_server' => 'mqtt.sitani.id',
                'mqtt_port' => 1883,
                'interval_sec' => 30,
                'soil_threshold' => 45,
                'soil_target' => 75,
                'ph_min' => 5.5,
                'ph_max' => 6.5,
                'temp_max' => 35.0,
                'ec_min' => 300,
                'ec_max' => 1500,
                'nitrogen_target' => 40,
                'phosphorus_target' => 30,
                'potassium_target' => 50,
                'auto_irrigation' => true,
                'irrigation_duration' => 15,
                'pending_command' => 'reset_defaults'
            ]);
            $message = "Pengaturan alat [{$device->device_code}] berhasil direset ke setelan pabrik.";
        } elseif ($command === 'reboot') {
            $device->update(['pending_command' => 'reboot']);
            $message = "Perintah REBOOT telah dikirim ke perangkat [{$device->device_code}]. Perangkat akan merestart.";
        } elseif ($command === 'ota') {
            $device->update(['pending_command' => 'ota']);
            $message = "Sinyal OTA UPDATE telah dikirim ke perangkat [{$device->device_code}]. Perangkat akan mengunduh firmware terbaru.";
        } elseif ($command === 'sync') {
            $device->update(['pending_command' => 'sync', 'last_seen' => now()]);
            $message = "Perintah FORCE SYNC telah dikirim ke perangkat [{$device->device_code}].";
        }

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'status' => 'success',
                'message' => $message,
                'command' => $command
            ]);
        }

        return redirect()->to(route('admin.dashboard') . '?tab=pengaturan&device_code=' . $device->device_code)
            ->with('success', $message);
    }

    // Menambah Perangkat Baru
    public function storeDevice(Request $request)
    {
        $request->validate([
            'device_code' => 'required|string|max:50|unique:devices,device_code',
            'name' => 'nullable|string|max:100',
            'location' => 'required|string|max:150',
        ]);

        $device = Device::create([
            'device_code' => strtoupper(trim($request->device_code)),
            'name' => $request->name ?? ('Node ' . strtoupper(trim($request->device_code))),
            'location' => $request->location,
            'wifi_ssid' => 'SITANI_Coffee_Router',
            'wifi_password' => 'airnaningan2026',
            'wifi_mode' => 'sta',
            'mqtt_server' => 'mqtt.sitani.id',
            'mqtt_port' => 1883,
            'interval_sec' => 30,
            'soil_threshold' => 45,
            'soil_target' => 75,
            'ph_min' => 5.5,
            'ph_max' => 6.5,
            'temp_max' => 35.0,
            'ec_min' => 300,
            'ec_max' => 1500,
            'nitrogen_target' => 40,
            'phosphorus_target' => 30,
            'potassium_target' => 50,
            'auto_irrigation' => true,
            'irrigation_duration' => 15,
            'firmware_version' => 'v1.0.0',
            'status' => 'offline',
        ]);

        return redirect()->to(route('admin.dashboard') . '?tab=pengaturan&device_code=' . $device->device_code)
            ->with('success', "Perangkat [{$device->device_code}] berhasil didaftarkan ke sistem!");
    }

    // Hapus Perangkat
    public function deleteDevice($id)
    {
        $device = Device::findOrFail($id);

        if (Device::count() <= 1) {
            return back()->with('error', 'Tidak dapat menghapus satu-satunya perangkat utama!');
        }

        $code = $device->device_code;
        $device->delete();

        return redirect()->to(route('admin.dashboard') . '?tab=pengaturan')
            ->with('success', "Perangkat [{$code}] berhasil dihapus dari sistem.");
    }

    // Tambah Jadwal Penyiraman Baru
    public function storeSchedule(Request $request): RedirectResponse
    {
        $request->validate([
            'time' => 'required',
            'duration_minutes' => 'nullable|integer|min:1|max:180',
            'device_code' => 'sometimes|required|exists:devices,device_code',
        ]);

        $deviceCode = request()->routeIs('petani.schedules.*')
            ? 'SITANI-01'
            : $request->input('device_code');
        $device = $deviceCode
            ? Device::query()->where('device_code', $deviceCode)->firstOrFail()
            : Device::query()->firstOrFail();

        Schedule::create([
            'device_id' => $device->id,
            'time' => $request->time,
            'duration_minutes' => $request->duration_minutes ?? 15,
            'is_active' => true,
        ]);

        return redirect()->to($this->scheduleDashboardUrl())
            ->with('success', "Jadwal penyiraman pukul {$request->time} WIB berhasil ditambahkan!");
    }

    // Toggle Aktif / Nonaktif Jadwal
    public function toggleSchedule(int $id): RedirectResponse
    {
        $schedule = $this->findScheduleForCurrentDashboard($id);
        $schedule->is_active = !$schedule->is_active;
        $schedule->save();

        return redirect()->to($this->scheduleDashboardUrl())
            ->with('success', "Status jadwal pukul {$schedule->time} WIB diperbarui.");
    }

    // Hapus Jadwal
    public function deleteSchedule(int $id): RedirectResponse
    {
        $schedule = $this->findScheduleForCurrentDashboard($id);
        $time = $schedule->time;
        $schedule->delete();

        return redirect()->to($this->scheduleDashboardUrl())
            ->with('success', "Jadwal pukul {$time} WIB berhasil dihapus.");
    }

    private function findScheduleForCurrentDashboard(int $id): Schedule
    {
        if (request()->routeIs('petani.schedules.*')) {
            return Schedule::query()
                ->whereHas('device', fn (Builder $query) => $query->where('device_code', 'SITANI-01'))
                ->findOrFail($id);
        }

        return Schedule::query()->findOrFail($id);
    }

    private function scheduleDashboardUrl(): string
    {
        $route = request()->routeIs('petani.schedules.*')
            ? 'petani.dashboard'
            : 'admin.dashboard';

        return route($route) . '?tab=jadwal';
    }
}
