<?php

declare(strict_types=1);

namespace App\Enum;

enum EntrySource: string
{
    case MANUAL = 'manual';
    case JIRA = 'jira';
    case CALENDAR = 'calendar';
    case BRING = 'bring';
    case HOME_TASKER = 'home_tasker';
    case AI_GENERATED = 'ai_generated';

    public function label(): string
    {
        return match ($this) {
            self::MANUAL => 'Manual',
            self::JIRA => 'Jira',
            self::CALENDAR => 'Calendar',
            self::BRING => 'Bring',
            self::HOME_TASKER => 'Home Tasker',
            self::AI_GENERATED => 'AI Generated',
        };
    }
}
