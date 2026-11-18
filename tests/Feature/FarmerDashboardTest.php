<?php

namespace Tests\Feature;

use App\Models\Device;
use App\Models\Schedule;
use App\Models\SensorReading;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FarmerDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_farmer_dashboard_shows_device_data_and_schedule_controls_without_device_settings(): void
    {
        $farmer = User::factory()->create(['role' => 'petani']);
        $device = Device::create(['device_code' => 'SITANI-01']);
        SensorReading::create([
            'device_id' => $device->id,
            'moisture' => 42.5,
            'temperature' => 24.2,
            'ec' => 430,
        ]);
        Schedule::create([
            'device_id' => $device->id,
            'time' => '06:30',
            'duration_minutes' => 15,
            'is_active' => true,
        ]);

        $this->actingAs($farmer)
            ->get(route('petani.dashboard'))
            ->assertOk()
            ->assertSee('42.5')
            ->assertSee('Pukul 06:30 WIB')
            ->assertSee('name="duration_minutes"', false)
            ->assertSee(route('petani.exportCsv'))
            ->assertDontSee('Pengaturan Alat');
    }

    public function test_farmer_can_manage_schedules_only_for_the_main_device(): void
    {
        $farmer = User::factory()->create(['role' => 'petani']);
        $device = Device::create(['device_code' => 'SITANI-01']);
        $otherDevice = Device::create(['device_code' => 'SITANI-02']);
        $otherSchedule = Schedule::create([
            'device_id' => $otherDevice->id,
            'time' => '08:00',
            'duration_minutes' => 10,
            'is_active' => true,
        ]);

        $this->actingAs($farmer)
            ->post(route('petani.schedules.store'), [
                'time' => '06:30',
                'duration_minutes' => 20,
            ])
            ->assertRedirect(route('petani.dashboard') . '?tab=jadwal');

        $schedule = Schedule::query()->where('device_id', $device->id)->firstOrFail();
        $this->assertSame('06:30', $schedule->time);
        $this->assertSame(20, $schedule->duration_minutes);

        $this->post(route('petani.schedules.toggle', $schedule->id))
            ->assertRedirect(route('petani.dashboard') . '?tab=jadwal');
        $this->assertFalse($schedule->fresh()->is_active);

        $this->delete(route('petani.schedules.destroy', $schedule->id))
            ->assertRedirect(route('petani.dashboard') . '?tab=jadwal');
        $this->assertDatabaseMissing('schedules', ['id' => $schedule->id]);

        $this->post(route('petani.schedules.toggle', $otherSchedule->id))->assertNotFound();
        $this->assertTrue($otherSchedule->fresh()->is_active);
    }

    public function test_farmer_schedule_creation_validates_duration(): void
    {
        $farmer = User::factory()->create(['role' => 'petani']);
        Device::create(['device_code' => 'SITANI-01']);

        $this->actingAs($farmer)
            ->from(route('petani.dashboard'))
            ->post(route('petani.schedules.store'), [
                'time' => '06:30',
                'duration_minutes' => 0,
            ])
            ->assertRedirect(route('petani.dashboard'))
            ->assertSessionHasErrors('duration_minutes');

        $this->assertDatabaseCount('schedules', 0);
    }

    public function test_farmer_cannot_open_admin_dashboard_or_manage_another_device_schedule(): void
    {
        $farmer = User::factory()->create(['role' => 'petani']);
        $otherDevice = Device::create(['device_code' => 'SITANI-02']);
        $schedule = Schedule::create([
            'device_id' => $otherDevice->id,
            'time' => '08:00',
            'duration_minutes' => 10,
            'is_active' => true,
        ]);

        $this->actingAs($farmer)->get(route('admin.dashboard'))->assertForbidden();
        $this->actingAs($farmer)
            ->delete(route('petani.schedules.destroy', $schedule->id))
            ->assertNotFound();
        $this->assertDatabaseHas('schedules', ['id' => $schedule->id]);
    }
}
