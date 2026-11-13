<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\IotController;
use App\Http\Controllers\SensorController;

Route::post('/v1/sensor-data', [IotController::class, 'storeSensor']);
Route::post('/sensor/store', [SensorController::class, 'store']);
