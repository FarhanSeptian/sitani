<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SensorReading;
use App\Models\Device;

class SensorController extends Controller
{
    public function store(Request $request)
    {
        // Validasi data kiriman dari ESP32-S3
        $validated = $request->validate([
            'device_code' => 'required|string',
            'moisture' => 'required|numeric',
            'temperature' => 'required|numeric',
            'ec' => 'required|integer',
            'ph' => 'required|numeric',
            'nitrogen' => 'required|integer',
            'phosphorus' => 'required|integer',
            'potassium' => 'required|integer',
        ]);

        // Cek data device di tabel devices
        $device = Device::where('device_code', $validated['device_code'])->first();

        if (!$device) {
            return response()->json([
                'status' => 'error',
                'message' => 'Device not found'
            ], 404);
        }

        // Simpan log pembacaan sensor ke tabel sensor_readings
        SensorReading::create([
            'device_id' => $device->id,
            'moisture' => $validated['moisture'],
            'temperature' => $validated['temperature'],
            'ec' => $validated['ec'],
            'ph' => $validated['ph'],
            'nitrogen' => $validated['nitrogen'],
            'phosphorus' => $validated['phosphorus'],
            'potassium' => $validated['potassium'],
        ]);

        // Perbarui status alat jadi online dan catat waktu terakhir aktif
        $device->update([
            'status' => 'online',
            'last_seen' => now(),
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Data sensor NPK berhasil disimpan!'
        ], 200);
    }
}
