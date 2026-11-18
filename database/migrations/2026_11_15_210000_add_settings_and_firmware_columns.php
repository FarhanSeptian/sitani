<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('devices', function (Blueprint $table) {
            if (!Schema::hasColumn('devices', 'name')) {
                $table->string('name')->nullable()->after('device_code');
            }
            if (!Schema::hasColumn('devices', 'location')) {
                $table->string('location')->nullable()->after('name');
            }
            if (!Schema::hasColumn('devices', 'wifi_ssid')) {
                $table->string('wifi_ssid')->nullable()->default('SITANI_Coffee_Router');
            }
            if (!Schema::hasColumn('devices', 'wifi_password')) {
                $table->string('wifi_password')->nullable()->default('airnaningan2026');
            }
            if (!Schema::hasColumn('devices', 'wifi_backup_ssid')) {
                $table->string('wifi_backup_ssid')->nullable();
            }
            if (!Schema::hasColumn('devices', 'wifi_backup_password')) {
                $table->string('wifi_backup_password')->nullable();
            }
            if (!Schema::hasColumn('devices', 'wifi_mode')) {
                $table->string('wifi_mode')->default('sta');
            }
            if (!Schema::hasColumn('devices', 'wifi_rssi')) {
                $table->integer('wifi_rssi')->nullable()->default(-65);
            }
            if (!Schema::hasColumn('devices', 'ip_address')) {
                $table->string('ip_address')->nullable()->default('192.168.1.105');
            }
            if (!Schema::hasColumn('devices', 'mac_address')) {
                $table->string('mac_address')->nullable()->default('24:DC:C3:9A:B1:4C');
            }
            if (!Schema::hasColumn('devices', 'mqtt_server')) {
                $table->string('mqtt_server')->nullable()->default('mqtt.sitani.id');
            }
            if (!Schema::hasColumn('devices', 'mqtt_port')) {
                $table->integer('mqtt_port')->default(1883);
            }
            if (!Schema::hasColumn('devices', 'mqtt_user')) {
                $table->string('mqtt_user')->nullable();
            }
            if (!Schema::hasColumn('devices', 'mqtt_pass')) {
                $table->string('mqtt_pass')->nullable();
            }
            if (!Schema::hasColumn('devices', 'soil_target')) {
                $table->integer('soil_target')->default(75);
            }
            if (!Schema::hasColumn('devices', 'auto_irrigation')) {
                $table->boolean('auto_irrigation')->default(true);
            }
            if (!Schema::hasColumn('devices', 'irrigation_duration')) {
                $table->integer('irrigation_duration')->default(15);
            }
            if (!Schema::hasColumn('devices', 'firmware_version')) {
                $table->string('firmware_version')->default('v1.0.0');
            }
            if (!Schema::hasColumn('devices', 'pending_command')) {
                $table->string('pending_command')->nullable();
            }
            if (!Schema::hasColumn('devices', 'pump_status')) {
                $table->integer('pump_status')->default(0);
            }
            if (!Schema::hasColumn('devices', 'pump_duration')) {
                $table->integer('pump_duration')->nullable();
            }
            if (!Schema::hasColumn('devices', 'pump_turn_off_at')) {
                $table->timestamp('pump_turn_off_at')->nullable();
            }
        });

        Schema::table('firmwares', function (Blueprint $table) {
            if (!Schema::hasColumn('firmwares', 'file_size')) {
                $table->string('file_size')->nullable()->after('file_path');
            }
            if (!Schema::hasColumn('firmwares', 'is_active')) {
                $table->boolean('is_active')->default(false)->after('description');
            }
        });
    }

    public function down(): void
    {
        Schema::table('devices', function (Blueprint $table) {
            $columns = [
                'name', 'location', 'wifi_ssid', 'wifi_password', 'wifi_backup_ssid',
                'wifi_backup_password', 'wifi_mode', 'wifi_rssi', 'ip_address', 'mac_address',
                'mqtt_server', 'mqtt_port', 'mqtt_user', 'mqtt_pass', 'soil_target',
                'auto_irrigation', 'irrigation_duration', 'firmware_version',
                'pending_command', 'pump_status', 'pump_duration', 'pump_turn_off_at'
            ];
            foreach ($columns as $column) {
                if (Schema::hasColumn('devices', $column)) {
                    $table->dropColumn($column);
                }
            }
        });

        Schema::table('firmwares', function (Blueprint $table) {
            if (Schema::hasColumn('firmwares', 'file_size')) {
                $table->dropColumn('file_size');
            }
            if (Schema::hasColumn('firmwares', 'is_active')) {
                $table->dropColumn('is_active');
            }
        });
    }
};
