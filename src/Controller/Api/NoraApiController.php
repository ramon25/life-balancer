<?php

namespace App\Controller\Api;

use App\Entity\NoraMilestone;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api/nora', name: 'api_nora_')]
class NoraApiController extends AbstractController
{
    public function __construct(private EntityManagerInterface $em) {}

    #[Route('/milestones', name: 'milestones', methods: ['GET'])]
    public function milestones(): JsonResponse
    {
        $milestones = $this->em->getRepository(NoraMilestone::class)->findBy([], ['date' => 'DESC']);
        return $this->json(array_map(fn($m) => [
            'id' => $m->getId(),
            'title' => $m->getTitle(),
            'description' => $m->getDescription(),
            'date' => $m->getDate()->format('Y-m-d'),
            'category' => $m->getCategory(),
        ], $milestones));
    }

    #[Route('/activities', name: 'activities', methods: ['GET'])]
    public function activities(): JsonResponse
    {
        return $this->json(['activities' => []]);
    }
}
