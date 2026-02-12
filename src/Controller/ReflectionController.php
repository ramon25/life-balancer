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
            return $this->redirectToRoute('app_dashboard');
        }

        return $this->render('reflection/new.html.twig', [
            'reflection' => $existing,
            'areas' => LifeArea::cases(),
        ]);
    }
}
