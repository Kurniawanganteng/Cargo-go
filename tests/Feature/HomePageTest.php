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
use Tests\TestCase;

class HomePageTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_displays_active_international_hubs_and_carriers(): void
    {
        Carrier::create([
            'name' => 'Maersk Line',
            'code' => 'MAEU',
            'type' => CarrierType::SEA,
            'is_active' => true,
        ]);

        Location::create([
            'name' => 'Port of Singapore',
            'code' => 'SGSIN',
            'city' => 'Singapore',
            'country' => 'Singapore',
            'latitude' => 1.29027,
            'longitude' => 103.85195,
            'type' => 'PORT',
            'is_active' => true,
        ]);

        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Cargo Go');
        $response->assertSee('Maersk Line');
        $response->assertSee('Port of Singapore');
        $response->assertSee('SGSIN');
    }

    public function test_public_waybill_lookup_shows_transit_status_without_exposing_customer_identity(): void
    {
        $customer = User::factory()->create([
            'name' => 'Confidential Acme Corp',
            'email' => 'secret@acme.com',
            'role' => UserRole::CUSTOMER,
        ]);

        $carrier = Carrier::create([
            'name' => 'Evergreen Marine Corp.',
            'code' => 'EGLV',
            'type' => CarrierType::SEA,
            'is_active' => true,
        ]);

        $origin = Location::create([
            'name' => 'Port of Shanghai',
            'code' => 'CNSHA',
            'city' => 'Shanghai',
            'country' => 'China',
            'latitude' => 30.6277,
            'longitude' => 122.0620,
            'type' => 'PORT',
            'is_active' => true,
        ]);

        $destination = Location::create([
            'name' => 'Port of Los Angeles',
            'code' => 'USLAX',
            'city' => 'Los Angeles',
            'country' => 'United States',
            'latitude' => 33.7432,
            'longitude' => -118.2673,
            'type' => 'PORT',
            'is_active' => true,
        ]);

        Shipment::create([
            'shipment_number' => 'CT-PUBLIC-TEST-01',
            'customer_id' => $customer->id,
            'carrier_id' => $carrier->id,
            'origin_id' => $origin->id,
            'destination_id' => $destination->id,
            'current_status' => ShipmentStatus::IN_TRANSIT,
            'expected_departure' => now()->subDays(3),
            'expected_arrival' => now()->addDays(7),
            'estimated_arrival' => now()->addDays(7),
            'notes' => 'CONFIDENTIAL MEDICAL CARGO MANIFEST',
        ]);

        $response = $this->get('/?track=CT-PUBLIC-TEST-01');

        $response->assertStatus(200);
        $response->assertSee('CT-PUBLIC-TEST-01');
        $response->assertSee('Port of Shanghai');
        $response->assertSee('Port of Los Angeles');
        $response->assertDontSee('Confidential Acme Corp');
        $response->assertDontSee('secret@acme.com');
        $response->assertDontSee('CONFIDENTIAL MEDICAL CARGO MANIFEST');
    }
}
