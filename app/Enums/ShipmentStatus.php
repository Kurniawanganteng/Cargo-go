<?php

namespace App\Enums;

enum ShipmentStatus: string
{
    case CREATED = 'CREATED';
    case BOOKED = 'BOOKED';
    case PICKED_UP = 'PICKED_UP';
    case IN_TRANSIT = 'IN_TRANSIT';
    case DELIVERED = 'DELIVERED';

    public function label(): string
    {
        return match ($this) {
            self::CREATED => 'Created',
            self::BOOKED => 'Booked',
            self::PICKED_UP => 'Picked Up',
            self::IN_TRANSIT => 'In Transit',
            self::DELIVERED => 'Delivered',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::CREATED => 'slate',
            self::BOOKED => 'indigo',
            self::PICKED_UP => 'violet',
            self::IN_TRANSIT => 'sky',
            self::DELIVERED => 'emerald',
        };
    }

    public function canTransitionTo(self $next): bool
    {
        $allowed = config('logistics.status_transitions');
        return in_array($next->value, $allowed[$this->value] ?? []);
    }

    public static function orderedValues(): array
    {
        return array_map(fn(self $s) => $s->value, self::cases());
    }
}
