<?php

namespace Tests\Feature;

use App\Enums\CarrierType;
use App\Enums\ExceptionSeverity;
use App\Enums\ShipmentStatus;
use App\Enums\UserRole;
use App\Models\Carrier;
use App\Models\Location;
use App\Models\Shipment;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ScenarioPresetTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private User $customer;
    private Shipment $shipment;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create(['role' => UserRole::ADMIN]);
        $this->customer = User::factory()->create(['role' => UserRole::CUSTOMER]);

        $carrier = Carrier::create(['name' => 'Maersk', 'code' => 'MAEU', 'type' => CarrierType::SEA]);
        $origin = Location::create(['name' => 'Port A', 'code' => 'PA', 'city' => 'City A', 'country' => 'Country A', 'latitude' => 1, 'longitude' => 100]);
        $destination = Location::create(['name' => 'Port B', 'code' => 'PB', 'city' => 'City B', 'country' => 'Country B', 'latitude' => 50, 'longitude' => 4]);

        // A shipment delayed by 10 hours
        $now = Carbon::now();
        $this->shipment = Shipment::create([
            'shipment_number' => 'CT-PRESET-TEST',
            'customer_id' => $this->customer->id,
            'carrier_id' => $carrier->id,
            'origin_id' => $origin->id,
            'destination_id' => $destination->id,
            'current_status' => ShipmentStatus::IN_TRANSIT,
            'expected_arrival' => $now->copy()->addDays(2),
            'estimated_arrival' => $now->copy()->addDays(2)->addHours(10), // 10h delay
            'is_delayed' => true,
            'delay_hours' => 10.0,
            'delay_severity' => ExceptionSeverity::MEDIUM, // Default: 6h Low, 24h Medium -> 10h is MEDIUM
        ]);
    }

    public function test_admin_can_switch_to_group_a_preset(): void
    {
        // Group A: Low <= 4h, Medium <= 12h.
        // For a 10h delay, under Group A it should be MEDIUM (since 10 > 4 and <= 12).
        $response = $this->actingAs($this->admin)->post(route('settings.preset'), [
            'preset' => 'group_a',
        ]);

        $response->assertRedirect(route('settings.index'));
        $this->assertEquals('group_a', cache()->get('active_scenario_preset'));

        $thresholds = cache()->get('logistics_delay_thresholds');
        $this->assertEquals(4.0, $thresholds['low']);
        $this->assertEquals(12.0, $thresholds['medium']);
    }

    public function test_non_admin_cannot_switch_scenario_preset(): void
    {
        $response = $this->actingAs($this->customer)->post(route('settings.preset'), [
            'preset' => 'group_b',
        ]);

        $response->assertStatus(403);
    }
}
