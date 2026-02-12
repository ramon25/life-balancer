<?php

declare(strict_types=1);

namespace App\Entity;

use App\Entity\Trait\TimestampableTrait;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Table(name: 'weekly_report')]
#[ORM\UniqueConstraint(name: 'unique_week_year', columns: ['week_number', 'year'])]
#[ORM\HasLifecycleCallbacks]
class WeeklyReport
{
    use TimestampableTrait;

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: 'integer')]
    private ?int $id = null;

    #[ORM\Column(type: 'integer')]
    private ?int $weekNumber = null;

    #[ORM\Column(type: 'integer')]
    private ?int $year = null;

    #[ORM\Column(type: 'json')]
    private array $areaScores = [];

    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $aiAnalysis = null;

    #[ORM\Column(type: 'json', nullable: true)]
    private ?array $highlights = null;

    #[ORM\Column(type: 'json', nullable: true)]
    private ?array $improvementAreas = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getWeekNumber(): ?int
    {
        return $this->weekNumber;
    }

    public function setWeekNumber(int $weekNumber): static
    {
        $this->weekNumber = $weekNumber;

        return $this;
    }

    public function getYear(): ?int
    {
        return $this->year;
    }

    public function setYear(int $year): static
    {
        $this->year = $year;

        return $this;
    }

    public function getAreaScores(): array
    {
        return $this->areaScores;
    }

    public function setAreaScores(array $areaScores): static
    {
        $this->areaScores = $areaScores;

        return $this;
    }

    public function getAiAnalysis(): ?string
    {
        return $this->aiAnalysis;
    }

    public function setAiAnalysis(?string $aiAnalysis): static
    {
        $this->aiAnalysis = $aiAnalysis;

        return $this;
    }

    public function getHighlights(): ?array
    {
        return $this->highlights;
    }

    public function setHighlights(?array $highlights): static
    {
        $this->highlights = $highlights;

        return $this;
    }

    public function getImprovementAreas(): ?array
    {
        return $this->improvementAreas;
    }

    public function setImprovementAreas(?array $improvementAreas): static
    {
        $this->improvementAreas = $improvementAreas;

        return $this;
    }
}
