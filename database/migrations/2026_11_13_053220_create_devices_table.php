<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('devices', function (Blueprint $table) {
            $table->id();
            $table->string('device_code')->default('ESP32_NODE_01');
            $table->string('wifi_ssid')->default('SITANI_Coffee_Router');
            $table->string('mqtt_broker')->default('mqtt.sitani.id');
            $table->integer('interval_sec')->default(30);
            $table->integer('soil_threshold')->default(45);
            $table->string('status')->default('online');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('devices');
    }
};
