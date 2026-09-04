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
            self::WISH => 'Wunsch',
            self::WORRY => 'Sorge',
            self::INTEREST => 'Interesse',
            self::QUOTE => 'Zitat',
            self::GIFT_IDEA => 'Geschenkidee',
            self::IMPORTANT_DATE => 'Wichtiges Datum',
            self::GENERAL => 'Allgemein',
        };
    }

    public function icon(): string
    {
        return match ($this) {
            self::WISH => '&#x2B50;',
            self::WORRY => '&#x1F614;',
            self::INTEREST => '&#x1F4A1;',
            self::QUOTE => '&#x1F4AC;',
            self::GIFT_IDEA => '&#x1F381;',
            self::IMPORTANT_DATE => '&#x1F4C5;',
            self::GENERAL => '&#x1F4DD;',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::WISH => '#f1c40f',
            self::WORRY => '#e74c3c',
            self::INTEREST => '#3498db',
            self::QUOTE => '#9b59b6',
            self::GIFT_IDEA => '#2ecc71',
            self::IMPORTANT_DATE => '#e94560',
            self::GENERAL => '#8a8aa0',
        };
    }
}
