<?php

declare(strict_types=1);

namespace App\Enum;

enum Priority: string
{
    case LOW = 'low';
    case MEDIUM = 'medium';
    case HIGH = 'high';

    public function label(): string
    {
        return match ($this) {
            self::LOW => 'Low',
            self::MEDIUM => 'Medium',
            self::HIGH => 'High',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::LOW => '#2ecc71',
            self::MEDIUM => '#f39c12',
            self::HIGH => '#e74c3c',
        };
    }
}
