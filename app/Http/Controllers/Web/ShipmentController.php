<?php

namespace App\Http\Controllers\Web;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreShipmentRequest;
use App\Http\Requests\UpdateShipmentRequest;
use App\Models\Carrier;
use App\Models\Location;
use App\Models\Shipment;
use App\Models\User;
use App\Services\EtaService;
use App\Services\RouteGeometryService;
use App\Services\ShipmentService;
use App\Services\TrackingService;
use App\Services\WeatherService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use InvalidArgumentException;

class ShipmentController extends Controller
{
    public function __construct(
        private readonly ShipmentService $shipmentService,
        private readonly TrackingService $trackingService,
        private readonly WeatherService $weatherService,
        private readonly EtaService $etaService,
        private readonly RouteGeometryService $routeGeometry,
    ) {}

    /**
     * List shipments with filters, search, and pagination.
     * Role-aware: customers only see their own shipments.
     */
    public function index(Request $request): View
    {
        $this->authorize('viewAny', Shipment::class);

        $filters = $request->only([
            'search',
            'status',
            'carrier_id',
            'origin_id',
            'destination_id',
            'is_delayed',
            'date_from',
            'date_to',
            'sort_by',
            'sort_dir',
        ]);

        if ($request->user()->isCustomer()) {
            $filters['customer_id'] = $request->user()->id;
        }

        $shipments = $this->shipmentService->list($filters);
        $carriers = Carrier::active()->orderBy('name')->get();
        $locations = Location::active()->orderBy('name')->get();

        return view('shipments.index', compact('shipments', 'carriers', 'locations', 'filters'));
    }

    /**
     * Detail view with tracking events, exceptions, map data, weather, and ETA progress.
     */
    public function show(Shipment $shipment): View
    {
        $this->authorize('view', $shipment);

        $shipment->load([
            'customer',
            'carrier',
            'origin',
            'destination',
            'items',
            'exceptions.creator',
        ]);

        $timeline = $this->trackingService->getTimeline($shipment);

        // Latest known route coordinates for current marker
        $coords = null;
        $latestEvent = $shipment->latestTrackingEvent();
        if ($latestEvent?->coordinates) {
            $coords = $latestEvent->coordinates;
        } elseif ($shipment->origin?->latitude && $shipment->origin?->longitude) {
            $coords = [
                'lat' => (float) $shipment->origin->latitude,
                'lng' => (float) $shipment->origin->longitude,
            ];
        }

        // Destination coordinates for operational weather context
        $weatherCoords = ($shipment->destination?->latitude && $shipment->destination?->longitude)
            ? [
                'lat' => (float) $shipment->destination->latitude,
                'lng' => (float) $shipment->destination->longitude,
            ]
            : $coords;

        $weather = $weatherCoords ? $this->weatherService->getWeather($weatherCoords['lat'], $weatherCoords['lng']) : null;
        $progress = $this->etaService->calculateProgress($shipment);

        $waypoints = $timeline->filter(fn($event) => $event->coordinates !== null)->map(fn($event) => [
            'name' => $event->location_name,
            'status' => $event->status?->value ?? $event->status,
            'lat' => (float) $event->coordinates['lat'],
            'lng' => (float) $event->coordinates['lng'],
            'occurred_at' => $event->occurred_at?->format('Y-m-d H:i'),
        ])->values()->toArray();

        $carrierType = $shipment->carrier?->type?->value ?? 'SEA';
        $anchors = [];
        if ($shipment->origin?->latitude && $shipment->origin?->longitude) {
            $anchors[] = ['lat' => (float) $shipment->origin->latitude, 'lng' => (float) $shipment->origin->longitude];
        }
        foreach ($waypoints as $wp) {
            $anchors[] = ['lat' => $wp['lat'], 'lng' => $wp['lng']];
        }
        if ($shipment->destination?->latitude && $shipment->destination?->longitude) {
            $anchors[] = ['lat' => (float) $shipment->destination->latitude, 'lng' => (float) $shipment->destination->longitude];
        }

        // Map data structure for Leaflet
        $mapData = [
            'carrier_type' => $carrierType,
            'origin' => $shipment->origin ? [
                'name' => $shipment->origin->name,
                'lat' => (float) $shipment->origin->latitude,
                'lng' => (float) $shipment->origin->longitude,
            ] : null,
            'destination' => $shipment->destination ? [
                'name' => $shipment->destination->name,
                'lat' => (float) $shipment->destination->latitude,
                'lng' => (float) $shipment->destination->longitude,
            ] : null,
            'current' => $coords,
            'waypoints' => $waypoints,
            'route_points' => $this->routeGeometry->buildRoutePoints($anchors, $carrierType, true),
        ];

        $trackingEvents = $timeline;
        $exceptions = $shipment->exceptions;

        return view('shipments.show', compact('shipment', 'timeline', 'trackingEvents', 'exceptions', 'weather', 'progress', 'mapData'));
    }

    /**
     * Show shipment creation form (admin/operator only).
     */
    public function create(): View
    {
        $this->authorize('create', Shipment::class);

        $carriers = Carrier::active()->orderBy('name')->get();
        $locations = Location::active()->orderBy('name')->get();
        $customers = User::where('role', UserRole::CUSTOMER)->orderBy('name')->get();

        return view('shipments.create', compact('carriers', 'locations', 'customers'));
    }

    /**
     * Create a new shipment.
     */
    public function store(StoreShipmentRequest $request): RedirectResponse
    {
        $this->authorize('create', Shipment::class);

        try {
            $shipment = $this->shipmentService->create($request->validated(), $request->user()->id);

            return redirect()
                ->route('shipments.show', $shipment)
                ->with('success', 'Shipment created successfully.');
        } catch (InvalidArgumentException $e) {
            return back()->withInput()->withErrors(['error' => $e->getMessage()]);
        }
    }

    /**
     * Show edit form.
     */
    public function edit(Shipment $shipment): View
    {
        $this->authorize('update', $shipment);

        $carriers = Carrier::active()->orderBy('name')->get();
        $locations = Location::active()->orderBy('name')->get();
        $customers = User::where('role', UserRole::CUSTOMER)->orderBy('name')->get();
        $shipment->load('items');

        return view('shipments.edit', compact('shipment', 'carriers', 'locations', 'customers'));
    }

    /**
     * Update an existing shipment.
     */
    public function update(UpdateShipmentRequest $request, Shipment $shipment): RedirectResponse
    {
        $this->authorize('update', $shipment);

        try {
            $this->shipmentService->update($shipment, $request->validated(), $request->user()->id);

            return redirect()
                ->route('shipments.show', $shipment)
                ->with('success', 'Shipment updated successfully.');
        } catch (InvalidArgumentException $e) {
            return back()->withInput()->withErrors(['error' => $e->getMessage()]);
        }
    }

    /**
     * Delete a shipment (admin only).
     */
    public function destroy(Shipment $shipment): RedirectResponse
    {
        $this->authorize('delete', $shipment);

        try {
            $this->shipmentService->delete($shipment, auth()->id());

            return redirect()
                ->route('shipments.index')
                ->with('success', 'Shipment deleted successfully.');
        } catch (InvalidArgumentException $e) {
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }
}
