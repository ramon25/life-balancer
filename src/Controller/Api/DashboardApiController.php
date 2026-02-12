<?php

namespace App\Controller\Api;

use App\Service\BalanceScoreService;
use App\Service\DashboardService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api', name: 'api_')]
class DashboardApiController extends AbstractController
{
    public function __construct(
        private DashboardService $dashboardService,
        private BalanceScoreService $balanceScoreService,
    ) {
    }

    #[Route('/dashboard', name: 'dashboard', methods: ['GET'])]
    public function dashboard(): JsonResponse
    {
        $data = $this->dashboardService->getDashboardData();

        return $this->json([
            'greeting' => $data['greeting'],
            'streak' => $data['streak'],
            'pendingTodosCount' => count($data['pendingTodos']),
            'activeNudgesCount' => count($data['activeNudges']),
            'upcomingDatesCount' => count($data['upcomingDates']),
        ]);
    }

    #[Route('/feed', name: 'feed', methods: ['GET'])]
    public function feed(Request $request): JsonResponse
    {
        $page = $request->query->getInt('page', 1);
        $entries = $this->dashboardService->getFeed($page);

        return $this->json(array_map(fn($e) => [
            'id' => $e->getId(),
            'lifeArea' => $e->getLifeArea()->value,
            'type' => $e->getType()->value,
            'content' => $e->getContent(),
            'createdAt' => $e->getCreatedAt()?->format('c'),
        ], $entries));
    }

    #[Route('/balance', name: 'balance', methods: ['GET'])]
    public function balance(): JsonResponse
    {
        return $this->json($this->balanceScoreService->getBalanceChartData());
    }
}
