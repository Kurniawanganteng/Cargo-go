<?php

namespace App\Services;

use App\Enums\ExceptionStatus;
use App\Enums\UserRole;
use App\Models\ShipmentException;
use App\Models\Shipment;
use App\Models\User;
use App\Notifications\ShipmentAlertNotification;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class ExceptionService
{
    public function __construct(
        private readonly AuditService $auditService,
    ) {}

    /**
     * Create a new exception for a shipment.
     */
    public function create(Shipment $shipment, array $data, ?int $userId = null): ShipmentException
    {
        if ($shipment->isDelivered()) {
            throw new InvalidArgumentException('Cannot add exceptions to a delivered shipment.');
        }

        return DB::transaction(function () use ($shipment, $data, $userId) {
            $data['detected_at'] = $data['detected_at'] ?? now();
            $data['created_by'] = $userId;

            $exception = $shipment->exceptions()->create($data);

            $this->auditService->log('created', $exception, null, $exception->toArray(), $userId);

            $typeLabel = $exception->type->label();
            $severity = $exception->severity->value;
            $title = "Exception Logged: {$typeLabel}";
            $message = "Shipment {$shipment->shipment_number} has a {$severity} severity incident ({$typeLabel}).";

            if ($shipment->customer) {
                $shipment->customer->notify(new ShipmentAlertNotification($shipment, $title, $message, $severity));
            }

            User::whereIn('role', [UserRole::ADMIN, UserRole::OPERATOR])
                ->when($userId, fn ($q) => $q->where('id', '!=', $userId))
                ->get()
                ->each(fn ($staff) => $staff->notify(new ShipmentAlertNotification($shipment, $title, $message, $severity)));

            return $exception;
        });
    }

    /**
     * Update an exception (change status, add notes).
     */
    public function update(ShipmentException $exception, array $data, ?int $userId = null): ShipmentException
    {
        return DB::transaction(function () use ($exception, $data, $userId) {
            $oldValues = $exception->toArray();

            // If resolving, set resolved_at
            if (isset($data['status']) && $data['status'] === ExceptionStatus::RESOLVED->value) {
                $data['resolved_at'] = $data['resolved_at'] ?? now();
            }

            $exception->update($data);

            $this->auditService->log('updated', $exception, $oldValues, $exception->fresh()->toArray(), $userId);

            return $exception->fresh();
        });
    }

    /**
     * Get open exceptions for dashboard.
     */
    public function getOpenExceptions(?int $customerId = null): \Illuminate\Database\Eloquent\Collection
    {
        $query = ShipmentException::with(['shipment', 'creator'])
            ->open()
            ->orderBy('detected_at', 'desc');

        if ($customerId) {
            $query->whereHas('shipment', fn($q) => $q->where('customer_id', $customerId));
        }

        return $query->get();
    }
}
