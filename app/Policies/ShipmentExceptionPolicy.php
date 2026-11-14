<?php

namespace App\Policies;

use App\Models\Shipment;
use App\Models\ShipmentException;
use App\Models\User;

class ShipmentExceptionPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isAdmin() || $user->isOperator();
    }

    public function view(User $user, ShipmentException $exception): bool
    {
        if ($user->isAdmin() || $user->isOperator()) {
            return true;
        }

        return $exception->shipment && $exception->shipment->customer_id === $user->id;
    }

    public function create(User $user, ?Shipment $shipment = null): bool
    {
        if ($shipment && $shipment->isDelivered()) {
            return false;
        }

        return $user->isAdmin() || $user->isOperator();
    }

    public function update(User $user, ShipmentException $exception): bool
    {
        return $user->isAdmin() || $user->isOperator();
    }

    public function delete(User $user, ShipmentException $exception): bool
    {
        return $user->isAdmin();
    }
}
