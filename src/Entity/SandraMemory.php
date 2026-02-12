<?php

declare(strict_types=1);

namespace App\Entity;

use App\Entity\Trait\TimestampableTrait;
use App\Enum\SandraMemoryCategory;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Table(name: 'sandra_memory')]
#[ORM\HasLifecycleCallbacks]
class SandraMemory
{
    use TimestampableTrait;

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: 'integer')]
    private ?int $id = null;

    #[ORM\Column(type: 'string', enumType: SandraMemoryCategory::class)]
    private ?SandraMemoryCategory $category = null;

    #[ORM\Column(type: 'text')]
    private ?string $content = null;

    #[ORM\Column(type: 'datetime_immutable', nullable: true)]
    private ?\DateTimeImmutable $mentionedAt = null;

    #[ORM\Column(type: 'date_immutable', nullable: true)]
    private ?\DateTimeImmutable $reminderDate = null;

    #[ORM\Column(type: 'boolean')]
    private bool $isRecurring = false;

    #[ORM\Column(type: 'string', length: 255, nullable: true)]
    private ?string $recurrenceRule = null;

    #[ORM\Column(type: 'datetime_immutable', nullable: true)]
    private ?\DateTimeImmutable $lastActedOn = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getCategory(): ?SandraMemoryCategory
    {
        return $this->category;
    }

    public function setCategory(SandraMemoryCategory $category): static
    {
        $this->category = $category;

        return $this;
    }

    public function getContent(): ?string
    {
        return $this->content;
    }

    public function setContent(string $content): static
    {
        $this->content = $content;

        return $this;
    }

    public function getMentionedAt(): ?\DateTimeImmutable
    {
        return $this->mentionedAt;
    }

    public function setMentionedAt(?\DateTimeImmutable $mentionedAt): static
    {
        $this->mentionedAt = $mentionedAt;

        return $this;
    }

    public function getReminderDate(): ?\DateTimeImmutable
    {
        return $this->reminderDate;
    }

    public function setReminderDate(?\DateTimeImmutable $reminderDate): static
    {
        $this->reminderDate = $reminderDate;

        return $this;
    }

    public function isRecurring(): bool
    {
        return $this->isRecurring;
    }

    public function setIsRecurring(bool $isRecurring): static
    {
        $this->isRecurring = $isRecurring;

        return $this;
    }

    public function getRecurrenceRule(): ?string
    {
        return $this->recurrenceRule;
    }

    public function setRecurrenceRule(?string $recurrenceRule): static
    {
        $this->recurrenceRule = $recurrenceRule;

        return $this;
    }

    public function getLastActedOn(): ?\DateTimeImmutable
    {
        return $this->lastActedOn;
    }

    public function setLastActedOn(?\DateTimeImmutable $lastActedOn): static
    {
        $this->lastActedOn = $lastActedOn;

        return $this;
    }
}
