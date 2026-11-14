<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreLocationRequest;
use App\Http\Resources\LocationResource;
use App\Models\Location;
use App\Services\AuditService;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class LocationController extends Controller
{
    public function __construct(
        private readonly AuditService $auditService,
    ) {}

    /**
     * List all locations.
     */
    public function index(): AnonymousResourceCollection
    {
        $this->authorize('viewAny', Location::class);

        $locations = Location::all();

        return LocationResource::collection($locations);
    }

    /**
     * Store a new location (Admin only).
     */
    public function store(StoreLocationRequest $request): JsonResponse
    {
        $this->authorize('create', Location::class);

        try {
            $location = Location::create($request->validated());

            $this->auditService->log('created', $location, null, $location->toArray(), $request->user()->id);

            return (new LocationResource($location))
                ->response()
                ->setStatusCode(201);
        } catch (Exception) {
            return response()->json([
                'message' => 'Unable to create location.',
            ], 500);
        }
    }
}
