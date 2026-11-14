<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCarrierRequest;
use App\Http\Resources\CarrierResource;
use App\Models\Carrier;
use App\Services\AuditService;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class CarrierController extends Controller
{
    public function __construct(
        private readonly AuditService $auditService,
    ) {}

    /**
     * List all carriers.
     */
    public function index(): AnonymousResourceCollection
    {
        $this->authorize('viewAny', Carrier::class);

        $carriers = Carrier::all();

        return CarrierResource::collection($carriers);
    }

    /**
     * Store a new carrier (Admin only).
     */
    public function store(StoreCarrierRequest $request): JsonResponse
    {
        $this->authorize('create', Carrier::class);

        try {
            $carrier = Carrier::create($request->validated());

            $this->auditService->log('created', $carrier, null, $carrier->toArray(), $request->user()->id);

            return (new CarrierResource($carrier))
                ->response()
                ->setStatusCode(201);
        } catch (Exception) {
            return response()->json([
                'message' => 'Unable to create carrier.',
            ], 500);
        }
    }
}
