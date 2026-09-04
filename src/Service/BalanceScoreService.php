<?php

namespace App\Service;

use App\Entity\Entry;
use App\Entity\DailyReflection;
use App\Enum\LifeArea;
use Doctrine\ORM\EntityManagerInterface;

class BalanceScoreService
{
    public function __construct(
        private EntityManagerInterface $em,
    ) {
    }

    public function calculateAllScores(): array
    {
        $scores = [];
        foreach (LifeArea::cases() as $area) {
            $scores[$area->value] = [
                'area' => $area,
                'score' => $this->calculateScore($area),
                'label' => $area->label(),
                'color' => $area->color(),
            ];
        }
        return $scores;
    }

    public function calculateScore(LifeArea $area): float
    {
        $activityScore = $this->getActivityScore($area);
        $reflectionScore = $this->getReflectionScore($area);
        $recencyScore = $this->getRecencyScore($area);

        // Weighted average: activity 40%, reflection 40%, recency 20%
        $score = ($activityScore * 0.4) + ($reflectionScore * 0.4) + ($recencyScore * 0.2);

        return round(min(10, max(0, $score)), 1);
    }

    private function getActivityScore(LifeArea $area): float
    {
        $sevenDaysAgo = new \DateTimeImmutable('-7 days');

        $count = $this->em->getRepository(Entry::class)
            ->createQueryBuilder('e')
            ->select('COUNT(e.id)')
            ->where('e.lifeArea = :area')
            ->andWhere('e.createdAt >= :since')
            ->setParameter('area', $area)
            ->setParameter('since', $sevenDaysAgo)
            ->getQuery()
            ->getSingleScalarResult();

        // 0 entries = 0, 1-2 = 4, 3-5 = 7, 6+ = 10
        return match (true) {
            $count >= 6 => 10.0,
            $count >= 3 => 7.0,
            $count >= 1 => 4.0,
            default => 0.0,
        };
    }

    private function getReflectionScore(LifeArea $area): float
    {
        $sevenDaysAgo = new \DateTimeImmutable('-7 days');

        $reflections = $this->em->getRepository(DailyReflection::class)
            ->createQueryBuilder('r')
            ->where('r.date >= :since')
            ->setParameter('since', $sevenDaysAgo)
            ->orderBy('r.date', 'DESC')
            ->getQuery()
            ->getResult();

        if (empty($reflections)) {
            return 0.0;
        }

        $totalRating = 0;
        $count = 0;

        foreach ($reflections as $reflection) {
            $ratings = $reflection->getBalanceRatings();
            if (isset($ratings[$area->value])) {
                $totalRating += $ratings[$area->value];
                $count++;
            }
        }

        if ($count === 0) {
            return 5.0; // neutral default
        }

        // Ratings are 1-5, scale to 0-10
        return ($totalRating / $count) * 2;
    }

    private function getRecencyScore(LifeArea $area): float
    {
        $lastEntry = $this->em->getRepository(Entry::class)
            ->createQueryBuilder('e')
            ->where('e.lifeArea = :area')
            ->setParameter('area', $area)
            ->orderBy('e.createdAt', 'DESC')
            ->setMaxResults(1)
            ->getQuery()
            ->getOneOrNullResult();

        if (!$lastEntry) {
            return 0.0;
        }

        $daysSince = (new \DateTimeImmutable())->diff($lastEntry->getCreatedAt())->days;

        return match (true) {
            $daysSince === 0 => 10.0,
            $daysSince === 1 => 8.0,
            $daysSince <= 3 => 6.0,
            $daysSince <= 7 => 3.0,
            default => 0.0,
        };
    }

    public function getBalanceChartData(): array
    {
        $scores = $this->calculateAllScores();

        return [
            'labels' => array_values(array_map(fn($s) => $s['label'], $scores)),
            'datasets' => [
                [
                    'label' => 'Balance Score',
                    'data' => array_values(array_map(fn($s) => $s['score'], $scores)),
                    'backgroundColor' => 'rgba(233, 69, 96, 0.2)',
                    'borderColor' => '#e94560',
                    'borderWidth' => 2,
                    'pointBackgroundColor' => array_values(array_map(fn($s) => $s['color'], $scores)),
                    'pointBorderColor' => '#fff',
                    'pointRadius' => 6,
                    'fill' => true,
                ],
            ],
        ];
    }
}
