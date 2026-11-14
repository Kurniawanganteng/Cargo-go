<?php

namespace Tests\Feature;

use App\Enums\CarrierType;
use App\Enums\ShipmentStatus;
use App\Enums\UserRole;
use App\Models\Carrier;
use App\Models\Location;
use App\Models\Shipment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class ShipmentIsolationTest extends TestCase
{
    use RefreshDatabase;

    private User $customerA;
    private User $customerB;
    private User $operator;
    private User $admin;
    private Shipment $shipmentA;
    private Shipment $shipmentB;

    protected function setUp(): void
    {
        parent::setUp();

        $this->customerA = User::factory()->create(['role' => UserRole::CUSTOMER, 'name' => 'Customer Alpha']);
        $this->customerB = User::factory()->create(['role' => UserRole::CUSTOMER, 'name' => 'Customer Beta']);
        $this->operator = User::factory()->create(['role' => UserRole::OPERATOR, 'name' => 'Operator User']);
        $this->admin = User::factory()->create(['role' => UserRole::ADMIN, 'name' => 'Admin User']);

        $carrier = Carrier::create([
            'name' => 'Pacific Express',
            'code' => 'PACX',
            'type' => CarrierType::SEA,
            'is_active' => true,
        ]);

        $origin = Location::create([
            'name' => 'Port of Singapore',
            'code' => 'SGSIN',
            'city' => 'Singapore',
            'country' => 'Singapore',
            'latitude' => 1.29027,
            'longitude' => 103.85195,
            'type' => 'PORT',
            'is_active' => true,
        ]);

        $destination = Location::create([
            'name' => 'Port of Rotterdam',
            'code' => 'NLRTM',
            'city' => 'Rotterdam',
            'country' => 'Netherlands',
            'latitude' => 51.9545,
            'longitude' => 4.1432,
            'type' => 'PORT',
            'is_active' => true,
        ]);

        $this->shipmentA = Shipment::create([
            'shipment_number' => 'CT-TEST-ALPHA-01',
            'customer_id' => $this->customerA->id,
            'carrier_id' => $carrier->id,
            'origin_id' => $origin->id,
            'destination_id' => $destination->id,
            'current_status' => ShipmentStatus::IN_TRANSIT,
            'expected_arrival' => now()->addDays(5),
            'estimated_arrival' => now()->addDays(5),
        ]);

        $this->shipmentB = Shipment::create([
            'shipment_number' => 'CT-TEST-BETA-02',
            'customer_id' => $this->customerB->id,
            'carrier_id' => $carrier->id,
            'origin_id' => $origin->id,
            'destination_id' => $destination->id,
            'current_status' => ShipmentStatus::IN_TRANSIT,
            'expected_arrival' => now()->addDays(7),
            'estimated_arrival' => now()->addDays(7),
        ]);
    }

    public function test_customer_can_view_own_shipment(): void
    {
        $response = $this->actingAs($this->customerA)->get(route('shipments.show', $this->shipmentA));

        $response->assertStatus(200);
        $response->assertSee('CT-TEST-ALPHA-01');
    }

    public function test_customer_forbidden_from_viewing_another_customers_shipment_web(): void
    {
        // Customer A attempts to view Customer B's shipment
        $response = $this->actingAs($this->customerA)->get(route('shipments.show', $this->shipmentB));

        $response->assertStatus(403);
    }

    public function test_customer_forbidden_from_viewing_another_customers_shipment_api(): void
    {
        Sanctum::actingAs($this->customerA);

        $response = $this->getJson('/api/shipments/' . $this->shipmentB->id);

        $response->assertStatus(403);
    }

    public function test_customer_index_only_contains_own_shipments(): void
    {
        $response = $this->actingAs($this->customerA)->get(route('shipments.index'));

        $response->assertStatus(200);
        $response->assertSee('CT-TEST-ALPHA-01');
        $response->assertDontSee('CT-TEST-BETA-02');
    }

    public function test_operator_and_admin_can_view_any_shipment(): void
    {
        // Operator can view Customer B's shipment
        $responseOp = $this->actingAs($this->operator)->get(route('shipments.show', $this->shipmentB));
        $responseOp->assertStatus(200);

        // Admin can view Customer A's shipment
        $responseAdmin = $this->actingAs($this->admin)->get(route('shipments.show', $this->shipmentA));
        $responseAdmin->assertStatus(200);
    }
}
