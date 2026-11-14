<?php

namespace Tests\Unit;

use App\Enums\CarrierType;
use App\Enums\ExceptionSeverity;
use App\Enums\ShipmentStatus;
use App\Enums\UserRole;
use App\Models\Carrier;
use App\Models\Location;
use App\Models\Shipment;
use App\Models\User;
use App\Services\EtaService;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EtaServiceTest extends TestCase
{
    use RefreshDatabase;

    private EtaService $etaService;
    private Shipment $shipment;

    protected function setUp(): void
    {
        parent::setUp();

        $this->etaService = app(EtaService::class);

        $customer = User::factory()->create(['role' => UserRole::CUSTOMER]);
        $carrier = Carrier::create(['name' => 'Fast Sea', 'code' => 'FST', 'type' => CarrierType::SEA]);
        $origin = Location::create(['name' => 'Port A', 'code' => 'PA', 'city' => 'City A', 'country' => 'Country A', 'latitude' => 10, 'longitude' => 20]);
        $destination = Location::create(['name' => 'Port B', 'code' => 'PB', 'city' => 'City B', 'country' => 'Country B', 'latitude' => 30, 'longitude' => 40]);

        $this->shipment = Shipment::create([
            'shipment_number' => 'CT-ETA-TEST',
            'customer_id' => $customer->id,
            'carrier_id' => $carrier->id,
            'origin_id' => $origin->id,
            'destination_id' => $destination->id,
            'current_status' => ShipmentStatus::IN_TRANSIT,
        ]);
    }

    public function test_shipment_on_time_when_estimated_equals_expected(): void
    {
        $expected = Carbon::now()->addDays(5);
        $estimated = $expected->copy();

        $this->shipment->update([
            'expected_arrival' => $expected,
            'estimated_arrival' => $estimated,
        ]);

        $this->etaService->recalculateDelay($this->shipment);

        $this->shipment->refresh();
        $this->assertFalse($this->shipment->is_delayed);
        $this->assertNull($this->shipment->delay_hours);
        $this->assertNull($this->shipment->delay_severity);
    }

    public function test_shipment_on_time_when_estimated_is_earlier(): void
    {
        $expected = Carbon::now()->addDays(5);
        $estimated = $expected->copy()->subHours(6);

        $this->shipment->update([
            'expected_arrival' => $expected,
            'estimated_arrival' => $estimated,
        ]);

        $this->etaService->recalculateDelay($this->shipment);

        $this->shipment->refresh();
        $this->assertFalse($this->shipment->is_delayed);
    }

    public function test_low_severity_delay_calculation(): void
    {
        // 4 hours delay (threshold: <= 6h)
        $expected = Carbon::now()->addDays(3);
        $estimated = $expected->copy()->addHours(4);

        $this->shipment->update([
            'expected_arrival' => $expected,
            'estimated_arrival' => $estimated,
        ]);

        $this->etaService->recalculateDelay($this->shipment);

        $this->shipment->refresh();
        $this->assertTrue($this->shipment->is_delayed);
        $this->assertEquals(4.00, $this->shipment->delay_hours);
        $this->assertEquals(ExceptionSeverity::LOW, $this->shipment->delay_severity);
    }

    public function test_medium_severity_delay_calculation(): void
    {
        // 18 hours delay (threshold: > 6h and <= 24h)
        $expected = Carbon::now()->addDays(3);
        $estimated = $expected->copy()->addHours(18);

        $this->shipment->update([
            'expected_arrival' => $expected,
            'estimated_arrival' => $estimated,
        ]);

        $this->etaService->recalculateDelay($this->shipment);

        $this->shipment->refresh();
        $this->assertTrue($this->shipment->is_delayed);
        $this->assertEquals(18.00, $this->shipment->delay_hours);
        $this->assertEquals(ExceptionSeverity::MEDIUM, $this->shipment->delay_severity);
    }

    public function test_high_severity_delay_calculation(): void
    {
        // 48 hours delay (threshold: > 24h)
        $expected = Carbon::now()->addDays(3);
        $estimated = $expected->copy()->addHours(48);

        $this->shipment->update([
            'expected_arrival' => $expected,
            'estimated_arrival' => $estimated,
        ]);

        $this->etaService->recalculateDelay($this->shipment);

        $this->shipment->refresh();
        $this->assertTrue($this->shipment->is_delayed);
        $this->assertEquals(48.00, $this->shipment->delay_hours);
        $this->assertEquals(ExceptionSeverity::HIGH, $this->shipment->delay_severity);
    }

    public function test_progress_calculation_reaches_100_percent_on_delivered(): void
    {
        $this->shipment->update(['current_status' => ShipmentStatus::DELIVERED]);

        $progress = $this->etaService->calculateProgress($this->shipment);

        $this->assertEquals(100, $progress);
    }
}
