<?php

namespace Tests\Feature;

use App\Enums\CarrierType;
use App\Enums\ExceptionSeverity;
use App\Enums\ExceptionStatus;
use App\Enums\ExceptionType;
use App\Enums\ShipmentStatus;
use App\Enums\UserRole;
use App\Models\Carrier;
use App\Models\Location;
use App\Models\Shipment;
use App\Models\ShipmentException;
use App\Models\User;
use App\Notifications\ShipmentAlertNotification;
use App\Services\ExceptionService;
use App\Services\TrackingService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OperationsWorkflowTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private User $operator;
    private User $customer;
    private Carrier $carrier;
    private Location $origin;
    private Location $destination;
    private Shipment $shipment;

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

        $this->shipment = Shipment::create([
            'shipment_number' => 'CT-WORKFLOW-001',
            'customer_id' => $this->customer->id,
            'carrier_id' => $this->carrier->id,
            'origin_id' => $this->origin->id,
            'destination_id' => $this->destination->id,
            'current_status' => ShipmentStatus::IN_TRANSIT,
            'cargo_type' => 'CONTAINER',
            'weight_kg' => 12000,
            'volume_cbm' => 30,
            'expected_departure' => now()->subDays(5),
            'expected_arrival' => now()->addDays(5),
            'estimated_arrival' => now()->addDays(5),
        ]);
    }

    public function test_admin_can_render_all_authenticated_pages_without_errors(): void
    {
        $routes = [
            route('dashboard'),
            route('shipments.index'),
            route('shipments.show', $this->shipment),
            route('shipments.create'),
            route('shipments.edit', $this->shipment),
            route('shipments.tracking.create', $this->shipment),
            route('shipments.exceptions.create', $this->shipment),
            route('exceptions.index'),
            route('notifications.index'),
            route('carriers.index'),
            route('carriers.create'),
            route('locations.index'),
            route('locations.create'),
            route('users.index'),
            route('audit-logs.index'),
            route('settings.index'),
        ];

        foreach ($routes as $url) {
            $response = $this->actingAs($this->admin)->get($url);
            $response->assertStatus(200);
        }
    }

    public function test_operator_can_investigate_and_resolve_exception_via_patch(): void
    {
        $exception = ShipmentException::create([
            'shipment_id' => $this->shipment->id,
            'created_by' => $this->operator->id,
            'type' => ExceptionType::PORT_CONGESTION,
            'severity' => ExceptionSeverity::MEDIUM,
            'status' => ExceptionStatus::OPEN,
            'notes' => 'Berth congestion reported.',
            'detected_at' => now()->subHours(2),
        ]);

        // Step 1: OPEN -> INVESTIGATING
        $resInvestigate = $this->actingAs($this->operator)
            ->patch(route('exceptions.update', $exception), ['status' => 'INVESTIGATING']);

        $resInvestigate->assertRedirect();
        $this->assertEquals(ExceptionStatus::INVESTIGATING, $exception->fresh()->status);
        $this->assertNull($exception->fresh()->resolved_at);

        // Step 2: INVESTIGATING -> RESOLVED
        $resResolve = $this->actingAs($this->operator)
            ->patch(route('exceptions.update', $exception), ['status' => 'RESOLVED']);

        $resResolve->assertRedirect();
        $this->assertEquals(ExceptionStatus::RESOLVED, $exception->fresh()->status);
        $this->assertNotNull($exception->fresh()->resolved_at);
    }

    public function test_customer_cannot_resolve_exception(): void
    {
        $exception = ShipmentException::create([
            'shipment_id' => $this->shipment->id,
            'created_by' => $this->operator->id,
            'type' => ExceptionType::WEATHER_DELAY,
            'severity' => ExceptionSeverity::LOW,
            'status' => ExceptionStatus::OPEN,
            'notes' => 'High winds.',
            'detected_at' => now(),
        ]);

        $response = $this->actingAs($this->customer)
            ->patch(route('exceptions.update', $exception), ['status' => 'RESOLVED']);

        $response->assertStatus(403);
    }

    public function test_notifications_page_renders_and_mark_all_read_works(): void
    {
        $this->customer->notify(new ShipmentAlertNotification(
            $this->shipment,
            'Customs Clearance Notice',
            'Shipment CT-WORKFLOW-001 needs customs review.',
            'HIGH'
        ));

        $page = $this->actingAs($this->customer)->get(route('notifications.index'));
        $page->assertStatus(200);
        $page->assertSee('Customs Clearance Notice');
        $page->assertSee('CT-WORKFLOW-001');

        $this->assertEquals(1, $this->customer->fresh()->unreadNotifications->count());

        $markAll = $this->actingAs($this->customer)->post(route('notifications.readAll'));
        $markAll->assertRedirect();

        $this->assertEquals(0, $this->customer->fresh()->unreadNotifications->count());
    }

    public function test_creating_exception_and_delivery_triggers_database_notifications(): void
    {
        $exceptionService = app(ExceptionService::class);
        $trackingService = app(TrackingService::class);

        $exceptionService->create($this->shipment, [
            'type' => ExceptionType::CUSTOMS_HOLD->value,
            'severity' => ExceptionSeverity::HIGH->value,
            'notes' => 'Additional invoice annex requested.',
        ], $this->operator->id);

        $this->assertGreaterThanOrEqual(1, $this->customer->fresh()->notifications->count());
        $this->assertGreaterThanOrEqual(1, $this->admin->fresh()->notifications->count());

        $trackingService->addEvent($this->shipment, [
            'status' => ShipmentStatus::DELIVERED->value,
            'location_id' => $this->destination->id,
            'description' => 'Discharged and delivered.',
            'occurred_at' => now(),
        ], $this->operator->id);

        $this->assertGreaterThanOrEqual(2, $this->customer->fresh()->notifications->count());
    }

    public function test_home_page_includes_3d_globe_canvas_and_corridors(): void
    {
        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertSee('global-globe-viz');
        $response->assertSee('Transpacific Maritime');
    }

    public function test_admin_audit_logs_render_inspect_payload_modal_data(): void
    {
        \App\Models\AuditLog::create([
            'user_id' => $this->operator->id,
            'action' => 'status_changed',
            'auditable_type' => Shipment::class,
            'auditable_id' => $this->shipment->id,
            'old_values' => ['current_status' => 'PICKED_UP'],
            'new_values' => ['current_status' => 'IN_TRANSIT'],
            'ip_address' => '127.0.0.1',
        ]);

        $response = $this->actingAs($this->admin)->get(route('audit-logs.index'));
        $response->assertStatus(200);
        $response->assertSee('Inspect Payload');
        $response->assertSee('openAuditPayloadModal');
        $response->assertSee('audit-payload-modal');
    }
}
