<?php

namespace Tests\Feature;

use App\Enums\CarrierType;
use App\Enums\ShipmentStatus;
use App\Enums\UserRole;
use App\Models\Carrier;
use App\Models\Location;
use App\Models\Shipment;
use App\Models\User;
use App\Services\ShipmentService;
use App\Services\TrackingService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use InvalidArgumentException;
use Tests\TestCase;

class ShipmentLifecycleTest extends TestCase
{
    use RefreshDatabase;

    private User $operator;
    private Carrier $carrier;
    private Location $origin;
    private Location $destination;
    private ShipmentService $shipmentService;
    private TrackingService $trackingService;

    protected function setUp(): void
    {
        parent::setUp();

        $this->shipmentService = app(ShipmentService::class);
        $this->trackingService = app(TrackingService::class);

        $this->operator = User::factory()->create(['role' => UserRole::OPERATOR]);

        $this->carrier = Carrier::create([
            'name' => 'Atlantic Shipping',
            'code' => 'ATLS',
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

    public function test_valid_lifecycle_transitions(): void
    {
        $customer = User::factory()->create(['role' => UserRole::CUSTOMER]);

        // 1. Initial State: CREATED
        $shipment = $this->shipmentService->create([
            'customer_id' => $customer->id,
            'carrier_id' => $this->carrier->id,
            'origin_id' => $this->origin->id,
            'destination_id' => $this->destination->id,
            'expected_arrival' => now()->addDays(10),
            'estimated_arrival' => now()->addDays(10),
        ], $this->operator->id);

        $this->assertEquals(ShipmentStatus::CREATED, $shipment->current_status);

        // 2. CREATED -> BOOKED
        $shipment = $this->shipmentService->transitionStatus($shipment, ShipmentStatus::BOOKED, $this->operator->id);
        $this->assertEquals(ShipmentStatus::BOOKED, $shipment->current_status);

        // 3. BOOKED -> PICKED_UP
        $shipment = $this->shipmentService->transitionStatus($shipment, ShipmentStatus::PICKED_UP, $this->operator->id);
        $this->assertEquals(ShipmentStatus::PICKED_UP, $shipment->current_status);
        $this->assertNotNull($shipment->actual_departure);

        // 4. PICKED_UP -> IN_TRANSIT
        $shipment = $this->shipmentService->transitionStatus($shipment, ShipmentStatus::IN_TRANSIT, $this->operator->id);
        $this->assertEquals(ShipmentStatus::IN_TRANSIT, $shipment->current_status);

        // 5. IN_TRANSIT -> DELIVERED
        $shipment = $this->shipmentService->transitionStatus($shipment, ShipmentStatus::DELIVERED, $this->operator->id);
        $this->assertEquals(ShipmentStatus::DELIVERED, $shipment->current_status);
        $this->assertNotNull($shipment->actual_arrival);
    }

    public function test_invalid_status_transition_is_rejected(): void
    {
        $customer = User::factory()->create(['role' => UserRole::CUSTOMER]);

        $shipment = $this->shipmentService->create([
            'customer_id' => $customer->id,
            'carrier_id' => $this->carrier->id,
            'origin_id' => $this->origin->id,
            'destination_id' => $this->destination->id,
            'expected_arrival' => now()->addDays(10),
            'estimated_arrival' => now()->addDays(10),
        ], $this->operator->id);

        $this->expectException(InvalidArgumentException::class);
        // Direct transition from CREATED -> DELIVERED is illegal!
        $this->shipmentService->transitionStatus($shipment, ShipmentStatus::DELIVERED, $this->operator->id);
    }

    public function test_cannot_edit_delivered_shipment(): void
    {
        $customer = User::factory()->create(['role' => UserRole::CUSTOMER]);

        $shipment = Shipment::create([
            'shipment_number' => 'CT-DELIVERED-TEST',
            'customer_id' => $customer->id,
            'carrier_id' => $this->carrier->id,
            'origin_id' => $this->origin->id,
            'destination_id' => $this->destination->id,
            'current_status' => ShipmentStatus::DELIVERED,
            'actual_arrival' => now(),
        ]);

        $this->expectException(InvalidArgumentException::class);
        $this->shipmentService->update($shipment, ['notes' => 'Attempting modification'], $this->operator->id);
    }

    public function test_append_tracking_event_strictly_validates_transition(): void
    {
        $customer = User::factory()->create(['role' => UserRole::CUSTOMER]);

        $shipment = Shipment::create([
            'shipment_number' => 'CT-TRACK-TEST',
            'customer_id' => $customer->id,
            'carrier_id' => $this->carrier->id,
            'origin_id' => $this->origin->id,
            'destination_id' => $this->destination->id,
            'current_status' => ShipmentStatus::CREATED,
        ]);

        $this->expectException(InvalidArgumentException::class);
        // Attempting to append IN_TRANSIT directly onto a CREATED shipment
        $this->trackingService->addEvent($shipment, [
            'status' => ShipmentStatus::IN_TRANSIT->value,
            'location_id' => $this->origin->id,
            'description' => 'Invalid jump',
        ], $this->operator->id);
    }
}
