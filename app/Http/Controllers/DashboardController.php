<?php

namespace App\Http\Controllers;

use App\Models\Device;
use App\Models\Schedule;
use App\Models\SensorReading;
use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $device = Device::query()->where('device_code', 'SITANI-01')->first();
        $latestReading = $device
            ? SensorReading::query()->where('device_id', $device->id)->latest()->first()
            : null;
        $schedules = $device
            ? Schedule::query()->where('device_id', $device->id)->orderBy('time')->get()
            : collect();
        $deviceCode = $device?->device_code ?? 'SITANI-01';

        return view('user.dashboard', compact('device', 'deviceCode', 'latestReading', 'schedules'));
    }
}
