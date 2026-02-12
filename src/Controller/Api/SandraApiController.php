<?php

namespace App\Controller\Api;

use App\Entity\SandraMemory;
use App\Entity\ImportantDate;
use App\Enum\LifeArea;
use App\Enum\SandraMemoryCategory;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api/sandra', name: 'api_sandra_')]
class SandraApiController extends AbstractController
{
    public function __construct(private EntityManagerInterface $em) {}

    #[Route('/memories', name: 'memories', methods: ['GET'])]
    public function memories(): JsonResponse
    {
        $memories = $this->em->getRepository(SandraMemory::class)->findBy([], ['createdAt' => 'DESC'], 50);
        return $this->json(array_map(fn($m) => [
            'id' => $m->getId(),
            'category' => $m->getCategory()->value,
            'content' => $m->getContent(),
            'createdAt' => $m->getCreatedAt()?->format('c'),
            'reminderDate' => $m->getReminderDate()?->format('Y-m-d'),
        ], $memories));
    }

    #[Route('/dates', name: 'dates', methods: ['GET'])]
    public function dates(): JsonResponse
    {
        $dates = $this->em->getRepository(ImportantDate::class)
            ->createQueryBuilder('d')
            ->where('d.lifeArea = :area')
            ->setParameter('area', LifeArea::PARTNER)
            ->orderBy('d.date', 'ASC')
            ->getQuery()->getResult();

        return $this->json(array_map(fn($d) => [
            'id' => $d->getId(),
            'title' => $d->getTitle(),
            'date' => $d->getDate()->format('Y-m-d'),
            'isRecurringYearly' => $d->isRecurringYearly(),
            'notes' => $d->getNotes(),
        ], $dates));
    }

    #[Route('/suggestions', name: 'suggestions', methods: ['GET'])]
    public function suggestions(): JsonResponse
    {
        return $this->json(['suggestions' => []]);
    }
}
