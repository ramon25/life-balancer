<?php

namespace App\Controller;

use App\Entity\SandraMemory;
use App\Entity\ImportantDate;
use App\Enum\LifeArea;
use App\Enum\SandraMemoryCategory;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/sandra', name: 'app_sandra_')]
class SandraController extends AbstractController
{
    public function __construct(
        private EntityManagerInterface $em,
    ) {
    }

    #[Route('/', name: 'index')]
    public function index(Request $request): Response
    {
        $category = $request->query->get('category');
        $q = $request->query->get('q');

        $qb = $this->em->getRepository(SandraMemory::class)
            ->createQueryBuilder('m')
            ->orderBy('m.createdAt', 'DESC');

        if ($category && $cat = SandraMemoryCategory::tryFrom($category)) {
            $qb->andWhere('m.category = :category')
               ->setParameter('category', $cat);
        }

        if ($q) {
            $qb->andWhere('m.content LIKE :q')
               ->setParameter('q', '%' . $q . '%');
        }

        $memories = $qb->setMaxResults(50)->getQuery()->getResult();

        $upcomingDates = $this->em->getRepository(ImportantDate::class)
            ->createQueryBuilder('d')
            ->where('d.lifeArea = :area')
            ->andWhere('d.date >= :today')
            ->setParameter('area', LifeArea::PARTNER)
            ->setParameter('today', new \DateTimeImmutable('today'))
            ->orderBy('d.date', 'ASC')
            ->setMaxResults(5)
            ->getQuery()
            ->getResult();

        return $this->render('sandra/index.html.twig', [
            'memories' => $memories,
            'upcomingDates' => $upcomingDates,
            'categories' => SandraMemoryCategory::cases(),
            'currentCategory' => $category,
            'searchQuery' => $q,
        ]);
    }

    #[Route('/new', name: 'new', methods: ['GET', 'POST'])]
    public function new(Request $request): Response
    {
        if ($request->isMethod('POST')) {
            $memory = new SandraMemory();
            $memory->setCategory(SandraMemoryCategory::from($request->request->get('category')));
            $memory->setContent($request->request->get('content'));
            $memory->setMentionedAt(new \DateTimeImmutable());

            if ($reminderDate = $request->request->get('reminderDate')) {
                $memory->setReminderDate(new \DateTimeImmutable($reminderDate));
            }

            $this->em->persist($memory);
            $this->em->flush();

            $this->addFlash('success', 'Sandra-Notiz gespeichert!');
            return $this->redirectToRoute('app_sandra_show', ['id' => $memory->getId()]);
        }

        return $this->render('sandra/new.html.twig', [
            'categories' => SandraMemoryCategory::cases(),
        ]);
    }

    #[Route('/{id}', name: 'show', requirements: ['id' => '\d+'])]
    public function show(int $id): Response
    {
        $memory = $this->em->getRepository(SandraMemory::class)->find($id);
        if (!$memory) {
            throw $this->createNotFoundException();
        }

        return $this->render('sandra/show.html.twig', [
            'memory' => $memory,
        ]);
    }

    #[Route('/{id}/edit', name: 'edit', requirements: ['id' => '\d+'], methods: ['GET', 'POST'])]
    public function edit(int $id, Request $request): Response
    {
        $memory = $this->em->getRepository(SandraMemory::class)->find($id);
        if (!$memory) {
            throw $this->createNotFoundException();
        }

        if ($request->isMethod('POST')) {
            $memory->setCategory(SandraMemoryCategory::from($request->request->get('category')));
            $memory->setContent($request->request->get('content'));

            if ($reminderDate = $request->request->get('reminderDate')) {
                $memory->setReminderDate(new \DateTimeImmutable($reminderDate));
            } else {
                $memory->setReminderDate(null);
            }

            $this->em->flush();

            $this->addFlash('success', 'Sandra-Notiz aktualisiert!');
            return $this->redirectToRoute('app_sandra_show', ['id' => $memory->getId()]);
        }

        return $this->render('sandra/edit.html.twig', [
            'memory' => $memory,
            'categories' => SandraMemoryCategory::cases(),
        ]);
    }

    #[Route('/{id}/delete', name: 'delete', requirements: ['id' => '\d+'], methods: ['POST'])]
    public function delete(int $id, Request $request): Response
    {
        if (!$this->isCsrfTokenValid('delete' . $id, $request->request->get('_token'))) {
            throw $this->createAccessDeniedException();
        }

        $memory = $this->em->getRepository(SandraMemory::class)->find($id);
        if (!$memory) {
            throw $this->createNotFoundException();
        }

        $this->em->remove($memory);
        $this->em->flush();

        $this->addFlash('success', 'Sandra-Notiz geloescht!');
        return $this->redirectToRoute('app_sandra_index');
    }
}
