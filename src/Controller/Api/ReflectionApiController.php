<?php

namespace App\Controller\Api;

use App\Entity\DailyReflection;
use App\Entity\WeeklyReport;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api/reflections', name: 'api_reflections_')]
class ReflectionApiController extends AbstractController
{
    public function __construct(private EntityManagerInterface $em) {}

    #[Route('', name: 'list', methods: ['GET'])]
    public function list(): JsonResponse
    {
        $reflections = $this->em->getRepository(DailyReflection::class)->findBy([], ['date' => 'DESC'], 30);
        return $this->json(array_map(fn($r) => [
            'id' => $r->getId(),
            'date' => $r->getDate()->format('Y-m-d'),
            'energyLevel' => $r->getEnergyLevel(),
            'balanceRatings' => $r->getBalanceRatings(),
            'highlight' => $r->getHighlight(),
            'gratitude' => $r->getGratitude(),
        ], $reflections));
    }

    #[Route('/weekly', name: 'weekly', methods: ['GET'])]
    public function weekly(): JsonResponse
    {
        $reports = $this->em->getRepository(WeeklyReport::class)->findBy([], ['year' => 'DESC', 'weekNumber' => 'DESC'], 12);
        return $this->json(array_map(fn($r) => [
            'id' => $r->getId(),
            'weekNumber' => $r->getWeekNumber(),
            'year' => $r->getYear(),
            'areaScores' => $r->getAreaScores(),
            'aiAnalysis' => $r->getAiAnalysis(),
        ], $reports));
    }

    #[Route('/trends', name: 'trends', methods: ['GET'])]
    public function trends(): JsonResponse
    {
        return $this->json(['trends' => []]);
    }
}
