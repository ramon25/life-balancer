<?php

declare(strict_types=1);

namespace App\Enum;

enum NudgeType: string
{
    case REMINDER = 'reminder';
    case CHALLENGE = 'challenge';
    case SUGGESTION = 'suggestion';
    case ALERT = 'alert';
    case APPRECIATION = 'appreciation';

    public function label(): string
    {
        return match ($this) {
            self::REMINDER => 'Reminder',
            self::CHALLENGE => 'Challenge',
            self::SUGGESTION => 'Suggestion',
            self::ALERT => 'Alert',
            self::APPRECIATION => 'Appreciation',
        };
    }
}
