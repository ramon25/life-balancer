<?php

namespace App\Twig\Components;

use App\Enum\LifeArea;
use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

#[AsTwigComponent]
class QuickEntrySheet
{
    public function getAreas(): array
    {
        return LifeArea::cases();
    }
}
