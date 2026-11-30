<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Shipment;
use App\Services\ExceptionService;
use App\Services\ShipmentService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(
        private readonly ShipmentService $shipmentService,
        private readonly ExceptionService $exceptionService,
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
                $latestEvent = $s->trackingEvents->last();
                $currentCoord = null;

                if ($latestEvent?->coordinates) {
                    $currentCoord = $latestEvent->coordinates;
                } elseif ($s->origin?->latitude && $s->destination?->latitude) {
                    if ($s->current_status->value === 'DELIVERED') {
                        $currentCoord = [
                            'lat' => (float) $s->destination->latitude,
                            'lng' => (float) $s->destination->longitude,
                        ];
                    } elseif ($s->current_status->value === 'CREATED' || $s->current_status->value === 'BOOKED') {
                        $currentCoord = [
                            'lat' => (float) $s->origin->latitude,
                            'lng' => (float) $s->origin->longitude,
                        ];
                    } else {
                        // In Transit position (interpolated halfway, handling Pacific antimeridian)
                        $origLng = (float) $s->origin->longitude;
                        $destLng = (float) $s->destination->longitude;
                        if (abs($destLng - $origLng) > 180) {
                            $destLng += ($destLng > $origLng) ? -360 : 360;
                        }
                        $midLng = ($origLng + $destLng) / 2;
                        if ($midLng > 180) {
                            $midLng -= 360;
                        } elseif ($midLng < -180) {
                            $midLng += 360;
                        }
                        $currentCoord = [
                            'lat' => ((float) $s->origin->latitude + (float) $s->destination->latitude) / 2,
                            'lng' => $midLng,
                        ];
                    }
                }

                return [
                    'id' => $s->id,
                    'number' => $s->shipment_number,
                    'status' => $s->current_status->value,
                    'status_label' => $s->current_status->label(),
                    'carrier' => $s->carrier?->name ?? 'Carrier',
                    'carrier_code' => $s->carrier?->code ?? '',
                    'carrier_type' => $s->carrier?->type?->value ?? 'SEA',
                    'carrier_icon' => $s->carrier?->type?->value ?? 'SEA',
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
                    'waypoints' => $s->trackingEvents
                        ->filter(fn($e) => $e->coordinates !== null)
                        ->map(fn($e) => [
                            'lat' => $e->coordinates['lat'],
                            'lng' => $e->coordinates['lng'],
                            'name' => $e->location_name,
                            'status' => $e->status->label(),
                            'date' => $e->occurred_at ? $e->occurred_at->format('M d, H:i') : '',
                        ])->values()->toArray(),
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
