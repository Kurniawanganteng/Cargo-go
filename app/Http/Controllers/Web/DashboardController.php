<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Shipment;
use App\Services\EtaService;
use App\Services\ExceptionService;
use App\Services\RouteGeometryService;
use App\Services\ShipmentService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(
        private readonly ShipmentService $shipmentService,
        private readonly ExceptionService $exceptionService,
        private readonly RouteGeometryService $routeGeometry,
        private readonly EtaService $etaService,
    ) {}

    /**
     * Show dashboard with statistics, live fleet distribution map, charts, and exceptions.
     * Role-aware: customer only sees their data.
     */
    public function index(Request $request): View
    {
        $user = $request->user();
        $customerId = $user->isCustomer() ? $user->id : null;

        $stats = $this->shipmentService->getStatistics($customerId);
        $shipmentsByCarrier = $this->shipmentService->getShipmentsByCarrier($customerId);

        $recentShipments = Shipment::with(['customer', 'carrier', 'origin', 'destination'])
            ->when($customerId, fn($query) => $query->forCustomer($customerId))
            ->latest()
            ->take(8)
            ->get();

        $openExceptions = $this->exceptionService->getOpenExceptions($customerId);

        // Global Fleet Distribution Map Data (all shipments with routes and current telemetry)
        $distributionMapShipments = Shipment::with(['customer', 'carrier', 'origin', 'destination', 'trackingEvents'])
            ->when($customerId, fn($query) => $query->forCustomer($customerId))
            ->get()
            ->map(function ($s) {
                $carrierType = $s->carrier?->type?->value ?? 'SEA';
                $waypoints = $s->trackingEvents
                    ->filter(fn($e) => $e->coordinates !== null)
                    ->map(fn($e) => [
                        'lat' => (float) $e->coordinates['lat'],
                        'lng' => (float) $e->coordinates['lng'],
                        'name' => $e->location_name,
                        'status' => $e->status->label(),
                        'date' => $e->occurred_at ? $e->occurred_at->format('M d, H:i') : '',
                    ])->values()->toArray();

                $anchors = [];
                if ($s->origin?->latitude && $s->origin?->longitude) {
                    $anchors[] = ['lat' => (float) $s->origin->latitude, 'lng' => (float) $s->origin->longitude];
                }
                foreach ($waypoints as $wp) {
                    $anchors[] = ['lat' => (float) $wp['lat'], 'lng' => (float) $wp['lng']];
                }
                if ($s->destination?->latitude && $s->destination?->longitude) {
                    $anchors[] = ['lat' => (float) $s->destination->latitude, 'lng' => (float) $s->destination->longitude];
                }

                $routePoints = $this->routeGeometry->buildRoutePoints($anchors, $carrierType, true);

                $latestEvent = $s->trackingEvents->last();
                $currentCoord = null;
                $hasMidWaypoint = $latestEvent?->coordinates
                    && $s->origin?->latitude
                    && (abs((float) $latestEvent->coordinates['lat'] - (float) $s->origin->latitude) > 0.25
                        || abs((float) $latestEvent->coordinates['lng'] - (float) $s->origin->longitude) > 0.25);

                if ($s->current_status->value === 'DELIVERED' && $s->destination?->latitude) {
                    $currentCoord = [
                        'lat' => (float) $s->destination->latitude,
                        'lng' => (float) $s->destination->longitude,
                    ];
                } elseif (in_array($s->current_status->value, ['CREATED', 'BOOKED'], true) && $s->origin?->latitude) {
                    $currentCoord = [
                        'lat' => (float) $s->origin->latitude,
                        'lng' => (float) $s->origin->longitude,
                    ];
                } elseif ($hasMidWaypoint) {
                    $currentCoord = $latestEvent->coordinates;
                } elseif (!empty($routePoints)) {
                    // Place active vessel/aircraft/truck along its realistic SEA/AIR/LAND path instead of cutting across land
                    $ratio = max(0.25, min(0.75, $this->etaService->calculateProgress($s) / 100));
                    $currentCoord = $this->routeGeometry->samplePointAlongPath($routePoints, $ratio);
                }

                return [
                    'id' => $s->id,
                    'number' => $s->shipment_number,
                    'status' => $s->current_status->value,
                    'status_label' => $s->current_status->label(),
                    'carrier' => $s->carrier?->name ?? 'Carrier',
                    'carrier_code' => $s->carrier?->code ?? '',
                    'carrier_type' => $carrierType,
                    'carrier_icon' => $carrierType,
                    'customer' => $s->customer?->name ?? 'Customer',
                    'is_delayed' => (bool) $s->is_delayed,
                    'delay_hours' => $s->delay_hours ? (float) $s->delay_hours : null,
                    'delay_severity' => $s->delay_severity?->value,
                    'cargo_type' => $s->cargo_type ?? 'General',
                    'weight_kg' => (float) ($s->weight_kg ?? 0),
                    'origin' => $s->origin ? [
                        'code' => $s->origin->code,
                        'name' => $s->origin->name,
                        'city' => $s->origin->city,
                        'country' => $s->origin->country,
                        'lat' => (float) $s->origin->latitude,
                        'lng' => (float) $s->origin->longitude,
                    ] : null,
                    'destination' => $s->destination ? [
                        'code' => $s->destination->code,
                        'name' => $s->destination->name,
                        'city' => $s->destination->city,
                        'country' => $s->destination->country,
                        'lat' => (float) $s->destination->latitude,
                        'lng' => (float) $s->destination->longitude,
                    ] : null,
                    'current' => $currentCoord,
                    'waypoints' => $waypoints,
                    'route_points' => $routePoints,
                    'url' => route('shipments.show', $s),
                ];
            })
            ->filter(fn($s) => $s['origin'] !== null && $s['destination'] !== null)
            ->values();

        return view('dashboard.index', compact(
            'stats',
            'shipmentsByCarrier',
            'recentShipments',
            'openExceptions',
            'distributionMapShipments'
        ));
    }
}
