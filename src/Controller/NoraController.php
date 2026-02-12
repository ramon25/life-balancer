<?php

namespace App\Controller;

use App\Entity\NoraMilestone;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/nora', name: 'app_nora_')]
class NoraController extends AbstractController
{
    public function __construct(
        private EntityManagerInterface $em,
    ) {
    }

    #[Route('/', name: 'index')]
    public function index(): Response
    {
        $milestones = $this->em->getRepository(NoraMilestone::class)
            ->findBy([], ['date' => 'DESC'], 20);

        return $this->render('nora/index.html.twig', [
            'milestones' => $milestones,
        ]);
    }
}
