<?php

declare(strict_types=1);

namespace App\Enum;

enum SandraMemoryCategory: string
{
    case WISH = 'wish';
    case WORRY = 'worry';
    case INTEREST = 'interest';
    case QUOTE = 'quote';
    case GIFT_IDEA = 'gift_idea';
    case IMPORTANT_DATE = 'important_date';
    case GENERAL = 'general';

    public function label(): string
    {
        return match ($this) {
            self::WISH => 'Wish',
            self::WORRY => 'Worry',
            self::INTEREST => 'Interest',
            self::QUOTE => 'Quote',
            self::GIFT_IDEA => 'Gift Idea',
            self::IMPORTANT_DATE => 'Important Date',
            self::GENERAL => 'General',
        };
    }
}
