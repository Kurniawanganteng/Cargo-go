<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreExceptionRequest;
use App\Http\Requests\UpdateExceptionRequest;
use App\Http\Resources\ShipmentExceptionResource;
use App\Models\Shipment;
use App\Models\ShipmentException;
use App\Services\ExceptionService;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use InvalidArgumentException;

class ShipmentExceptionController extends Controller
{
    public function __construct(
        private readonly ExceptionService $exceptionService,
    ) {}

    /**
     * List exceptions for a shipment.
     */
    public function index(Shipment $shipment): AnonymousResourceCollection
    {
        $this->authorize('view', $shipment);

        $exceptions = $shipment->exceptions()
            ->with('creator')
            ->latest('detected_at')
            ->get();

        return ShipmentExceptionResource::collection($exceptions);
    }

    /**
     * Store a new exception for a shipment.
     */
    public function store(StoreExceptionRequest $request, Shipment $shipment): JsonResponse
    {
        $this->authorize('create', [ShipmentException::class, $shipment]);

        try {
            $exception = $this->exceptionService->create($shipment, $request->validated(), $request->user()->id);

            return (new ShipmentExceptionResource($exception))
                ->response()
                ->setStatusCode(201);
        } catch (InvalidArgumentException $e) {
            return response()->json([
                'message' => $e->getMessage(),
            ], 422);
        } catch (Exception) {
            return response()->json([
                'message' => 'Unable to create exception.',
            ], 500);
        }
    }

    /**
     * Update an existing shipment exception.
     */
    public function update(UpdateExceptionRequest $request, ShipmentException $exception): ShipmentExceptionResource|JsonResponse
    {
        $this->authorize('update', $exception);

        try {
            $updated = $this->exceptionService->update($exception, $request->validated(), $request->user()->id);

            return new ShipmentExceptionResource($updated);
        } catch (InvalidArgumentException $e) {
            return response()->json([
                'message' => $e->getMessage(),
            ], 422);
        } catch (Exception) {
            return response()->json([
                'message' => 'Unable to update exception.',
            ], 500);
        }
    }
}
