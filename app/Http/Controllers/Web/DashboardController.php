<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Shipment;
use App\Services\ExceptionService;
use App\Services\ShipmentService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(
        private readonly ShipmentService $shipmentService,
        private readonly ExceptionService $exceptionService,
    ) {}

    /**
     * Show dashboard with statistics, shipments by carrier, recent shipments, and open exceptions.
     * Role-aware: customer only sees their data.
     */
    public function index(Request $request): View
    {
        $user = $request->user();
        $customerId = $user->isCustomer() ? $user->id : null;

        $stats = $this->shipmentService->getStatistics($customerId);
        $shipmentsByCarrier = $this->shipmentService->getShipmentsByCarrier($customerId);

        $recentShipments = Shipment::with(['customer', 'carrier', 'origin', 'destination'])
            ->when($customerId, fn($query) => $query->forCustomer($customerId))
            ->latest()
            ->take(5)
            ->get();

        $openExceptions = $this->exceptionService->getOpenExceptions($customerId);

        return view('dashboard', compact(
            'stats',
            'shipmentsByCarrier',
            'recentShipments',
            'openExceptions'
        ));
    }
}
