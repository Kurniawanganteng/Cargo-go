<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTrackingEventRequest;
use App\Models\Location;
use App\Models\Shipment;
use App\Services\TrackingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use InvalidArgumentException;

class TrackingEventController extends Controller
{
    public function __construct(
        private readonly TrackingService $trackingService,
    ) {}

    /**
     * Show form for adding a new tracking event.
     */
    public function create(Shipment $shipment): View|RedirectResponse
    {
        $this->authorize('addEvent', $shipment);

        if ($shipment->isDelivered()) {
            return redirect()
                ->route('shipments.show', $shipment)
                ->with('error', 'Cannot add tracking events to a delivered shipment.');
        }

        $locations = Location::active()->orderBy('name')->get();
        $allowedTransitions = config('logistics.status_transitions')[$shipment->current_status->value] ?? [];

        return view('tracking-events.create', compact('shipment', 'locations', 'allowedTransitions'));
    }

    /**
     * Store a new tracking event.
     */
    public function store(StoreTrackingEventRequest $request, Shipment $shipment): RedirectResponse
    {
        $this->authorize('addEvent', $shipment);

        try {
            $this->trackingService->addEvent($shipment, $request->validated(), $request->user()->id);

            return redirect()
                ->route('shipments.show', $shipment)
                ->with('success', 'Tracking event recorded successfully.');
        } catch (InvalidArgumentException $e) {
            return back()->withInput()->withErrors(['status' => $e->getMessage()]);
        }
    }
}
