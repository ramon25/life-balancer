<?php

namespace App\Twig\Components;

use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

#[AsTwigComponent]
class EmptyState
{
    public string $icon = '&#x1F4CB;';
    public string $title = 'Nichts gefunden';
    public string $subtitle = '';
    public ?string $actionUrl = null;
    public ?string $actionLabel = null;
}
