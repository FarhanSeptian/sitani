<?php

namespace App\Http\Controllers;
use App\Models\SensorReading;
use App\Models\Schedule;

class DashboardController extends Controller
{
    public function index()
    {
        $latestSensor = SensorReading::latest()->first();
        $schedules = Schedule::all();
        return view('dashboard', compact('latestSensor', 'schedules'));
    }
}
