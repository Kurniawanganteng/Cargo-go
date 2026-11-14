<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreLocationRequest;
use App\Models\Location;
use App\Services\AuditService;
use Illuminate\Http\RedirectResponse;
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
}
