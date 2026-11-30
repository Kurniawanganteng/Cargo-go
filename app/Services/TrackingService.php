<?php

namespace App\Services;

use App\Enums\ShipmentStatus;
use App\Models\Shipment;
use App\Models\TrackingEvent;
use App\Notifications\ShipmentAlertNotification;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class TrackingService
{
    public function __construct(
        private readonly EtaService $etaService,
        private readonly AuditService $auditService,
    ) {}

    /**
     * Append a new tracking event to a shipment.
     * This is an append-only log — old events are never overwritten.
     */
    public function addEvent(Shipment $shipment, array $data, ?int $userId = null): TrackingEvent
    {
        if ($shipment->isDelivered()) {
            throw new InvalidArgumentException('Cannot add tracking events to a delivered shipment.');
        }

        $newStatus = ShipmentStatus::from($data['status']);

        // Validate status transition
        if ($newStatus !== $shipment->current_status && !$shipment->current_status->canTransitionTo($newStatus)) {
            throw new InvalidArgumentException(
                "Invalid status transition: {$shipment->current_status->value} → {$newStatus->value}."
            );
        }

        return DB::transaction(function () use ($shipment, $data, $newStatus, $userId) {
            // Resolve coordinates from location if not explicitly provided
            if (empty($data['latitude']) && !empty($data['location_id'])) {
                $location = \App\Models\Location::find($data['location_id']);
                if ($location) {
                    $data['latitude'] = $location->latitude;
                    $data['longitude'] = $location->longitude;
                }
            }

            $data['created_by'] = $userId;
            $data['occurred_at'] = $data['occurred_at'] ?? now();

            $event = $shipment->trackingEvents()->create($data);

            // Update shipment status if it changed
            if ($newStatus !== $shipment->current_status) {
                $oldStatus = $shipment->current_status->value;
                $shipment->update(['current_status' => $newStatus->value]);

                // Set actual timestamps
                if ($newStatus === ShipmentStatus::PICKED_UP && !$shipment->actual_departure) {
                    $shipment->update(['actual_departure' => $data['occurred_at']]);
                }
                if ($newStatus === ShipmentStatus::DELIVERED) {
                    $shipment->update(['actual_arrival' => $data['occurred_at']]);
                }

                $this->auditService->log(
                    'status_changed',
                    $shipment,
                    ['current_status' => $oldStatus],
                    ['current_status' => $newStatus->value],
                    $userId
                );
            }

            // Recalculate delay if ETA might have changed
            if (isset($data['estimated_arrival'])) {
                $shipment->update(['estimated_arrival' => $data['estimated_arrival']]);
                $freshShipment = $this->etaService->recalculateDelay($shipment->fresh());

                if ($freshShipment->is_delayed && $freshShipment->customer) {
                    $delayHours = (int) round((float) ($freshShipment->delay_hours ?? 0));
                    $freshShipment->customer->notify(new ShipmentAlertNotification(
                        $freshShipment,
                        'Shipment ETA Delay Alert',
                        "Shipment {$freshShipment->shipment_number} estimated arrival is now delayed by ~{$delayHours} hours.",
                        $freshShipment->delay_severity?->value ?? 'MEDIUM'
                    ));
                }
            }

            // Notify customer upon delivery completion
            if ($newStatus === ShipmentStatus::DELIVERED && $shipment->customer) {
                $destName = $shipment->destination?->city ?? $shipment->destination?->name ?? 'destination terminal';
                $shipment->customer->notify(new ShipmentAlertNotification(
                    $shipment,
                    'Shipment Successfully Delivered',
                    "Shipment {$shipment->shipment_number} has been delivered to {$destName}.",
                    null
                ));
            }

            // Audit log for the event itself
            $this->auditService->log('created', $event, null, $event->toArray(), $userId);

            return $event->load('location', 'creator');
        });
    }

    /**
     * Get all tracking events for a shipment (chronological).
     */
    public function getTimeline(Shipment $shipment): \Illuminate\Database\Eloquent\Collection
    {
        return $shipment->trackingEvents()
            ->with(['location', 'creator'])
            ->orderBy('occurred_at', 'asc')
            ->get();
    }
}
