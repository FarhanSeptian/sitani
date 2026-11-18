<?php

namespace Tests\Feature;

use App\Models\Device;
use App\Models\Firmware;
use App\Models\SensorReading;
use App\Models\User;
use App\Models\ValveLog;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminDeviceSettingsTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected Device $device;

    protected function setUp(): void
    {
        parent::setUp();

        // Siapkan user admin
        $this->admin = User::firstOrCreate(
            ['email' => 'admin_test@sitani.id'],
            [
                'name' => 'Admin Tester',
                'password' => bcrypt('password'),
                'role' => 'admin',
            ]
        );
        $this->admin->update(['role' => 'admin']);

        // Siapkan device test
        $this->device = Device::firstOrCreate(
            ['device_code' => 'SITANI-01'],
            [
                'name' => 'ESP32 Node Test',
                'location' => 'Blok Test Naningan',
                'wifi_ssid' => 'SITANI_Router',
                'wifi_password' => 'password123',
                'wifi_mode' => 'sta',
                'mqtt_server' => 'mqtt.sitani.id',
                'mqtt_port' => 1883,
                'interval_sec' => 30,
                'soil_threshold' => 45,
                'soil_target' => 75,
                'auto_irrigation' => true,
                'irrigation_duration' => 15,
                'firmware_version' => 'v1.0.0',
                'status' => 'online',
            ]
        );
    }

    public function test_admin_can_access_dashboard_with_device_settings(): void
    {
        $response = $this->actingAs($this->admin)->get('/admin/dashboard?tab=pengaturan');

        $response->assertStatus(200);
        $response->assertSee('Pengaturan Alat');
        $response->assertSee('SITANI-01');
        $response->assertSee('Pusat Pembaruan Firmware OTA');
        $response->assertSee('function toggleMainPump()');
        $response->assertSee('const deviceCode = "SITANI-01";', false);
        $response->assertSee('setInterval(fetchValveLogsRealtime, 5000)');
    }

    public function test_pump_controls_use_the_selected_device(): void
    {
        Device::create(['device_code' => 'SITANI-02']);

        $this->actingAs($this->admin)
            ->get('/admin/dashboard?device_code=SITANI-02')
            ->assertOk()
            ->assertSee('const deviceCode = "SITANI-02";', false);
    }

    public function test_admin_can_update_device_configuration(): void
    {
        $response = $this->actingAs($this->admin)->post(route('admin.devices.config', $this->device->id), [
            'name' => 'ESP32 Node Kopi Unggulan',
            'location' => 'Blok A - Kebun Robusta Naningan',
            'wifi_ssid' => 'WiFi_Kebun_Baru',
            'wifi_password' => 'kopi2026aman',
            'wifi_backup_ssid' => 'Hotspot_Mandor',
            'wifi_backup_password' => 'mandor123',
            'wifi_mode' => 'both',
            'mqtt_server' => 'broker.sitani.id',
            'mqtt_port' => 1883,
            'interval_sec' => 15,
            'soil_threshold' => 40,
            'soil_target' => 70,
            'auto_irrigation' => '1',
            'irrigation_duration' => 20,
        ]);

        $response->assertRedirect();
        $this->device->refresh();

        $this->assertEquals('WiFi_Kebun_Baru', $this->device->wifi_ssid);
        $this->assertEquals('kopi2026aman', $this->device->wifi_password);
        $this->assertEquals('both', $this->device->wifi_mode);
        $this->assertEquals('broker.sitani.id', $this->device->mqtt_server);
        $this->assertEquals(15, $this->device->interval_sec);
        $this->assertEquals(40, $this->device->soil_threshold);
        $this->assertEquals(70, $this->device->soil_target);
        $this->assertTrue($this->device->auto_irrigation);
        $this->assertEquals(20, $this->device->irrigation_duration);
    }

    public function test_admin_can_send_remote_command(): void
    {
        $response = $this->actingAs($this->admin)->post(route('admin.devices.command', $this->device->id), [
            'command' => 'reboot',
        ]);

        $response->assertRedirect();
        $this->device->refresh();

        $this->assertEquals('reboot', $this->device->pending_command);
    }

    public function test_admin_can_upload_and_set_active_firmware(): void
    {
        Storage::fake('public');

        $binFile = UploadedFile::fake()->create('firmware_test.bin', 1024, 'application/octet-stream');

        $response = $this->actingAs($this->admin)->post(route('firmware.store'), [
            'version' => 'v2.0.0',
            'file' => $binFile,
            'description' => 'Test firmware upload bin',
            'set_active' => '1',
        ]);

        $response->assertRedirect();

        $firmware = Firmware::where('version', 'v2.0.0')->first();
        $this->assertNotNull($firmware);
        $this->assertTrue($firmware->is_active);
        $this->assertEquals('Test firmware upload bin', $firmware->description);

        Storage::disk('public')->assertExists($firmware->file_path);
    }

    public function test_esp32_can_get_configuration_via_api(): void
    {
        $response = $this->getJson("/api/device/{$this->device->device_code}/config");

        $response->assertStatus(200);
        $response->assertJsonStructure([
            'status',
            'device_code',
            'wifi' => ['ssid', 'password', 'mode'],
            'mqtt' => ['server', 'port'],
            'telemetry' => ['interval_sec'],
            'irrigation' => ['soil_threshold', 'soil_target', 'auto_irrigation', 'duration_min'],
            'pump_status',
            'pending_command',
        ]);
        $response->assertJson([
            'status' => 'success',
            'device_code' => $this->device->device_code,
        ]);
        $response->assertJsonPath('irrigation.auto_irrigation', true);
    }

    public function test_admin_can_control_pump_and_esp32_receives_updated_status(): void
    {
        $controlResponse = $this->postJson('/api/device/pump-control', [
            'device_code' => $this->device->device_code,
            'pump_status' => 1,
            'duration' => 20,
        ]);

        $controlResponse->assertOk()
            ->assertJson([
                'status' => 'success',
                'pump_status' => 1,
            ]);

        $this->device->refresh();
        $this->assertSame(1, $this->device->pump_status);
        $this->assertSame(20, $this->device->pump_duration);

        $this->getJson("/api/device/{$this->device->device_code}/config")
            ->assertOk()
            ->assertJsonPath('pump_status', 1);
    }

    public function test_latest_sensor_status_does_not_show_fake_or_other_device_data(): void
    {
        $otherDevice = Device::create(['device_code' => 'SITANI-02']);
        SensorReading::create([
            'device_id' => $otherDevice->id,
            'moisture' => 72,
            'temperature' => 25,
            'ec' => 500,
        ]);

        $this->getJson('/api/sensor/latest?device_code=SITANI-01')
            ->assertOk()
            ->assertJsonPath('is_online', false)
            ->assertJsonPath('data_available', false)
            ->assertJsonPath('moisture', 0)
            ->assertJsonPath('temperature', 0)
            ->assertJsonPath('ec', 0)
            ->assertJsonPath('ph', 0)
            ->assertJsonPath('wifi.available', false)
            ->assertJsonPath('wifi.rssi', null);

        $this->getJson('/api/sensor/history?device_code=SITANI-01')
            ->assertOk()
            ->assertJsonPath('labels', [])
            ->assertJsonPath('data.moisture', []);
    }

    public function test_stale_heartbeat_is_not_reported_as_online_or_connected(): void
    {
        $staleTime = now()->subMinutes(5);
        $this->device->update([
            'last_seen' => $staleTime,
            'network_status_at' => $staleTime,
            'wifi_rssi' => -55,
            'ip_address' => '192.168.1.150',
            'mac_address' => 'AA:BB:CC:DD:EE:FF',
        ]);

        $this->getJson('/api/sensor/latest?device_code='.$this->device->device_code)
            ->assertOk()
            ->assertJsonPath('is_online', false)
            ->assertJsonPath('wifi.available', false)
            ->assertJsonPath('wifi.rssi', null)
            ->assertJsonPath('ip_address', null)
            ->assertJsonPath('mac_address', null);
    }

    public function test_missing_sensor_parameters_remain_empty_and_display_as_zero(): void
    {
        $this->postJson('/api/sensor/store', [
            'device_code' => $this->device->device_code,
            'moisture' => 41.5,
            'temperature' => 24.2,
            'ec' => 430,
        ])->assertOk();

        $reading = SensorReading::where('device_id', $this->device->id)->latest()->first();
        $this->assertNotNull($reading);
        $this->assertNull($reading->ph);
        $this->assertNull($reading->nitrogen);

        $this->getJson('/api/sensor/latest?device_code='.$this->device->device_code)
            ->assertOk()
            ->assertJsonPath('is_online', true)
            ->assertJsonPath('moisture', 41.5)
            ->assertJsonPath('ph', 0)
            ->assertJsonPath('available_parameters.ph', false);
    }

    public function test_valve_logs_are_filtered_to_selected_device(): void
    {
        $otherDevice = Device::create(['device_code' => 'SITANI-02']);
        ValveLog::create([
            'device_id' => $this->device->id,
            'device_code' => $this->device->device_code,
            'status' => 'ON',
            'duration' => '15 menit',
            'source' => 'Test',
            'triggered_by' => 'Admin Tester',
            'started_at' => now(),
        ]);
        ValveLog::create([
            'device_id' => $otherDevice->id,
            'device_code' => $otherDevice->device_code,
            'status' => 'ON',
            'duration' => '15 menit',
            'source' => 'Test',
            'triggered_by' => 'Admin Tester',
            'started_at' => now(),
        ]);

        $this->getJson("/api/device/{$this->device->device_code}/valve-logs")
            ->assertOk()
            ->assertJsonCount(1, 'logs');
    }

    public function test_esp32_can_report_heartbeat_status(): void
    {
        $response = $this->postJson("/api/device/{$this->device->device_code}/status", [
            'wifi_rssi' => -55,
            'ip_address' => '192.168.1.150',
            'mac_address' => 'AA:BB:CC:DD:EE:FF',
            'firmware_version' => 'v1.5.0',
        ]);

        $response->assertStatus(200);
        $this->device->refresh();

        $this->assertEquals(-55, $this->device->wifi_rssi);
        $this->assertEquals('192.168.1.150', $this->device->ip_address);
        $this->assertEquals('AA:BB:CC:DD:EE:FF', $this->device->mac_address);
        $this->assertEquals('v1.5.0', $this->device->firmware_version);
        $this->assertEquals('online', $this->device->status);

        $this->getJson('/api/sensor/latest?device_code='.$this->device->device_code)
            ->assertOk()
            ->assertJsonPath('wifi.available', true)
            ->assertJsonPath('wifi.rssi', -55)
            ->assertJsonPath('ip_address', '192.168.1.150')
            ->assertJsonPath('mac_address', 'AA:BB:CC:DD:EE:FF')
            ->assertJsonPath('firmware_version', 'v1.5.0');
    }
}
