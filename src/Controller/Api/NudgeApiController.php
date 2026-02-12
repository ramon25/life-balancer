<?php

namespace App\Controller\Api;

use App\Entity\Nudge;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api/nudges', name: 'api_nudges_')]
class NudgeApiController extends AbstractController
{
    public function __construct(private EntityManagerInterface $em) {}

    #[Route('', name: 'list', methods: ['GET'])]
    public function list(): JsonResponse
    {
        $nudges = $this->em->getRepository(Nudge::class)
            ->createQueryBuilder('n')
            ->where('n.acknowledgedAt IS NULL')
            ->andWhere('n.snoozedUntil IS NULL OR n.snoozedUntil <= :now')
            ->setParameter('now', new \DateTimeImmutable())
            ->orderBy('n.createdAt', 'DESC')
            ->getQuery()->getResult();

        return $this->json(array_map(fn($n) => [
            'id' => $n->getId(),
            'lifeArea' => $n->getLifeArea()->value,
            'type' => $n->getType()->value,
            'message' => $n->getMessage(),
            'priority' => $n->getPriority()->value,
            'createdAt' => $n->getCreatedAt()?->format('c'),
        ], $nudges));
    }

    #[Route('/{id}/ack', name: 'acknowledge', methods: ['POST'], requirements: ['id' => '\d+'])]
    public function acknowledge(int $id): JsonResponse
    {
        $nudge = $this->em->getRepository(Nudge::class)->find($id);
        if (!$nudge) {
            return $this->json(['error' => 'Not found'], Response::HTTP_NOT_FOUND);
        }

        $nudge->setAcknowledgedAt(new \DateTimeImmutable());
        $this->em->flush();

        return $this->json(['status' => 'acknowledged']);
    }

    #[Route('/{id}/snooze', name: 'snooze', methods: ['POST'], requirements: ['id' => '\d+'])]
    public function snooze(int $id): JsonResponse
    {
        $nudge = $this->em->getRepository(Nudge::class)->find($id);
        if (!$nudge) {
            return $this->json(['error' => 'Not found'], Response::HTTP_NOT_FOUND);
        }

        $nudge->setSnoozedUntil(new \DateTimeImmutable('+2 hours'));
        $this->em->flush();

        return $this->json(['status' => 'snoozed', 'until' => $nudge->getSnoozedUntil()->format('c')]);
    }
}
