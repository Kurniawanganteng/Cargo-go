<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreLocationRequest;
use App\Http\Requests\UpdateLocationRequest;
use App\Models\Location;
use App\Services\AuditService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LocationController extends Controller
{
    public function __construct(
        private readonly AuditService $auditService,
    ) {}

    /**
     * List locations. Admin only for management.
     */
    public function index(): View
    {
        $this->authorize('viewAny', Location::class);

        $locations = Location::paginate(15);

        return view('locations.index', compact('locations'));
    }

    /**
     * Show form for adding a location.
     */
    public function create(): View
    {
        $this->authorize('create', Location::class);

        return view('locations.create');
    }

    /**
     * Store a newly created location.
     */
    public function store(StoreLocationRequest $request): RedirectResponse
    {
        $this->authorize('create', Location::class);

        $location = Location::create($request->validated());

        $this->auditService->log('created', $location, null, $location->toArray(), $request->user()->id);

        return redirect()
            ->route('locations.index')
            ->with('success', 'Location created successfully.');
    }

    /**
     * Show form for editing a location.
     */
    public function edit(Location $location): View
    {
        $this->authorize('update', $location);

        return view('locations.edit', compact('location'));
    }

    /**
     * Update an existing location.
     */
    public function update(UpdateLocationRequest $request, Location $location): RedirectResponse
    {
        $this->authorize('update', $location);

        $oldValues = $location->toArray();
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active');

        $location->update($data);

        $this->auditService->log('updated', $location, $oldValues, $location->fresh()->toArray(), $request->user()->id);

        return redirect()
            ->route('locations.index')
            ->with('success', 'Location updated successfully.');
    }

    /**
     * Delete a location if unused in shipments or tracking events.
     */
    public function destroy(Request $request, Location $location): RedirectResponse
    {
        $this->authorize('delete', $location);

        if (
            $location->originShipments()->exists()
            || $location->destinationShipments()->exists()
            || $location->trackingEvents()->exists()
        ) {
            return redirect()
                ->route('locations.index')
                ->with('error', 'Cannot delete location referenced by shipments or tracking history. Deactivate it instead.');
        }

        $oldValues = $location->toArray();
        $this->auditService->log('deleted', $location, $oldValues, null, $request->user()->id);
        $location->delete();

        return redirect()
            ->route('locations.index')
            ->with('success', 'Location deleted successfully.');
    }
}
