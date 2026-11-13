<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // 1. Tambah kolom last_seen di tabel devices untuk deteksi status online/offline
        Schema::table('devices', function (Blueprint $table) {
            if (!Schema::hasColumn('devices', 'last_seen')) {
                $table->timestamp('last_seen')->nullable()->after('status');
            }
        });

        // 2. Tambah relasi device_id ke tabel sensor_readings
        Schema::table('sensor_readings', function (Blueprint $table) {
            if (!Schema::hasColumn('sensor_readings', 'device_id')) {
                $table->unsignedBigInteger('device_id')->default(1)->after('id');
            }
        });

        // 3. Tambah relasi device_id ke tabel valve_logs
        Schema::table('valve_logs', function (Blueprint $table) {
            if (!Schema::hasColumn('valve_logs', 'device_id')) {
                $table->unsignedBigInteger('device_id')->default(1)->after('id');
            }
        });
    }

    public function down(): void
    {
        Schema::table('devices', function (Blueprint $table) {
            $table->dropColumn('last_seen');
        });
        Schema::table('sensor_readings', function (Blueprint $table) {
            $table->dropColumn('device_id');
        });
        Schema::table('valve_logs', function (Blueprint $table) {
            $table->dropColumn('device_id');
        });
    }
};
