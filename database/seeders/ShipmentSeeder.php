<?php

namespace Database\Seeders;

use App\Enums\ExceptionSeverity;
use App\Enums\ExceptionStatus;
use App\Enums\ExceptionType;
use App\Enums\ShipmentStatus;
use App\Models\AuditLog;
use App\Models\Carrier;
use App\Models\Location;
use App\Models\Shipment;
use App\Models\User;
use App\Services\EtaService;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ShipmentSeeder extends Seeder
{
    public function run(): void
    {
        if (Shipment::where('shipment_number', 'CT-20261114-PAC001')->exists()) {
            return;
        }

        $etaService = app(EtaService::class);

        $admin = User::where('email', 'admin@cargotrace.com')->first();
        $operator = User::where('email', 'operator@cargotrace.com')->first();
        $customer1 = User::where('email', 'customer@cargotrace.com')->first();
        $customer2 = User::where('email', 'customer2@cargotrace.com')->first();

        $maersk = Carrier::where('code', 'MAEU')->first();
        $msc = Carrier::where('code', 'MSCU')->first();
        $evergreen = Carrier::where('code', 'EGLV')->first();
        $emirates = Carrier::where('code', 'EK')->first();
        $dhl = Carrier::where('code', 'DHL')->first();
        $dbs = Carrier::where('code', 'DBS')->first();

        $singapore = Location::where('code', 'SGSIN')->first();
        $rotterdam = Location::where('code', 'NLRTM')->first();
        $hamburg = Location::where('code', 'DEHAM')->first();
        $shanghai = Location::where('code', 'CNSHA')->first();
        $losAngeles = Location::where('code', 'USLAX')->first();
        $jakarta = Location::where('code', 'IDTPP')->first();
        $jebelAli = Location::where('code', 'AEJEA')->first();
        $changiAir = Location::where('code', 'SIN')->first();
        $frankfurtAir = Location::where('code', 'FRA')->first();

        $now = Carbon::now();

        // =========================================================================
        // SHIPMENT 1: IN_TRANSIT (Transpacific, On-Time) - Customer 1
        // =========================================================================
        $s1 = Shipment::create([
            'shipment_number' => 'CT-20261114-PAC001',
            'customer_id' => $customer1->id,
            'carrier_id' => $evergreen->id,
            'origin_id' => $shanghai->id,
            'destination_id' => $losAngeles->id,
            'current_status' => ShipmentStatus::IN_TRANSIT,
            'cargo_type' => 'CONTAINER',
            'weight_kg' => 28450.00,
            'volume_cbm' => 68.200,
            'expected_departure' => $now->copy()->subDays(6),
            'actual_departure' => $now->copy()->subDays(6)->addHours(2),
            'expected_arrival' => $now->copy()->addDays(5),
            'estimated_arrival' => $now->copy()->addDays(5), // On-time!
            'is_delayed' => false,
            'delay_hours' => null,
            'delay_severity' => null,
            'notes' => 'High-priority container shipment: Medical grade equipment & components.',
        ]);

        $s1->items()->createMany([
            ['description' => 'Precision Diagnostic Ultrasound Sensors', 'quantity' => 140, 'unit' => 'crates', 'weight_kg' => 12500.00],
            ['description' => 'Titanium Surgical Grade Fasteners', 'quantity' => 600, 'unit' => 'cartons', 'weight_kg' => 8200.00],
            ['description' => 'Sterile Hermetic Housing Units', 'quantity' => 320, 'unit' => 'pallets', 'weight_kg' => 7750.00],
        ]);

        // Waypoint events
        $s1->trackingEvents()->create([
            'created_by' => $operator->id,
            'status' => ShipmentStatus::CREATED,
            'location_id' => $shanghai->id,
            'latitude' => $shanghai->latitude,
            'longitude' => $shanghai->longitude,
            'description' => 'Booking confirmed and shipping documents generated.',
            'occurred_at' => $now->copy()->subDays(7),
        ]);
        $s1->trackingEvents()->create([
            'created_by' => $operator->id,
            'status' => ShipmentStatus::BOOKED,
            'location_id' => $shanghai->id,
            'latitude' => $shanghai->latitude,
            'longitude' => $shanghai->longitude,
            'description' => 'Vessel space secured aboard Ever Ace Voy 048E.',
            'occurred_at' => $now->copy()->subDays(6)->subHours(10),
        ]);
        $s1->trackingEvents()->create([
            'created_by' => $operator->id,
            'status' => ShipmentStatus::PICKED_UP,
            'location_id' => $shanghai->id,
            'latitude' => $shanghai->latitude,
            'longitude' => $shanghai->longitude,
            'description' => 'Containers loaded and locked aboard container vessel.',
            'occurred_at' => $now->copy()->subDays(6)->addHours(2),
        ]);
        $s1->trackingEvents()->create([
            'created_by' => $operator->id,
            'status' => ShipmentStatus::IN_TRANSIT,
            'custom_location_name' => 'East China Sea Marine Corridor',
            'latitude' => 28.5000000,
            'longitude' => 128.2000000,
            'description' => 'Vessel en route at cruising speed 19.8 knots in open sea.',
            'occurred_at' => $now->copy()->subDays(4),
        ]);
        $s1->trackingEvents()->create([
            'created_by' => $operator->id,
            'status' => ShipmentStatus::IN_TRANSIT,
            'custom_location_name' => 'Mid-Pacific Ocean Waypoint Bravo',
            'latitude' => 32.8000000,
            'longitude' => 165.4000000,
            'description' => 'Vessel crossed International Date Line smoothly.',
            'occurred_at' => $now->copy()->subDays(1),
        ]);

        // =========================================================================
        // SHIPMENT 2: IN_TRANSIT (Delayed - MEDIUM Severity: Weather Delay) - Customer 1
        // =========================================================================
        $s2ExpectedArrival = $now->copy()->addDays(2);
        $s2EstimatedArrival = $now->copy()->addDays(2)->addHours(18); // 18 hours delay -> MEDIUM

        $s2 = Shipment::create([
            'shipment_number' => 'CT-20261114-EUR002',
            'customer_id' => $customer1->id,
            'carrier_id' => $maersk->id,
            'origin_id' => $singapore->id,
            'destination_id' => $rotterdam->id,
            'current_status' => ShipmentStatus::IN_TRANSIT,
            'cargo_type' => 'GENERAL',
            'weight_kg' => 42100.00,
            'volume_cbm' => 95.000,
            'expected_departure' => $now->copy()->subDays(12),
            'actual_departure' => $now->copy()->subDays(12),
            'expected_arrival' => $s2ExpectedArrival,
            'estimated_arrival' => $s2EstimatedArrival,
            'is_delayed' => true,
            'delay_hours' => 18.00,
            'delay_severity' => ExceptionSeverity::MEDIUM,
            'notes' => 'Route rerouted south due to monsoon swells in western approaches.',
        ]);

        $s2->items()->createMany([
            ['description' => 'Automotive Transmission Subassemblies', 'quantity' => 85, 'unit' => 'pallets', 'weight_kg' => 24000.00],
            ['description' => 'Industrial Lithium Inverter Modules', 'quantity' => 120, 'unit' => 'crates', 'weight_kg' => 18100.00],
        ]);

        $s2->trackingEvents()->create([
            'created_by' => $operator->id,
            'status' => ShipmentStatus::CREATED,
            'location_id' => $singapore->id,
            'latitude' => $singapore->latitude,
            'longitude' => $singapore->longitude,
            'description' => 'Consignment created at Pasir Panjang Terminal.',
            'occurred_at' => $now->copy()->subDays(13),
        ]);
        $s2->trackingEvents()->create([
            'created_by' => $operator->id,
            'status' => ShipmentStatus::PICKED_UP,
            'location_id' => $singapore->id,
            'latitude' => $singapore->latitude,
            'longitude' => $singapore->longitude,
            'description' => 'Loaded onto vessel Maersk Mc-Kinney Moller.',
            'occurred_at' => $now->copy()->subDays(12),
        ]);
        $s2->trackingEvents()->create([
            'created_by' => $operator->id,
            'status' => ShipmentStatus::IN_TRANSIT,
            'location_id' => $jebelAli->id,
            'latitude' => $jebelAli->latitude,
            'longitude' => $jebelAli->longitude,
            'description' => 'Bunkering and mid-voyage hub inspection at Port of Jebel Ali.',
            'occurred_at' => $now->copy()->subDays(6),
        ]);
        $s2->trackingEvents()->create([
            'created_by' => $operator->id,
            'status' => ShipmentStatus::IN_TRANSIT,
            'custom_location_name' => 'Strait of Gibraltar Approach',
            'latitude' => 36.1408000,
            'longitude' => -5.3536000,
            'description' => 'Reduced cruising speed due to Gale Warning in Bay of Biscay.',
            'occurred_at' => $now->copy()->subHours(10),
        ]);

        // Active Weather Exception
        $s2->exceptions()->create([
            'type' => ExceptionType::WEATHER_DELAY,
            'severity' => ExceptionSeverity::MEDIUM,
            'status' => ExceptionStatus::OPEN,
            'notes' => 'Heavy sea swells and gale force winds (Force 8) crossing North Atlantic perimeter. Vessel slowed to 11 knots for cargo safety.',
            'detected_at' => $now->copy()->subHours(12),
            'created_by' => $operator->id,
        ]);

        // =========================================================================
        // SHIPMENT 3: IN_TRANSIT (Delayed - HIGH Severity: Customs Hold) - Customer 1
        // =========================================================================
        $s3ExpectedArrival = $now->copy()->subHours(8);
        $s3EstimatedArrival = $now->copy()->addHours(28); // 36 hours total delay -> HIGH

        $s3 = Shipment::create([
            'shipment_number' => 'CT-20261114-AIR003',
            'customer_id' => $customer1->id,
            'carrier_id' => $emirates->id,
            'origin_id' => $changiAir->id,
            'destination_id' => $frankfurtAir->id,
            'current_status' => ShipmentStatus::IN_TRANSIT,
            'cargo_type' => 'HAZARDOUS',
            'weight_kg' => 5400.00,
            'volume_cbm' => 14.500,
            'expected_departure' => $now->copy()->subDays(2),
            'actual_departure' => $now->copy()->subDays(2),
            'expected_arrival' => $s3ExpectedArrival,
            'estimated_arrival' => $s3EstimatedArrival,
            'is_delayed' => true,
            'delay_hours' => 36.00,
            'delay_severity' => ExceptionSeverity::HIGH,
            'notes' => 'Customs hold on bonded chemical reagents: awaiting declaration annex.',
        ]);

        $s3->items()->createMany([
            ['description' => 'UN1993 Flammable Liquid Reagents Class 3', 'quantity' => 40, 'unit' => 'drums', 'weight_kg' => 3800.00],
            ['description' => 'Temperature-controlled Gel Packs', 'quantity' => 16, 'unit' => 'insulated cases', 'weight_kg' => 1600.00],
        ]);

        $s3->trackingEvents()->create([
            'created_by' => $operator->id,
            'status' => ShipmentStatus::CREATED,
            'location_id' => $changiAir->id,
            'latitude' => $changiAir->latitude,
            'longitude' => $changiAir->longitude,
            'description' => 'Air Waybill issued (AWB 176-92817263).',
            'occurred_at' => $now->copy()->subDays(3),
        ]);
        $s3->trackingEvents()->create([
            'created_by' => $operator->id,
            'status' => ShipmentStatus::PICKED_UP,
            'location_id' => $changiAir->id,
            'latitude' => $changiAir->latitude,
            'longitude' => $changiAir->longitude,
            'description' => 'Dangerous Goods inspection passed. Palletized into ULD.',
            'occurred_at' => $now->copy()->subDays(2),
        ]);
        $s3->trackingEvents()->create([
            'created_by' => $operator->id,
            'status' => ShipmentStatus::IN_TRANSIT,
            'location_id' => $frankfurtAir->id,
            'latitude' => $frankfurtAir->latitude,
            'longitude' => $frankfurtAir->longitude,
            'description' => 'Flight arrived at Frankfurt CargoCity Nord. Held under bonded control.',
            'occurred_at' => $now->copy()->subHours(8),
        ]);

        // Severe Customs Exception
        $s3->exceptions()->create([
            'type' => ExceptionType::CUSTOMS_HOLD,
            'severity' => ExceptionSeverity::HIGH,
            'status' => ExceptionStatus::INVESTIGATING,
            'notes' => 'German Federal Office for Economic Affairs (BAFA) requested end-use certification for chemical compounds.',
            'detected_at' => $now->copy()->subHours(8),
            'created_by' => $operator->id,
        ]);

        // =========================================================================
        // SHIPMENT 4: DELIVERED (Completed Lifecycle) - Customer 1
        // =========================================================================
        $s4 = Shipment::create([
            'shipment_number' => 'CT-20261114-JKT004',
            'customer_id' => $customer1->id,
            'carrier_id' => $msc->id,
            'origin_id' => $singapore->id,
            'destination_id' => $jakarta->id,
            'current_status' => ShipmentStatus::DELIVERED,
            'cargo_type' => 'GENERAL',
            'weight_kg' => 18900.00,
            'volume_cbm' => 45.000,
            'expected_departure' => $now->copy()->subDays(5),
            'actual_departure' => $now->copy()->subDays(5),
            'expected_arrival' => $now->copy()->subDays(2),
            'estimated_arrival' => $now->copy()->subDays(2),
            'actual_arrival' => $now->copy()->subDays(2)->subHours(3),
            'is_delayed' => false,
            'delay_hours' => null,
            'delay_severity' => null,
            'notes' => 'Delivered on schedule to Marunda Distribution Center.',
        ]);

        $s4->items()->createMany([
            ['description' => 'Consumer Electronics: 4K Smart Displays', 'quantity' => 200, 'unit' => 'cartons', 'weight_kg' => 8400.00],
            ['description' => 'Micro-inverters and Solar Regulators', 'quantity' => 500, 'unit' => 'boxes', 'weight_kg' => 10500.00],
        ]);

        // Full chronological event cycle
        $s4->trackingEvents()->create([
            'created_by' => $operator->id,
            'status' => ShipmentStatus::CREATED,
            'location_id' => $singapore->id,
            'latitude' => $singapore->latitude,
            'longitude' => $singapore->longitude,
            'description' => 'Commercial invoice and bill of lading registered.',
            'occurred_at' => $now->copy()->subDays(6),
        ]);
        $s4->trackingEvents()->create([
            'created_by' => $operator->id,
            'status' => ShipmentStatus::BOOKED,
            'location_id' => $singapore->id,
            'latitude' => $singapore->latitude,
            'longitude' => $singapore->longitude,
            'description' => 'Feeder vessel MSC Viviana slot allocated.',
            'occurred_at' => $now->copy()->subDays(5)->subHours(12),
        ]);
        $s4->trackingEvents()->create([
            'created_by' => $operator->id,
            'status' => ShipmentStatus::PICKED_UP,
            'location_id' => $singapore->id,
            'latitude' => $singapore->latitude,
            'longitude' => $singapore->longitude,
            'description' => 'Vessel departed Singapore Straits toward Java Sea.',
            'occurred_at' => $now->copy()->subDays(5),
        ]);
        $s4->trackingEvents()->create([
            'created_by' => $operator->id,
            'status' => ShipmentStatus::IN_TRANSIT,
            'custom_location_name' => 'Bangka Strait Transit Checkpoint',
            'latitude' => -2.5000000,
            'longitude' => 105.8000000,
            'description' => 'Vessel cleared pilotage waters into Java Sea.',
            'occurred_at' => $now->copy()->subDays(3),
        ]);
        $s4->trackingEvents()->create([
            'created_by' => $operator->id,
            'status' => ShipmentStatus::DELIVERED,
            'location_id' => $jakarta->id,
            'latitude' => $jakarta->latitude,
            'longitude' => $jakarta->longitude,
            'description' => 'Containers discharged at Terminal 3 Tanjung Priok and released to consignee.',
            'occurred_at' => $now->copy()->subDays(2)->subHours(3),
        ]);

        // Resolved exception on S4 (for history proof)
        $s4->exceptions()->create([
            'type' => ExceptionType::DOCUMENTATION_ISSUE,
            'severity' => ExceptionSeverity::LOW,
            'status' => ExceptionStatus::RESOLVED,
            'notes' => 'Discrepancy in HS Code classification rectified with Indonesian Customs EDI portal.',
            'detected_at' => $now->copy()->subDays(3),
            'resolved_at' => $now->copy()->subDays(2)->subHours(6),
            'created_by' => $operator->id,
        ]);

        // =========================================================================
        // SHIPMENT 5: CREATED (Initial Stage) - Customer 1
        // =========================================================================
        $s5 = Shipment::create([
            'shipment_number' => 'CT-20261114-NEW005',
            'customer_id' => $customer1->id,
            'carrier_id' => $dhl->id,
            'origin_id' => $rotterdam->id,
            'destination_id' => $frankfurtAir->id,
            'current_status' => ShipmentStatus::CREATED,
            'cargo_type' => 'GENERAL',
            'weight_kg' => 1200.00,
            'volume_cbm' => 3.800,
            'expected_departure' => $now->copy()->addDays(2),
            'expected_arrival' => $now->copy()->addDays(4),
            'estimated_arrival' => $now->copy()->addDays(4),
            'is_delayed' => false,
            'notes' => 'Awaiting warehouse consolidation at Maasvlakte logistics park.',
        ]);

        $s5->items()->create([
            'description' => 'Precision Optical Lenses & Microscopes',
            'quantity' => 12,
            'unit' => 'wooden crates',
            'weight_kg' => 1200.00,
        ]);

        // =========================================================================
        // SHIPMENT 6: BOOKED - Customer 1
        // =========================================================================
        $s6 = Shipment::create([
            'shipment_number' => 'CT-20261114-BKD006',
            'customer_id' => $customer1->id,
            'carrier_id' => $maersk->id,
            'origin_id' => $rotterdam->id,
            'destination_id' => $singapore->id,
            'current_status' => ShipmentStatus::BOOKED,
            'cargo_type' => 'PERISHABLE',
            'weight_kg' => 22000.00,
            'volume_cbm' => 54.000,
            'expected_departure' => $now->copy()->addDays(1),
            'expected_arrival' => $now->copy()->addDays(21),
            'estimated_arrival' => $now->copy()->addDays(21),
            'is_delayed' => false,
            'notes' => 'Reefer container set at continuous -20°C temperature monitoring.',
        ]);

        $s6->items()->create([
            'description' => 'Artisanal Frozen Bakery & Pastry Ingredients',
            'quantity' => 450,
            'unit' => 'cartons',
            'weight_kg' => 22000.00,
        ]);

        // =========================================================================
        // SHIPMENT 7: Customer 2 (Nordic Pacific) - Multi-tenant Isolation Test
        // =========================================================================
        $s7 = Shipment::create([
            'shipment_number' => 'CT-20261114-NOR007',
            'customer_id' => $customer2->id,
            'carrier_id' => $evergreen->id,
            'origin_id' => $shanghai->id,
            'destination_id' => $singapore->id,
            'current_status' => ShipmentStatus::IN_TRANSIT,
            'cargo_type' => 'BULK',
            'weight_kg' => 75000.00,
            'volume_cbm' => 180.000,
            'expected_departure' => $now->copy()->subDays(3),
            'actual_departure' => $now->copy()->subDays(3),
            'expected_arrival' => $now->copy()->addDays(4),
            'estimated_arrival' => $now->copy()->addDays(4),
            'is_delayed' => false,
            'notes' => 'Confidential cargo for Nordic Pacific Trading. Must not be visible to Customer 1.',
        ]);

        $s7->items()->create([
            'description' => 'Processed Industrial Quartz Silica',
            'quantity' => 3,
            'unit' => 'bulk bags',
            'weight_kg' => 75000.00,
        ]);

        $s7->trackingEvents()->create([
            'created_by' => $operator->id,
            'status' => ShipmentStatus::PICKED_UP,
            'location_id' => $shanghai->id,
            'latitude' => $shanghai->latitude,
            'longitude' => $shanghai->longitude,
            'description' => 'Loaded at Shanghai bulk terminal.',
            'occurred_at' => $now->copy()->subDays(3),
        ]);

        // =========================================================================
        // SHIPMENT 8: IN_TRANSIT (European Overland Freight - LAND) - Customer 1
        // =========================================================================
        if ($dbs && $hamburg) {
            $s8 = Shipment::create([
                'shipment_number' => 'CT-20261114-LND008',
                'customer_id' => $customer1->id,
                'carrier_id' => $dbs->id,
                'origin_id' => $rotterdam->id,
                'destination_id' => $hamburg->id,
                'current_status' => ShipmentStatus::IN_TRANSIT,
                'cargo_type' => 'GENERAL',
                'weight_kg' => 14200.00,
                'volume_cbm' => 38.500,
                'expected_departure' => $now->copy()->subHours(18),
                'actual_departure' => $now->copy()->subHours(18),
                'expected_arrival' => $now->copy()->addHours(10),
                'estimated_arrival' => $now->copy()->addHours(10),
                'is_delayed' => false,
                'notes' => 'Pan-European express rail/truck corridor via Ruhr intermodal hub.',
            ]);

            $s8->items()->create([
                'description' => 'Precision Hydraulic Valve Assemblies',
                'quantity' => 36,
                'unit' => 'europallets',
                'weight_kg' => 14200.00,
            ]);

            $s8->trackingEvents()->create([
                'created_by' => $operator->id,
                'status' => ShipmentStatus::PICKED_UP,
                'location_id' => $rotterdam->id,
                'latitude' => $rotterdam->latitude,
                'longitude' => $rotterdam->longitude,
                'description' => 'Dispatched by DB Schenker intermodal convoy from Rotterdam.',
                'occurred_at' => $now->copy()->subHours(18),
            ]);

            $s8->trackingEvents()->create([
                'created_by' => $operator->id,
                'status' => ShipmentStatus::IN_TRANSIT,
                'custom_location_name' => 'Dortmund Intermodal Hub (A1/A40)',
                'latitude' => 51.5136000,
                'longitude' => 7.4653000,
                'description' => 'Cleared Rhine-Ruhr corridor checkpoint heading northeast toward Hamburg.',
                'occurred_at' => $now->copy()->subHours(7),
            ]);
        }

        // =========================================================================
        // AUDIT LOGS
        // =========================================================================
        AuditLog::create([
            'user_id' => $operator->id,
            'action' => 'status_changed',
            'auditable_type' => Shipment::class,
            'auditable_id' => $s1->id,
            'old_values' => ['current_status' => 'PICKED_UP'],
            'new_values' => ['current_status' => 'IN_TRANSIT'],
            'ip_address' => '127.0.0.1',
            'created_at' => $now->copy()->subDays(4),
        ]);

        AuditLog::create([
            'user_id' => $operator->id,
            'action' => 'created',
            'auditable_type' => \App\Models\ShipmentException::class,
            'auditable_id' => 1,
            'old_values' => null,
            'new_values' => ['type' => 'WEATHER_DELAY', 'severity' => 'MEDIUM', 'status' => 'OPEN'],
            'ip_address' => '127.0.0.1',
            'created_at' => $now->copy()->subHours(12),
        ]);

        // =========================================================================
        // IN-APP DATABASE NOTIFICATIONS
        // =========================================================================
        $customer1->notifications()->create([
            'id' => (string) Str::uuid(),
            'type' => \App\Notifications\ShipmentAlertNotification::class,
            'data' => [
                'title' => 'Shipment Delayed: Weather Alert',
                'message' => 'Shipment ' . $s2->shipment_number . ' is delayed by approximately 18 hours due to storm activity.',
                'shipment_id' => $s2->id,
                'shipment_number' => $s2->shipment_number,
                'severity' => 'MEDIUM',
            ],
            'read_at' => null,
            'created_at' => $now->copy()->subHours(10),
        ]);

        $customer1->notifications()->create([
            'id' => (string) Str::uuid(),
            'type' => \App\Notifications\ShipmentAlertNotification::class,
            'data' => [
                'title' => 'Customs Clearance Notice',
                'message' => 'Shipment ' . $s3->shipment_number . ' at Frankfurt Airport requires documentation review.',
                'shipment_id' => $s3->id,
                'shipment_number' => $s3->shipment_number,
                'severity' => 'HIGH',
            ],
            'read_at' => null,
            'created_at' => $now->copy()->subHours(6),
        ]);

        $customer1->notifications()->create([
            'id' => (string) Str::uuid(),
            'type' => \App\Notifications\ShipmentAlertNotification::class,
            'data' => [
                'title' => 'Shipment Successfully Delivered',
                'message' => 'Shipment ' . $s4->shipment_number . ' has been safely delivered to Jakarta.',
                'shipment_id' => $s4->id,
                'shipment_number' => $s4->shipment_number,
            ],
            'read_at' => $now->copy()->subDays(1),
            'created_at' => $now->copy()->subDays(2),
        ]);
    }
}
