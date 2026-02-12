<?php

declare(strict_types=1);

namespace App\Entity;

use App\Entity\Trait\TimestampableTrait;
use App\Enum\LifeArea;
use App\Enum\NudgeType;
use App\Enum\Priority;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Table(name: 'nudge')]
#[ORM\HasLifecycleCallbacks]
class Nudge
{
    use TimestampableTrait;

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: 'integer')]
    private ?int $id = null;

    #[ORM\Column(type: 'string', enumType: LifeArea::class)]
    private ?LifeArea $lifeArea = null;

    #[ORM\Column(type: 'string', enumType: NudgeType::class)]
    private ?NudgeType $type = null;

    #[ORM\Column(type: 'text')]
    private ?string $message = null;

    #[ORM\Column(type: 'string', enumType: Priority::class)]
    private ?Priority $priority = null;

    #[ORM\Column(type: 'string', length: 500, nullable: true)]
    private ?string $triggerReason = null;

    #[ORM\Column(type: 'datetime_immutable', nullable: true)]
    private ?\DateTimeImmutable $deliveredAt = null;

    #[ORM\Column(type: 'datetime_immutable', nullable: true)]
    private ?\DateTimeImmutable $acknowledgedAt = null;

    #[ORM\Column(type: 'datetime_immutable', nullable: true)]
    private ?\DateTimeImmutable $snoozedUntil = null;

    public function getId(): ?int
    {
        return $this->id;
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

    public function getType(): ?NudgeType
    {
        return $this->type;
    }

    public function setType(NudgeType $type): static
    {
        $this->type = $type;

        return $this;
    }

    public function getMessage(): ?string
    {
        return $this->message;
    }

    public function setMessage(string $message): static
    {
        $this->message = $message;

        return $this;
    }

    public function getPriority(): ?Priority
    {
        return $this->priority;
    }

    public function setPriority(Priority $priority): static
    {
        $this->priority = $priority;

        return $this;
    }

    public function getTriggerReason(): ?string
    {
        return $this->triggerReason;
    }

    public function setTriggerReason(?string $triggerReason): static
    {
        $this->triggerReason = $triggerReason;

        return $this;
    }

    public function getDeliveredAt(): ?\DateTimeImmutable
    {
        return $this->deliveredAt;
    }

    public function setDeliveredAt(?\DateTimeImmutable $deliveredAt): static
    {
        $this->deliveredAt = $deliveredAt;

        return $this;
    }

    public function getAcknowledgedAt(): ?\DateTimeImmutable
    {
        return $this->acknowledgedAt;
    }

    public function setAcknowledgedAt(?\DateTimeImmutable $acknowledgedAt): static
    {
        $this->acknowledgedAt = $acknowledgedAt;

        return $this;
    }

    public function getSnoozedUntil(): ?\DateTimeImmutable
    {
        return $this->snoozedUntil;
    }

    public function setSnoozedUntil(?\DateTimeImmutable $snoozedUntil): static
    {
        $this->snoozedUntil = $snoozedUntil;

        return $this;
    }
}
