<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SensorReading extends Model
{
    use HasFactory;

    protected $fillable = [
        'device_id',
        'moisture',
        'temperature',
        'ec',
        'ph',
        'nitrogen',
        'phosphorus',
        'potassium',
        'created_at',
    ];

    protected $casts = [
        'moisture' => 'float',
        'temperature' => 'float',
        'ec' => 'float',
        'ph' => 'float',
        'nitrogen' => 'float',
        'phosphorus' => 'float',
        'potassium' => 'float',
    ];

    public function device()
    {
        return $this->belongsTo(Device::class);
    }
}
