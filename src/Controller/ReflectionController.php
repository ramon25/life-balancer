<?php

namespace App\Controller;

use App\Entity\DailyReflection;
use App\Enum\LifeArea;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/reflection', name: 'app_reflection_')]
class ReflectionController extends AbstractController
{
    public function __construct(
        private EntityManagerInterface $em,
    ) {
    }

    #[Route('/', name: 'index')]
    public function index(Request $request): Response
    {
        $month = $request->query->get('month');
        if ($month) {
            $currentMonth = new \DateTimeImmutable($month . '-01');
        } else {
            $currentMonth = new \DateTimeImmutable('first day of this month');
        }

        $startOfMonth = $currentMonth->modify('first day of this month')->setTime(0, 0);
        $endOfMonth = $currentMonth->modify('last day of this month')->setTime(23, 59, 59);

        $reflections = $this->em->getRepository(DailyReflection::class)
            ->createQueryBuilder('r')
            ->where('r.date >= :start')
            ->andWhere('r.date <= :end')
            ->setParameter('start', $startOfMonth)
            ->setParameter('end', $endOfMonth)
            ->orderBy('r.date', 'DESC')
            ->getQuery()
            ->getResult();

        $prevMonth = $currentMonth->modify('-1 month');
        $nextMonth = $currentMonth->modify('+1 month');
        $today = new \DateTimeImmutable('today');

        return $this->render('reflection/index.html.twig', [
            'reflections' => $reflections,
            'currentMonth' => $currentMonth,
            'prevMonth' => $prevMonth->format('Y-m'),
            'nextMonth' => $nextMonth <= $today ? $nextMonth->format('Y-m') : null,
        ]);
    }

    #[Route('/new', name: 'new')]
    public function new(Request $request): Response
    {
        $today = new \DateTimeImmutable('today');
        $existing = $this->em->getRepository(DailyReflection::class)
            ->findOneBy(['date' => $today]);

        if ($request->isMethod('POST')) {
            $reflection = $existing ?? new DailyReflection();
            $reflection->setDate($today);
            $reflection->setEnergyLevel((int) $request->request->get('energyLevel', 3));

            $ratings = [];
            foreach (LifeArea::cases() as $area) {
                $ratings[$area->value] = (int) $request->request->get('rating_' . $area->value, 3);
            }
            $reflection->setBalanceRatings($ratings);
            $reflection->setHighlight($request->request->get('highlight'));
            $reflection->setGratitude($request->request->get('gratitude'));
            $reflection->setSandraNote($request->request->get('sandraNote'));

            if (!$existing) {
                $this->em->persist($reflection);
            }
            $this->em->flush();

            $this->addFlash('success', 'Reflexion gespeichert!');
            return $this->redirectToRoute('app_reflection_index');
        }

        return $this->render('reflection/new.html.twig', [
            'reflection' => $existing,
            'areas' => LifeArea::cases(),
        ]);
    }

    #[Route('/{id}', name: 'show', requirements: ['id' => '\d+'])]
    public function show(int $id): Response
    {
        $reflection = $this->em->getRepository(DailyReflection::class)->find($id);
        if (!$reflection) {
            throw $this->createNotFoundException();
        }

        return $this->render('reflection/show.html.twig', [
            'reflection' => $reflection,
            'areas' => LifeArea::cases(),
        ]);
    }
}
