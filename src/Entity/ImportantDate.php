<?php

declare(strict_types=1);

namespace App\Entity;

use App\Entity\Trait\TimestampableTrait;
use App\Enum\LifeArea;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Table(name: 'important_date')]
#[ORM\HasLifecycleCallbacks]
class ImportantDate
{
    use TimestampableTrait;

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: 'integer')]
    private ?int $id = null;

    #[ORM\Column(type: 'string', length: 255)]
    private ?string $title = null;

    #[ORM\Column(type: 'date_immutable')]
    private ?\DateTimeImmutable $date = null;

    #[ORM\Column(type: 'string', enumType: LifeArea::class)]
    private ?LifeArea $lifeArea = null;

    #[ORM\Column(type: 'boolean')]
    private bool $isRecurringYearly = false;

    #[ORM\Column(type: 'integer')]
    private int $reminderDaysBefore = 7;

    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $notes = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getTitle(): ?string
    {
        return $this->title;
    }

    public function setTitle(string $title): static
    {
        $this->title = $title;

        return $this;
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

    public function getLifeArea(): ?LifeArea
    {
        return $this->lifeArea;
    }

    public function setLifeArea(LifeArea $lifeArea): static
    {
        $this->lifeArea = $lifeArea;

        return $this;
    }

    public function isRecurringYearly(): bool
    {
        return $this->isRecurringYearly;
    }

    public function setIsRecurringYearly(bool $isRecurringYearly): static
    {
        $this->isRecurringYearly = $isRecurringYearly;

        return $this;
    }

    public function getReminderDaysBefore(): int
    {
        return $this->reminderDaysBefore;
    }

    public function setReminderDaysBefore(int $reminderDaysBefore): static
    {
        $this->reminderDaysBefore = $reminderDaysBefore;

        return $this;
    }

    public function getNotes(): ?string
    {
        return $this->notes;
    }

    public function setNotes(?string $notes): static
    {
        $this->notes = $notes;

        return $this;
    }
}
