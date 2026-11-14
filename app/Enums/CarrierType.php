<?php

namespace App\Enums;

enum CarrierType: string
{
    case SEA = 'SEA';
    case AIR = 'AIR';
    case LAND = 'LAND';

    public function label(): string
    {
        return match ($this) {
            self::SEA => 'Sea Freight',
            self::AIR => 'Air Freight',
            self::LAND => 'Land Transport',
        };
    }

    public function icon(): string
    {
        return match ($this) {
            self::SEA => '🚢',
            self::AIR => '✈️',
            self::LAND => '🚛',
        };
    }
}
