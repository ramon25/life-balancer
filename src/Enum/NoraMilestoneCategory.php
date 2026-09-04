<?php

declare(strict_types=1);

namespace App\Enum;

enum NoraMilestoneCategory: string
{
    case FIRST_TIME = 'first_time';
    case LANGUAGE = 'language';
    case MOTOR_SKILLS = 'motor_skills';
    case SOCIAL = 'social';
    case HEALTH = 'health';
    case FUNNY = 'funny';
    case GENERAL = 'general';

    public function label(): string
    {
        return match ($this) {
            self::FIRST_TIME => 'Erstes Mal',
            self::LANGUAGE => 'Sprache',
            self::MOTOR_SKILLS => 'Motorik',
            self::SOCIAL => 'Soziales',
            self::HEALTH => 'Gesundheit',
            self::FUNNY => 'Lustig',
            self::GENERAL => 'Allgemein',
        };
    }

    public function icon(): string
    {
        return match ($this) {
            self::FIRST_TIME => '&#x2B50;',
            self::LANGUAGE => '&#x1F4AC;',
            self::MOTOR_SKILLS => '&#x1F3C3;',
            self::SOCIAL => '&#x1F465;',
            self::HEALTH => '&#x2764;&#xFE0F;',
            self::FUNNY => '&#x1F602;',
            self::GENERAL => '&#x1F4DD;',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::FIRST_TIME => '#f1c40f',
            self::LANGUAGE => '#3498db',
            self::MOTOR_SKILLS => '#2ecc71',
            self::SOCIAL => '#9b59b6',
            self::HEALTH => '#e74c3c',
            self::FUNNY => '#e67e22',
            self::GENERAL => '#8a8aa0',
        };
    }
}
