<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Carrier;
use App\Models\Location;
use App\Models\Shipment;
use App\Services\EtaService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __construct(
        private readonly EtaService $etaService,
    ) {}

    /**
     * Show the Cargo Go international home page with global corridors,
     * port/airport hubs, partner carriers, and privacy-safe waybill lookup.
     */
    public function index(Request $request): View
    {
        $locations = Location::where('is_active', true)
            ->orderBy('type')
            ->orderBy('name')
            ->get();

        $carriers = Carrier::where('is_active', true)
            ->orderBy('type')
            ->orderBy('name')
            ->get();

        $stats = [
            'countries' => $locations->pluck('country')->filter()->unique()->count(),
            'ports' => $locations->where('type', 'PORT')->count(),
            'airports' => $locations->where('type', 'AIRPORT')->count(),
            'carriers' => $carriers->count(),
            'active_shipments' => Shipment::where('current_status', '!=', 'DELIVERED')->count(),
            'in_transit' => Shipment::where('current_status', 'IN_TRANSIT')->count(),
        ];

        $corridors = [
            [
                'id' => 'transpacific',
                'name' => 'Transpacific Maritime',
                'route' => 'Shanghai (CNSHA) → Los Angeles (USLAX)',
                'mode' => 'SEA',
                'transit' => '11–14 Days',
                'origin_code' => 'CNSHA',
                'destination_code' => 'USLAX',
                'focus_lat' => 32.5,
                'focus_lng' => -175.0,
                'focus_alt' => 2.1,
                'description' => 'High-frequency container vessel corridor connecting East Asian manufacturing hubs to the US West Coast.',
            ],
            [
                'id' => 'asia-europe',
                'name' => 'Asia – Europe Sea Lane',
                'route' => 'Singapore (SGSIN) / Jakarta (IDTPP) → Rotterdam (NLRTM)',
                'mode' => 'SEA',
                'transit' => '21–26 Days',
                'origin_code' => 'SGSIN',
                'destination_code' => 'NLRTM',
                'focus_lat' => 26.0,
                'focus_lng' => 54.0,
                'focus_alt' => 2.15,
                'description' => 'Deep-sea maritime route linking Southeast Asian transshipment ports with Northern European terminals.',
            ],
            [
                'id' => 'middle-east-air',
                'name' => 'Intercontinental Air Express',
                'route' => 'Jakarta (CGK) / Singapore (SIN) → Frankfurt (FRA)',
                'mode' => 'AIR',
                'transit' => '16–24 Hours',
                'origin_code' => 'SIN',
                'destination_code' => 'FRA',
                'focus_lat' => 28.0,
                'focus_lng' => 60.0,
                'focus_alt' => 2.05,
                'description' => 'Time-definite air freighters serving high-value medical, automotive, and electronics cargo.',
            ],
            [
                'id' => 'europe-intermodal',
                'name' => 'North Europe Port & Rail',
                'route' => 'Rotterdam (NLRTM) ↔ Hamburg (DEHAM) ↔ Frankfurt (FRA)',
                'mode' => 'LAND',
                'transit' => '1–2 Days',
                'origin_code' => 'NLRTM',
                'destination_code' => 'DEHAM',
                'focus_lat' => 51.5,
                'focus_lng' => 7.0,
                'focus_alt' => 1.35,
                'description' => 'Cross-border overland and rail distribution across European gateway ports and inland terminals.',
            ],
        ];

        $networkHubs = $locations->map(fn ($loc) => [
            'name' => $loc->name,
            'code' => $loc->code,
            'city' => $loc->city,
            'country' => $loc->country,
            'type' => $loc->type,
            'lat' => (float) $loc->latitude,
            'lng' => (float) $loc->longitude,
        ])->values();

        // Sanitized active freight lane arcs from live shipments (aggregate telemetry only, no customer PII)
        $networkLanes = Shipment::with(['origin', 'destination', 'carrier'])
            ->whereHas('origin')
            ->whereHas('destination')
            ->latest()
            ->take(12)
            ->get()
            ->map(fn ($s) => [
                'origin_code' => $s->origin->code,
                'destination_code' => $s->destination->code,
                'origin_lat' => (float) $s->origin->latitude,
                'origin_lng' => (float) $s->origin->longitude,
                'dest_lat' => (float) $s->destination->latitude,
                'dest_lng' => (float) $s->destination->longitude,
                'mode' => $s->carrier?->type?->value ?? 'SEA',
                'status' => $s->current_status->value,
                'is_delayed' => (bool) $s->is_delayed,
            ])
            ->values();

        // Quick-track suggestion chips (public waybill identifiers only)
        $sampleWaybills = Shipment::with(['origin', 'destination'])
            ->latest()
            ->take(3)
            ->get()
            ->map(fn ($s) => [
                'number' => $s->shipment_number,
                'lane' => ($s->origin?->code ?? 'ORG') . ' → ' . ($s->destination?->code ?? 'DST'),
            ])
            ->values();

        // Privacy-safe public waybill lookup by exact shipment number
        $trackingQuery = trim((string) $request->query('track', ''));
        $trackedShipment = null;
        $trackingNotFound = false;

        if ($trackingQuery !== '') {
            $shipment = Shipment::with(['origin', 'destination', 'carrier', 'trackingEvents.location'])
                ->where('shipment_number', $trackingQuery)
                ->first();

            if ($shipment) {
                $trackedShipment = [
                    'shipment_number' => $shipment->shipment_number,
                    'status' => $shipment->current_status->value,
                    'status_label' => $shipment->current_status->label(),
                    'progress' => $this->etaService->calculateProgress($shipment),
                    'carrier_name' => $shipment->carrier?->name ?? 'Assigned Carrier',
                    'carrier_type' => $shipment->carrier?->type?->value ?? 'SEA',
                    'origin' => $shipment->origin ? [
                        'name' => $shipment->origin->name,
                        'code' => $shipment->origin->code,
                        'city' => $shipment->origin->city,
                        'country' => $shipment->origin->country,
                        'lat' => (float) $shipment->origin->latitude,
                        'lng' => (float) $shipment->origin->longitude,
                    ] : null,
                    'destination' => $shipment->destination ? [
                        'name' => $shipment->destination->name,
                        'code' => $shipment->destination->code,
                        'city' => $shipment->destination->city,
                        'country' => $shipment->destination->country,
                        'lat' => (float) $shipment->destination->latitude,
                        'lng' => (float) $shipment->destination->longitude,
                    ] : null,
                    'expected_arrival' => $shipment->expected_arrival?->format('M d, Y · H:i'),
                    'estimated_arrival' => $shipment->estimated_arrival?->format('M d, Y · H:i'),
                    'is_delayed' => (bool) $shipment->is_delayed,
                    'delay_hours' => $shipment->delay_hours ? (int) round((float) $shipment->delay_hours) : null,
                    'waypoints' => $shipment->trackingEvents
                        ->filter(fn ($ev) => $ev->coordinates !== null)
                        ->map(fn ($ev) => [
                            'lat' => (float) $ev->coordinates['lat'],
                            'lng' => (float) $ev->coordinates['lng'],
                            'location' => $ev->location?->name ?? $ev->custom_location_name ?? 'Transit Checkpoint',
                            'status' => $ev->status->label(),
                        ])
                        ->values(),
                    'events' => $shipment->trackingEvents
                        ->sortByDesc('occurred_at')
                        ->take(5)
                        ->map(fn ($ev) => [
                            'status' => $ev->status->label(),
                            'location' => $ev->location?->name ?? $ev->custom_location_name ?? 'Transit Checkpoint',
                            'description' => $ev->description,
                            'occurred_at' => $ev->occurred_at?->format('M d, Y · H:i'),
                        ])
                        ->values(),
                ];
            } else {
                $trackingNotFound = true;
            }
        }

        return view('home', compact(
            'locations',
            'carriers',
            'stats',
            'corridors',
            'networkHubs',
            'networkLanes',
            'sampleWaybills',
            'trackingQuery',
            'trackedShipment',
            'trackingNotFound'
        ));
    }
}
