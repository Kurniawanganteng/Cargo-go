<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreExceptionRequest;
use App\Http\Requests\UpdateExceptionRequest;
use App\Models\Shipment;
use App\Models\ShipmentException;
use App\Services\ExceptionService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use InvalidArgumentException;

class ShipmentExceptionController extends Controller
{
    public function __construct(
        private readonly ExceptionService $exceptionService,
    ) {}

    /**
     * List all open exceptions (Admin/Operator only).
     */
    public function index(): View
    {
        $this->authorize('viewAny', ShipmentException::class);

        $exceptions = $this->exceptionService->getOpenExceptions();

        return view('exceptions.index', compact('exceptions'));
    }

    /**
     * Show form for logging a new exception for a shipment.
     */
    public function create(Shipment $shipment): View|RedirectResponse
    {
        $this->authorize('create', [ShipmentException::class, $shipment]);

        if ($shipment->isDelivered()) {
            return redirect()
                ->route('shipments.show', $shipment)
                ->with('error', 'Cannot add exceptions to a delivered shipment.');
        }

        return view('exceptions.create', compact('shipment'));
    }

    /**
     * Store a new exception.
     */
    public function store(StoreExceptionRequest $request, Shipment $shipment): RedirectResponse
    {
        $this->authorize('create', [ShipmentException::class, $shipment]);

        try {
            $this->exceptionService->create($shipment, $request->validated(), $request->user()->id);

            return redirect()
                ->route('shipments.show', $shipment)
                ->with('success', 'Shipment exception logged successfully.');
        } catch (InvalidArgumentException $e) {
            return back()->withInput()->withErrors(['error' => $e->getMessage()]);
        }
    }

    /**
     * Update an existing exception (status, resolution notes).
     */
    public function update(UpdateExceptionRequest $request, ShipmentException $exception): RedirectResponse
    {
        $this->authorize('update', $exception);

        try {
            $this->exceptionService->update($exception, $request->validated(), $request->user()->id);

            return back()->with('success', 'Shipment exception updated successfully.');
        } catch (InvalidArgumentException $e) {
            return back()->withInput()->withErrors(['error' => $e->getMessage()]);
        }
    }
}
