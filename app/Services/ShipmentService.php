<?php

namespace App\Services;

use App\Enums\ShipmentStatus;
use App\Models\Shipment;
use App\Models\ShipmentItem;
use Illuminate\Support\Facades\DB;
use Illuminate\Pagination\LengthAwarePaginator;
use InvalidArgumentException;

class ShipmentService
{
    public function __construct(
        private readonly EtaService $etaService,
        private readonly AuditService $auditService,
    ) {}

    /**
     * List shipments with optional filters, search, sorting, and pagination.
     */
    public function list(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        $query = Shipment::with(['customer', 'carrier', 'origin', 'destination']);

        // Customer isolation: if customer_id is set, only show their shipments
        if (!empty($filters['customer_id'])) {
            $query->forCustomer($filters['customer_id']);
        }

        // Search
        if (!empty($filters['search'])) {
            $query->search($filters['search']);
        }

        // Status filter
        if (!empty($filters['status'])) {
            $query->where('current_status', $filters['status']);
        }

        // Carrier filter
        if (!empty($filters['carrier_id'])) {
            $query->where('carrier_id', $filters['carrier_id']);
        }

        // Origin filter
        if (!empty($filters['origin_id'])) {
            $query->where('origin_id', $filters['origin_id']);
        }

        // Destination filter
        if (!empty($filters['destination_id'])) {
            $query->where('destination_id', $filters['destination_id']);
        }

        // Delayed filter
        if (isset($filters['is_delayed']) && $filters['is_delayed'] !== '') {
            $query->where('is_delayed', (bool) $filters['is_delayed']);
        }

        // Date range filter (expected_arrival)
        if (!empty($filters['date_from'])) {
            $query->where('expected_arrival', '>=', $filters['date_from']);
        }
        if (!empty($filters['date_to'])) {
            $query->where('expected_arrival', '<=', $filters['date_to']);
        }

        // Sorting
        $sortBy = $filters['sort_by'] ?? 'created_at';
        $sortDir = $filters['sort_dir'] ?? 'desc';
        $allowedSorts = ['shipment_number', 'current_status', 'expected_arrival', 'estimated_arrival', 'created_at', 'weight_kg'];
        if (in_array($sortBy, $allowedSorts)) {
            $query->orderBy($sortBy, $sortDir === 'asc' ? 'asc' : 'desc');
        }

        return $query->paginate($perPage)->withQueryString();
    }

    /**
     * Create a new shipment inside a database transaction.
     */
    public function create(array $data, ?int $userId = null): Shipment
    {
        return DB::transaction(function () use ($data, $userId) {
            $data['shipment_number'] = Shipment::generateShipmentNumber();
            $data['current_status'] = ShipmentStatus::CREATED->value;

            $items = $data['items'] ?? [];
            unset($data['items']);

            $shipment = Shipment::create($data);

            // Create shipment items
            foreach ($items as $item) {
                $shipment->items()->create($item);
            }

            // Audit log
            $this->auditService->log('created', $shipment, null, $shipment->toArray(), $userId);

            return $shipment->load(['customer', 'carrier', 'origin', 'destination', 'items']);
        });
    }

    /**
     * Update a shipment. Blocks edits after DELIVERED.
     */
    public function update(Shipment $shipment, array $data, ?int $userId = null): Shipment
    {
        if ($shipment->isDelivered()) {
            throw new InvalidArgumentException('Cannot edit a delivered shipment.');
        }

        return DB::transaction(function () use ($shipment, $data, $userId) {
            $oldValues = $shipment->toArray();

            // Handle items separately
            $items = $data['items'] ?? null;
            unset($data['items']);

            $shipment->update($data);

            // Recalculate delay if ETA changed
            if (isset($data['estimated_arrival'])) {
                $this->etaService->recalculateDelay($shipment);
            }

            // Update items if provided
            if ($items !== null) {
                $shipment->items()->delete();
                foreach ($items as $item) {
                    $shipment->items()->create($item);
                }
            }

            // Audit log
            $this->auditService->log('updated', $shipment, $oldValues, $shipment->fresh()->toArray(), $userId);

            return $shipment->fresh(['customer', 'carrier', 'origin', 'destination', 'items']);
        });
    }

    /**
     * Transition shipment status with strict lifecycle validation.
     */
    public function transitionStatus(Shipment $shipment, ShipmentStatus $newStatus, ?int $userId = null): Shipment
    {
        $currentStatus = $shipment->current_status;

        if (!$currentStatus->canTransitionTo($newStatus)) {
            throw new InvalidArgumentException(
                "Invalid status transition: {$currentStatus->value} → {$newStatus->value}. " .
                "Allowed transitions from {$currentStatus->value}: " .
                implode(', ', config('logistics.status_transitions')[$currentStatus->value] ?? [])
            );
        }

        return DB::transaction(function () use ($shipment, $newStatus, $currentStatus, $userId) {
            $oldValues = ['current_status' => $currentStatus->value];

            $shipment->update(['current_status' => $newStatus->value]);

            // Set actual timestamps
            if ($newStatus === ShipmentStatus::PICKED_UP && !$shipment->actual_departure) {
                $shipment->update(['actual_departure' => now()]);
            }
            if ($newStatus === ShipmentStatus::DELIVERED) {
                $shipment->update(['actual_arrival' => now()]);
            }

            // Audit log
            $this->auditService->log(
                'status_changed',
                $shipment,
                $oldValues,
                ['current_status' => $newStatus->value],
                $userId
            );

            return $shipment->fresh();
        });
    }

    /**
     * Delete a shipment (admin only, soft restriction at policy level).
     */
    public function delete(Shipment $shipment, ?int $userId = null): bool
    {
        if ($shipment->isDelivered()) {
            throw new InvalidArgumentException('Cannot delete a delivered shipment.');
        }

        $this->auditService->log('deleted', $shipment, $shipment->toArray(), null, $userId);

        return $shipment->delete();
    }

    /**
     * Get dashboard statistics.
     */
    public function getStatistics(?int $customerId = null): array
    {
        $query = Shipment::query();
        if ($customerId) {
            $query->forCustomer($customerId);
        }

        $total = (clone $query)->count();
        $delayedCount = (clone $query)->where('is_delayed', true)->count();
        $byStatus = [];
        foreach (ShipmentStatus::cases() as $status) {
            $byStatus[$status->value] = (clone $query)->where('current_status', $status->value)->count();
        }

        $openExceptions = \App\Models\ShipmentException::query()
            ->when($customerId, fn($q) => $q->whereHas('shipment', fn($q) => $q->where('customer_id', $customerId)))
            ->open()
            ->count();

        $onTimeRate = $total > 0 ? round((($total - $delayedCount) / $total) * 100, 1) : 100.0;
        $delayRate = $total > 0 ? round(($delayedCount / $total) * 100, 1) : 0.0;
        $exceptionRate = $total > 0 ? round(($openExceptions / $total) * 100, 1) : 0.0;
        $avgDelayHours = round((clone $query)->where('is_delayed', true)->avg('delay_hours') ?? 0, 1);

        return [
            'total' => $total,
            'by_status' => $byStatus,
            'in_transit' => $byStatus[ShipmentStatus::IN_TRANSIT->value] ?? 0,
            'delivered' => $byStatus[ShipmentStatus::DELIVERED->value] ?? 0,
            'delayed' => $delayedCount,
            'open_exceptions' => $openExceptions,
            'on_time_rate' => $onTimeRate,
            'delay_rate' => $delayRate,
            'exception_rate' => $exceptionRate,
            'avg_delay_hours' => $avgDelayHours,
        ];
    }

    /**
     * Get shipments by status for charts.
     */
    public function getShipmentsByCarrier(?int $customerId = null): array
    {
        $query = Shipment::with('carrier')
            ->selectRaw('carrier_id, count(*) as count')
            ->groupBy('carrier_id');

        if ($customerId) {
            $query->where('customer_id', $customerId);
        }

        return $query->get()->map(fn($row) => [
            'carrier' => $row->carrier->name ?? 'Unknown',
            'count' => $row->count,
        ])->toArray();
    }
}
