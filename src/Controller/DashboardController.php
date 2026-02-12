<?php

namespace App\Controller;

use App\Service\BalanceScoreService;
use App\Service\DashboardService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\UX\Chartjs\Builder\ChartBuilderInterface;
use Symfony\UX\Chartjs\Model\Chart;

class DashboardController extends AbstractController
{
    public function __construct(
        private DashboardService $dashboardService,
        private BalanceScoreService $balanceScoreService,
    ) {
    }

    #[Route('/', name: 'app_dashboard')]
    public function index(): Response
    {
        $data = $this->dashboardService->getDashboardData();

        return $this->render('dashboard/index.html.twig', [
            'greeting' => $data['greeting'],
            'streak' => $data['streak'],
            'pendingTodos' => $data['pendingTodos'],
            'activeNudges' => $data['activeNudges'],
            'upcomingDates' => $data['upcomingDates'],
            'balanceScores' => $data['balanceScores'],
        ]);
    }

    #[Route('/dashboard/balance', name: 'dashboard_balance_wheel')]
    public function balanceWheel(ChartBuilderInterface $chartBuilder): Response
    {
        $chartData = $this->balanceScoreService->getBalanceChartData();

        $chart = $chartBuilder->createChart(Chart::TYPE_RADAR);
        $chart->setData([
            'labels' => $chartData['labels'],
            'datasets' => $chartData['datasets'],
        ]);
        $chart->setOptions([
            'responsive' => true,
            'maintainAspectRatio' => true,
            'scales' => [
                'r' => [
                    'min' => 0,
                    'max' => 10,
                    'ticks' => [
                        'stepSize' => 2,
                        'color' => '#8a8aa0',
                        'backdropColor' => 'transparent',
                    ],
                    'grid' => [
                        'color' => 'rgba(42, 42, 74, 0.5)',
                    ],
                    'angleLines' => [
                        'color' => 'rgba(42, 42, 74, 0.5)',
                    ],
                    'pointLabels' => [
                        'color' => '#e0e0e0',
                        'font' => ['size' => 12],
                    ],
                ],
            ],
            'plugins' => [
                'legend' => ['display' => false],
            ],
        ]);

        return $this->render('dashboard/_balance_wheel.html.twig', [
            'chart' => $chart,
        ]);
    }

    #[Route('/dashboard/feed', name: 'dashboard_feed')]
    public function feed(): Response
    {
        $entries = $this->dashboardService->getFeed();

        return $this->render('dashboard/_feed.html.twig', [
            'entries' => $entries,
        ]);
    }
}
