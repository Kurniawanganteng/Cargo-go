<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreShipmentRequest;
use App\Http\Requests\UpdateShipmentRequest;
use App\Http\Resources\ShipmentResource;
use App\Models\Shipment;
use App\Services\ShipmentService;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;
use InvalidArgumentException;

class ShipmentController extends Controller
{
    public function __construct(
        private readonly ShipmentService $shipmentService,
    ) {}

    /**
     * List shipments with filters and pagination. Customer-filtered.
     */
    public function index(Request $request): AnonymousResourceCollection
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

        $perPage = (int) $request->input('per_page', 15);
        $shipments = $this->shipmentService->list($filters, $perPage);

        return ShipmentResource::collection($shipments);
    }

    /**
     * Create a new shipment.
     */
    public function store(StoreShipmentRequest $request): JsonResponse
    {
        $this->authorize('create', Shipment::class);

        try {
            $shipment = $this->shipmentService->create($request->validated(), $request->user()->id);

            return (new ShipmentResource($shipment))
                ->response()
                ->setStatusCode(201);
        } catch (InvalidArgumentException $e) {
            return response()->json([
                'message' => $e->getMessage(),
            ], 422);
        } catch (Exception) {
            return response()->json([
                'message' => 'Unable to create shipment.',
            ], 500);
        }
    }

    /**
     * Get a single shipment with relations.
     */
    public function show(Shipment $shipment): ShipmentResource
    {
        $this->authorize('view', $shipment);

        $shipment->load([
            'customer',
            'carrier',
            'origin',
            'destination',
            'items',
            'trackingEvents.location',
            'exceptions.creator',
        ]);

        return new ShipmentResource($shipment);
    }

    /**
     * Update an existing shipment.
     */
    public function update(UpdateShipmentRequest $request, Shipment $shipment): ShipmentResource|JsonResponse
    {
        $this->authorize('update', $shipment);

        try {
            $updated = $this->shipmentService->update($shipment, $request->validated(), $request->user()->id);

            return new ShipmentResource($updated);
        } catch (InvalidArgumentException $e) {
            return response()->json([
                'message' => $e->getMessage(),
            ], 422);
        } catch (Exception) {
            return response()->json([
                'message' => 'Unable to update shipment.',
            ], 500);
        }
    }

    /**
     * Delete a shipment.
     */
    public function destroy(Shipment $shipment): Response|JsonResponse
    {
        $this->authorize('delete', $shipment);

        try {
            $this->shipmentService->delete($shipment, auth()->id());

            return response()->noContent();
        } catch (InvalidArgumentException $e) {
            return response()->json([
                'message' => $e->getMessage(),
            ], 422);
        } catch (Exception) {
            return response()->json([
                'message' => 'Unable to delete shipment.',
            ], 500);
        }
    }
}
