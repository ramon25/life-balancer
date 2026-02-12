<?php

namespace App\Controller\Api;

use App\Entity\Entry;
use App\Enum\EntrySource;
use App\Enum\EntryType;
use App\Enum\LifeArea;
use App\Enum\Priority;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api/entries', name: 'api_entries_')]
class EntryApiController extends AbstractController
{
    public function __construct(
        private EntityManagerInterface $em,
    ) {
    }

    #[Route('', name: 'list', methods: ['GET'])]
    public function list(Request $request): JsonResponse
    {
        $qb = $this->em->getRepository(Entry::class)
            ->createQueryBuilder('e')
            ->orderBy('e.createdAt', 'DESC');

        if ($area = $request->query->get('area')) {
            $qb->andWhere('e.lifeArea = :area')->setParameter('area', LifeArea::from($area));
        }
        if ($type = $request->query->get('type')) {
            $qb->andWhere('e.type = :type')->setParameter('type', EntryType::from($type));
        }

        $entries = $qb->setMaxResults(50)->getQuery()->getResult();

        return $this->json(array_map(fn(Entry $e) => $this->serializeEntry($e), $entries));
    }

    #[Route('', name: 'create', methods: ['POST'])]
    public function create(Request $request): JsonResponse
    {
        $data = json_decode($request->getContent(), true);

        $entry = new Entry();
        $entry->setLifeArea(LifeArea::from($data['lifeArea']));
        $entry->setType(EntryType::from($data['type'] ?? 'note'));
        $entry->setContent($data['content']);
        $entry->setSource(EntrySource::from($data['source'] ?? 'manual'));

        if (isset($data['priority'])) {
            $entry->setPriority(Priority::from($data['priority']));
        }
        if (isset($data['dueDate'])) {
            $entry->setDueDate(new \DateTimeImmutable($data['dueDate']));
        }
        if (isset($data['tags'])) {
            $entry->setTags($data['tags']);
        }

        $this->em->persist($entry);
        $this->em->flush();

        return $this->json($this->serializeEntry($entry), Response::HTTP_CREATED);
    }

    #[Route('/{id}', name: 'show', methods: ['GET'], requirements: ['id' => '\d+'])]
    public function show(int $id): JsonResponse
    {
        $entry = $this->em->getRepository(Entry::class)->find($id);
        if (!$entry) {
            return $this->json(['error' => 'Not found'], Response::HTTP_NOT_FOUND);
        }

        return $this->json($this->serializeEntry($entry));
    }

    #[Route('/{id}', name: 'update', methods: ['PUT', 'PATCH'], requirements: ['id' => '\d+'])]
    public function update(int $id, Request $request): JsonResponse
    {
        $entry = $this->em->getRepository(Entry::class)->find($id);
        if (!$entry) {
            return $this->json(['error' => 'Not found'], Response::HTTP_NOT_FOUND);
        }

        $data = json_decode($request->getContent(), true);

        if (isset($data['lifeArea'])) $entry->setLifeArea(LifeArea::from($data['lifeArea']));
        if (isset($data['type'])) $entry->setType(EntryType::from($data['type']));
        if (isset($data['content'])) $entry->setContent($data['content']);
        if (isset($data['priority'])) $entry->setPriority(Priority::from($data['priority']));
        if (isset($data['dueDate'])) $entry->setDueDate(new \DateTimeImmutable($data['dueDate']));
        if (isset($data['tags'])) $entry->setTags($data['tags']);

        $this->em->flush();

        return $this->json($this->serializeEntry($entry));
    }

    #[Route('/{id}', name: 'delete', methods: ['DELETE'], requirements: ['id' => '\d+'])]
    public function delete(int $id): JsonResponse
    {
        $entry = $this->em->getRepository(Entry::class)->find($id);
        if (!$entry) {
            return $this->json(['error' => 'Not found'], Response::HTTP_NOT_FOUND);
        }

        $this->em->remove($entry);
        $this->em->flush();

        return $this->json(null, Response::HTTP_NO_CONTENT);
    }

    private function serializeEntry(Entry $entry): array
    {
        return [
            'id' => $entry->getId(),
            'lifeArea' => $entry->getLifeArea()->value,
            'type' => $entry->getType()->value,
            'content' => $entry->getContent(),
            'source' => $entry->getSource()->value,
            'priority' => $entry->getPriority()?->value,
            'dueDate' => $entry->getDueDate()?->format('Y-m-d'),
            'completedAt' => $entry->getCompletedAt()?->format('c'),
            'tags' => $entry->getTags(),
            'createdAt' => $entry->getCreatedAt()?->format('c'),
            'updatedAt' => $entry->getUpdatedAt()?->format('c'),
        ];
    }
}
