<?php

declare(strict_types=1);

namespace App\Enum;

enum EntryType: string
{
    case NOTE = 'note';
    case TODO = 'todo';
    case EVENT = 'event';
    case REFLECTION = 'reflection';
    case MOOD = 'mood';
    case ACHIEVEMENT = 'achievement';

    public function label(): string
    {
        return match ($this) {
            self::NOTE => 'Note',
            self::TODO => 'Todo',
            self::EVENT => 'Event',
            self::REFLECTION => 'Reflection',
            self::MOOD => 'Mood',
            self::ACHIEVEMENT => 'Achievement',
        };
    }

    public function icon(): string
    {
        return match ($this) {
            self::NOTE => "\u{1F4DD}",
            self::TODO => "\u{2705}",
            self::EVENT => "\u{1F4C5}",
            self::REFLECTION => "\u{1F4AD}",
            self::MOOD => "\u{1F60A}",
            self::ACHIEVEMENT => "\u{1F3C6}",
        };
    }
}
