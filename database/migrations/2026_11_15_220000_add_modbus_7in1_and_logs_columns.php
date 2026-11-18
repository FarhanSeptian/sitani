<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // 1. Tambah parameter Modbus 7-in-1 ke tabel sensor_readings
        Schema::table('sensor_readings', function (Blueprint $table) {
            if (!Schema::hasColumn('sensor_readings', 'ph')) {
                $table->float('ph')->nullable()->default(6.5)->after('ec');
            }
            if (!Schema::hasColumn('sensor_readings', 'nitrogen')) {
                $table->float('nitrogen')->nullable()->default(45)->after('ph');
            }
            if (!Schema::hasColumn('sensor_readings', 'phosphorus')) {
                $table->float('phosphorus')->nullable()->default(35)->after('nitrogen');
            }
            if (!Schema::hasColumn('sensor_readings', 'potassium')) {
                $table->float('potassium')->nullable()->default(55)->after('phosphorus');
            }
        });

        // 2. Tambah kolom log penyiraman ke tabel valve_logs
        Schema::table('valve_logs', function (Blueprint $table) {
            if (!Schema::hasColumn('valve_logs', 'device_code')) {
                $table->string('device_code')->nullable()->default('SITANI-01')->after('device_id');
            }
            if (!Schema::hasColumn('valve_logs', 'duration')) {
                $table->string('duration')->nullable()->default('15 menit')->after('status');
            }
            if (!Schema::hasColumn('valve_logs', 'source')) {
                $table->string('source')->nullable()->default('Manual Web')->after('duration');
            }
            if (!Schema::hasColumn('valve_logs', 'started_at')) {
                $table->timestamp('started_at')->nullable()->after('source');
            }
            if (!Schema::hasColumn('valve_logs', 'stopped_at')) {
                $table->timestamp('stopped_at')->nullable()->after('started_at');
            }
        });

        // 3. Tambah kalibrasi & ambang batas 7-in-1 ke tabel devices
        Schema::table('devices', function (Blueprint $table) {
            if (!Schema::hasColumn('devices', 'ph_min')) {
                $table->float('ph_min')->default(5.5)->after('soil_target');
            }
            if (!Schema::hasColumn('devices', 'ph_max')) {
                $table->float('ph_max')->default(6.5)->after('ph_min');
            }
            if (!Schema::hasColumn('devices', 'temp_max')) {
                $table->float('temp_max')->default(35.0)->after('ph_max');
            }
            if (!Schema::hasColumn('devices', 'ec_min')) {
                $table->float('ec_min')->default(300)->after('temp_max');
            }
            if (!Schema::hasColumn('devices', 'ec_max')) {
                $table->float('ec_max')->default(1500)->after('ec_min');
            }
            if (!Schema::hasColumn('devices', 'nitrogen_target')) {
                $table->float('nitrogen_target')->default(40)->after('ec_max');
            }
            if (!Schema::hasColumn('devices', 'phosphorus_target')) {
                $table->float('phosphorus_target')->default(30)->after('nitrogen_target');
            }
            if (!Schema::hasColumn('devices', 'potassium_target')) {
                $table->float('potassium_target')->default(50)->after('phosphorus_target');
            }
        });
    }

    public function down(): void
    {
        Schema::table('sensor_readings', function (Blueprint $table) {
            $cols = ['ph', 'nitrogen', 'phosphorus', 'potassium'];
            foreach ($cols as $col) {
                if (Schema::hasColumn('sensor_readings', $col)) {
                    $table->dropColumn($col);
                }
            }
        });

        Schema::table('valve_logs', function (Blueprint $table) {
            $cols = ['device_code', 'duration', 'source', 'started_at', 'stopped_at'];
            foreach ($cols as $col) {
                if (Schema::hasColumn('valve_logs', $col)) {
                    $table->dropColumn($col);
                }
            }
        });

        Schema::table('devices', function (Blueprint $table) {
            $cols = ['ph_min', 'ph_max', 'temp_max', 'ec_min', 'ec_max', 'nitrogen_target', 'phosphorus_target', 'potassium_target'];
            foreach ($cols as $col) {
                if (Schema::hasColumn('devices', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
