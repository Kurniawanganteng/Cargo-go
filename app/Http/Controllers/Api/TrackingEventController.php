<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTrackingEventRequest;
use App\Http\Resources\TrackingEventResource;
use App\Models\Shipment;
use App\Services\TrackingService;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use InvalidArgumentException;

class TrackingEventController extends Controller
{
    public function __construct(
        private readonly TrackingService $trackingService,
    ) {}

    /**
     * List tracking events for a shipment.
     */
    public function index(Shipment $shipment): AnonymousResourceCollection
    {
        $this->authorize('view', $shipment);

        $timeline = $this->trackingService->getTimeline($shipment);

        return TrackingEventResource::collection($timeline);
    }

    /**
     * Store a new tracking event for a shipment.
     */
    public function store(StoreTrackingEventRequest $request, Shipment $shipment): JsonResponse
    {
        $this->authorize('addEvent', $shipment);

        try {
            $event = $this->trackingService->addEvent($shipment, $request->validated(), $request->user()->id);

            return (new TrackingEventResource($event))
                ->response()
                ->setStatusCode(201);
        } catch (InvalidArgumentException $e) {
            return response()->json([
                'message' => $e->getMessage(),
            ], 422);
        } catch (Exception) {
            return response()->json([
                'message' => 'Unable to record tracking event.',
            ], 500);
        }
    }
}
