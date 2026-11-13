<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('valve_logs', function (Blueprint $table) {
            $table->id();
            $table->string('status'); // BUKA (ON) / TUTUP (OFF)
            $table->string('triggered_by'); // 'Auto (Sensor/Jadwal)' atau 'Manual (Admin)'
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('valve_logs');
    }
};
