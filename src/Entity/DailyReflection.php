<?php

declare(strict_types=1);

namespace App\Entity;

use App\Entity\Trait\TimestampableTrait;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Table(name: 'daily_reflection')]
#[ORM\HasLifecycleCallbacks]
class DailyReflection
{
    use TimestampableTrait;

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: 'integer')]
    private ?int $id = null;

    #[ORM\Column(type: 'date_immutable', unique: true)]
    private ?\DateTimeImmutable $date = null;

    #[ORM\Column(type: 'integer')]
    private ?int $energyLevel = null;

    #[ORM\Column(type: 'json')]
    private array $balanceRatings = [];

    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $highlight = null;

    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $gratitude = null;

    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $sandraNote = null;

    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $aiSummary = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getDate(): ?\DateTimeImmutable
    {
        return $this->date;
    }

    public function setDate(\DateTimeImmutable $date): static
    {
        $this->date = $date;

        return $this;
    }

    public function getEnergyLevel(): ?int
    {
        return $this->energyLevel;
    }

    public function setEnergyLevel(int $energyLevel): static
    {
        $this->energyLevel = $energyLevel;

        return $this;
    }

    public function getBalanceRatings(): array
    {
        return $this->balanceRatings;
    }

    public function setBalanceRatings(array $balanceRatings): static
    {
        $this->balanceRatings = $balanceRatings;

        return $this;
    }

    public function getHighlight(): ?string
    {
        return $this->highlight;
    }

    public function setHighlight(?string $highlight): static
    {
        $this->highlight = $highlight;

        return $this;
    }

    public function getGratitude(): ?string
    {
        return $this->gratitude;
    }

    public function setGratitude(?string $gratitude): static
    {
        $this->gratitude = $gratitude;

        return $this;
    }

    public function getSandraNote(): ?string
    {
        return $this->sandraNote;
    }

    public function setSandraNote(?string $sandraNote): static
    {
        $this->sandraNote = $sandraNote;

        return $this;
    }

    public function getAiSummary(): ?string
    {
        return $this->aiSummary;
    }

    public function setAiSummary(?string $aiSummary): static
    {
        $this->aiSummary = $aiSummary;

        return $this;
    }
}
