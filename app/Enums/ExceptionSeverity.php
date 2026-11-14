<?php

namespace App\Enums;

enum ExceptionSeverity: string
{
    case LOW = 'LOW';
    case MEDIUM = 'MEDIUM';
    case HIGH = 'HIGH';

    public function color(): string
    {
        return match ($this) {
            self::LOW => 'amber',
            self::MEDIUM => 'orange',
            self::HIGH => 'rose',
        };
    }
}
