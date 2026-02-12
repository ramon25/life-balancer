<?php

declare(strict_types=1);

namespace App\Enum;

enum LifeArea: string
{
    case JOB = 'job';
    case PARTNER = 'partner';
    case CHILD = 'child';
    case HOUSEHOLD = 'household';
    case SIDE_PROJECTS = 'side_projects';

    public function label(): string
    {
        return match ($this) {
            self::JOB => 'Job',
            self::PARTNER => 'Sandra',
            self::CHILD => 'Nora',
            self::HOUSEHOLD => 'Haushalt',
            self::SIDE_PROJECTS => 'Nebenprojekte',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::JOB => '#3498db',
            self::PARTNER => '#e94560',
            self::CHILD => '#f1c40f',
            self::HOUSEHOLD => '#2ecc71',
            self::SIDE_PROJECTS => '#9b59b6',
        };
    }
}
