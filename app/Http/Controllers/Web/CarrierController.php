<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCarrierRequest;
use App\Http\Requests\UpdateCarrierRequest;
use App\Models\Carrier;
use App\Services\AuditService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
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

    /**
     * Show form for editing a carrier.
     */
    public function edit(Carrier $carrier): View
    {
        $this->authorize('update', $carrier);

        return view('carriers.edit', compact('carrier'));
    }

    /**
     * Update an existing carrier.
     */
    public function update(UpdateCarrierRequest $request, Carrier $carrier): RedirectResponse
    {
        $this->authorize('update', $carrier);

        $oldValues = $carrier->toArray();
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active');

        $carrier->update($data);

        $this->auditService->log('updated', $carrier, $oldValues, $carrier->fresh()->toArray(), $request->user()->id);

        return redirect()
            ->route('carriers.index')
            ->with('success', 'Carrier updated successfully.');
    }

    /**
     * Delete a carrier if it has no assigned shipments.
     */
    public function destroy(Request $request, Carrier $carrier): RedirectResponse
    {
        $this->authorize('delete', $carrier);

        if ($carrier->shipments()->exists()) {
            return redirect()
                ->route('carriers.index')
                ->with('error', 'Cannot delete carrier assigned to existing shipments. Deactivate it instead.');
        }

        $oldValues = $carrier->toArray();
        $this->auditService->log('deleted', $carrier, $oldValues, null, $request->user()->id);
        $carrier->delete();

        return redirect()
            ->route('carriers.index')
            ->with('success', 'Carrier deleted successfully.');
    }
}
