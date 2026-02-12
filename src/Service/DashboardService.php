<?php

namespace App\Service;

use App\Entity\Entry;
use App\Entity\Nudge;
use App\Entity\ImportantDate;
use App\Entity\DailyReflection;
use App\Enum\EntryType;
use App\Enum\LifeArea;
use Doctrine\ORM\EntityManagerInterface;

class DashboardService
{
    public function __construct(
        private EntityManagerInterface $em,
        private BalanceScoreService $balanceScoreService,
    ) {
    }

    public function getDashboardData(): array
    {
        return [
            'greeting' => $this->getGreeting(),
            'todayEntries' => $this->getTodayEntries(),
            'pendingTodos' => $this->getPendingTodos(),
            'activeNudges' => $this->getActiveNudges(),
            'upcomingDates' => $this->getUpcomingDates(),
            'balanceScores' => $this->balanceScoreService->calculateAllScores(),
            'streak' => $this->getReflectionStreak(),
        ];
    }

    public function getGreeting(): string
    {
        $hour = (int) date('H');
        return match (true) {
            $hour < 12 => 'Guten Morgen, Ramon',
            $hour < 17 => 'Hallo, Ramon',
            $hour < 21 => 'Guten Abend, Ramon',
            default => 'Gute Nacht, Ramon',
        };
    }

    public function getTodayEntries(): array
    {
        $today = new \DateTimeImmutable('today');
        $tomorrow = new \DateTimeImmutable('tomorrow');

        return $this->em->getRepository(Entry::class)
            ->createQueryBuilder('e')
            ->where('e.createdAt >= :today')
            ->andWhere('e.createdAt < :tomorrow')
            ->setParameter('today', $today)
            ->setParameter('tomorrow', $tomorrow)
            ->orderBy('e.createdAt', 'DESC')
            ->getQuery()
            ->getResult();
    }

    public function getPendingTodos(): array
    {
        return $this->em->getRepository(Entry::class)
            ->createQueryBuilder('e')
            ->where('e.type = :type')
            ->andWhere('e.completedAt IS NULL')
            ->setParameter('type', EntryType::TODO)
            ->orderBy('e.dueDate', 'ASC')
            ->setMaxResults(10)
            ->getQuery()
            ->getResult();
    }

    public function getActiveNudges(): array
    {
        return $this->em->getRepository(Nudge::class)
            ->createQueryBuilder('n')
            ->where('n.acknowledgedAt IS NULL')
            ->andWhere('n.snoozedUntil IS NULL OR n.snoozedUntil <= :now')
            ->setParameter('now', new \DateTimeImmutable())
            ->orderBy('n.createdAt', 'DESC')
            ->setMaxResults(5)
            ->getQuery()
            ->getResult();
    }

    public function getUpcomingDates(int $days = 14): array
    {
        $now = new \DateTimeImmutable('today');
        $until = $now->modify("+{$days} days");

        return $this->em->getRepository(ImportantDate::class)
            ->createQueryBuilder('d')
            ->where('d.date >= :now')
            ->andWhere('d.date <= :until')
            ->setParameter('now', $now)
            ->setParameter('until', $until)
            ->orderBy('d.date', 'ASC')
            ->getQuery()
            ->getResult();
    }

    public function getReflectionStreak(): int
    {
        $reflections = $this->em->getRepository(DailyReflection::class)
            ->createQueryBuilder('r')
            ->orderBy('r.date', 'DESC')
            ->setMaxResults(365)
            ->getQuery()
            ->getResult();

        $streak = 0;
        $expectedDate = new \DateTimeImmutable('today');

        foreach ($reflections as $reflection) {
            if ($reflection->getDate()->format('Y-m-d') === $expectedDate->format('Y-m-d')) {
                $streak++;
                $expectedDate = $expectedDate->modify('-1 day');
            } else {
                break;
            }
        }

        return $streak;
    }

    public function getFeed(int $page = 1, int $limit = 20): array
    {
        $offset = ($page - 1) * $limit;

        return $this->em->getRepository(Entry::class)
            ->createQueryBuilder('e')
            ->orderBy('e.createdAt', 'DESC')
            ->setFirstResult($offset)
            ->setMaxResults($limit)
            ->getQuery()
            ->getResult();
    }
}
