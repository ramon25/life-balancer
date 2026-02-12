<?php

namespace App\Twig\Components;

use App\Enum\LifeArea;
use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

#[AsTwigComponent]
class AreaBadge
{
    public LifeArea $area;
    public string $size = 'sm';
}
