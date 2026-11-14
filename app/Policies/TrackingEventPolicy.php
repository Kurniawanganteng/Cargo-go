<?php

namespace App\Policies;

use App\Models\Shipment;
use App\Models\TrackingEvent;
use App\Models\User;

class TrackingEventPolicy
{
    public function viewAny(User $user, Shipment $shipment): bool
    {
        if ($user->isAdmin() || $user->isOperator()) {
            return true;
        }
        return $user->id === $shipment->customer_id;
    }

    public function create(User $user, Shipment $shipment): bool
    {
        if ($shipment->isDelivered()) {
            return false;
        }
        return $user->isAdmin() || $user->isOperator();
    }
}
