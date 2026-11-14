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

class ShipmentApiTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private User $operator;
    private User $customer;
    private Carrier $carrier;
    private Location $origin;
    private Location $destination;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create(['role' => UserRole::ADMIN]);
        $this->operator = User::factory()->create(['role' => UserRole::OPERATOR]);
        $this->customer = User::factory()->create(['role' => UserRole::CUSTOMER]);

        $this->carrier = Carrier::create([
            'name' => 'Maersk Line',
            'code' => 'MAEU',
            'type' => CarrierType::SEA,
            'is_active' => true,
        ]);

        $this->origin = Location::create([
            'name' => 'Port of Singapore',
            'code' => 'SGSIN',
            'city' => 'Singapore',
            'country' => 'Singapore',
            'latitude' => 1.29027,
            'longitude' => 103.85195,
            'type' => 'PORT',
            'is_active' => true,
        ]);

        $this->destination = Location::create([
            'name' => 'Port of Rotterdam',
            'code' => 'NLRTM',
            'city' => 'Rotterdam',
            'country' => 'Netherlands',
            'latitude' => 51.9545,
            'longitude' => 4.1432,
            'type' => 'PORT',
            'is_active' => true,
        ]);
    }

    public function test_api_can_list_shipments(): void
    {
        Sanctum::actingAs($this->customer);

        Shipment::create([
            'shipment_number' => 'CT-API-001',
            'customer_id' => $this->customer->id,
            'carrier_id' => $this->carrier->id,
            'origin_id' => $this->origin->id,
            'destination_id' => $this->destination->id,
            'current_status' => ShipmentStatus::IN_TRANSIT,
        ]);

        $response = $this->getJson('/api/shipments');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    '*' => ['id', 'shipment_number', 'current_status'],
                ],
            ]);
    }

    public function test_operator_can_create_shipment_via_api(): void
    {
        Sanctum::actingAs($this->operator);

        $payload = [
            'customer_id' => $this->customer->id,
            'carrier_id' => $this->carrier->id,
            'origin_id' => $this->origin->id,
            'destination_id' => $this->destination->id,
            'cargo_type' => 'CONTAINER',
            'weight_kg' => 15000.50,
            'expected_departure' => now()->addDay()->toIso8601String(),
            'expected_arrival' => now()->addDays(14)->toIso8601String(),
            'items' => [
                [
                    'description' => 'Industrial Centrifugal Pumps',
                    'quantity' => 12,
                    'unit' => 'crates',
                    'weight_kg' => 15000.50,
                ],
            ],
        ];

        $response = $this->postJson('/api/shipments', $payload);

        $response->assertStatus(201)
            ->assertJsonPath('data.cargo_type', 'CONTAINER');

        $this->assertDatabaseHas('shipments', [
            'customer_id' => $this->customer->id,
            'cargo_type' => 'CONTAINER',
        ]);
    }

    public function test_customer_cannot_create_shipment_via_api(): void
    {
        Sanctum::actingAs($this->customer);

        $payload = [
            'customer_id' => $this->customer->id,
            'carrier_id' => $this->carrier->id,
            'origin_id' => $this->origin->id,
            'destination_id' => $this->destination->id,
        ];

        $response = $this->postJson('/api/shipments', $payload);

        $response->assertStatus(403);
    }

    public function test_api_tracking_event_creation_and_listing(): void
    {
        Sanctum::actingAs($this->operator);

        $shipment = Shipment::create([
            'shipment_number' => 'CT-TRACK-API',
            'customer_id' => $this->customer->id,
            'carrier_id' => $this->carrier->id,
            'origin_id' => $this->origin->id,
            'destination_id' => $this->destination->id,
            'current_status' => ShipmentStatus::CREATED,
        ]);

        // Post tracking event transitioning CREATED -> BOOKED
        $response = $this->postJson("/api/shipments/{$shipment->id}/tracking", [
            'status' => ShipmentStatus::BOOKED->value,
            'location_id' => $this->origin->id,
            'description' => 'Vessel space allocated via API.',
        ]);

        $response->assertStatus(201);
        $this->assertEquals(ShipmentStatus::BOOKED, $shipment->fresh()->current_status);

        // List events
        $listResponse = $this->getJson("/api/shipments/{$shipment->id}/tracking");
        $listResponse->assertStatus(200)
            ->assertJsonCount(1, 'data');
    }

    public function test_api_rejects_invalid_tracking_event_transition(): void
    {
        Sanctum::actingAs($this->operator);

        $shipment = Shipment::create([
            'shipment_number' => 'CT-INVALID-API',
            'customer_id' => $this->customer->id,
            'carrier_id' => $this->carrier->id,
            'origin_id' => $this->origin->id,
            'destination_id' => $this->destination->id,
            'current_status' => ShipmentStatus::CREATED,
        ]);

        // Attempt CREATED -> IN_TRANSIT directly
        $response = $this->postJson("/api/shipments/{$shipment->id}/tracking", [
            'status' => ShipmentStatus::IN_TRANSIT->value,
            'location_id' => $this->origin->id,
            'description' => 'Illegal skip transition',
        ]);

        $response->assertStatus(422)
            ->assertJsonStructure(['message']);
    }

    public function test_api_carriers_and_locations_listing(): void
    {
        Sanctum::actingAs($this->customer);

        $carriersResponse = $this->getJson('/api/carriers');
        $carriersResponse->assertStatus(200)
            ->assertJsonStructure(['data']);

        $locationsResponse = $this->getJson('/api/locations');
        $locationsResponse->assertStatus(200)
            ->assertJsonStructure(['data']);
    }
}
