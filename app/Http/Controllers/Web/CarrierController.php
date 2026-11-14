<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCarrierRequest;
use App\Models\Carrier;
use App\Services\AuditService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CarrierController extends Controller
{
    public function __construct(
        private readonly AuditService $auditService,
    ) {}

    /**
     * List carriers. Admin only for management.
     */
    public function index(): View
    {
        $this->authorize('viewAny', Carrier::class);

        $carriers = Carrier::withCount('shipments')->paginate(15);

        return view('carriers.index', compact('carriers'));
    }

    /**
     * Show form for adding a carrier.
     */
    public function create(): View
    {
        $this->authorize('create', Carrier::class);

        return view('carriers.create');
    }

    /**
     * Store a newly created carrier.
     */
    public function store(StoreCarrierRequest $request): RedirectResponse
    {
        $this->authorize('create', Carrier::class);

        $carrier = Carrier::create($request->validated());

        $this->auditService->log('created', $carrier, null, $carrier->toArray(), $request->user()->id);

        return redirect()
            ->route('carriers.index')
            ->with('success', 'Carrier created successfully.');
    }
}
