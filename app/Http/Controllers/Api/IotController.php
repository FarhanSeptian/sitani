<?php

namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\SensorReading;

class IotController extends Controller
{
    public function storeSensor(Request $request)
    {
        $validated = $request->validate([
            'node_id' => 'required',
            'soil_moisture' => 'required|numeric',
            'temperature' => 'required|numeric',
            'battery_voltage' => 'required|numeric',
        ]);

        SensorReading::create($validated);
        return response()->json(['status' => 'success', 'message' => 'Data sensor berhasil dicatat!']);
    }
}
