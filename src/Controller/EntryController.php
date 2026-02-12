<?php

namespace App\Controller;

use App\Entity\Entry;
use App\Enum\EntrySource;
use App\Enum\EntryType;
use App\Enum\LifeArea;
use App\Enum\Priority;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/entries', name: 'app_entry_')]
class EntryController extends AbstractController
{
    public function __construct(
        private EntityManagerInterface $em,
    ) {
    }

    #[Route('/', name: 'index')]
    public function index(Request $request): Response
    {
        $filter = $request->query->get('filter');
        $area = $request->query->get('area');

        $qb = $this->em->getRepository(Entry::class)
            ->createQueryBuilder('e')
            ->orderBy('e.createdAt', 'DESC');

        if ($filter === 'todo') {
            $qb->andWhere('e.type = :type')
               ->setParameter('type', EntryType::TODO)
               ->andWhere('e.completedAt IS NULL');
        }

        if ($area && $lifeArea = LifeArea::tryFrom($area)) {
            $qb->andWhere('e.lifeArea = :area')
               ->setParameter('area', $lifeArea);
        }

        $entries = $qb->setMaxResults(50)->getQuery()->getResult();

        return $this->render('entry/index.html.twig', [
            'entries' => $entries,
            'currentArea' => $area,
            'currentFilter' => $filter,
            'areas' => LifeArea::cases(),
        ]);
    }

    #[Route('/new', name: 'new')]
    public function new(Request $request): Response
    {
        if ($request->isMethod('POST')) {
            $entry = new Entry();
            $entry->setLifeArea(LifeArea::from($request->request->get('lifeArea')));
            $entry->setType(EntryType::from($request->request->get('type')));
            $entry->setContent($request->request->get('content'));
            $entry->setSource(EntrySource::MANUAL);

            if ($priority = $request->request->get('priority')) {
                $entry->setPriority(Priority::from($priority));
            }

            if ($dueDate = $request->request->get('dueDate')) {
                $entry->setDueDate(new \DateTimeImmutable($dueDate));
            }

            $tags = $request->request->get('tags');
            if ($tags) {
                $entry->setTags(array_map('trim', explode(',', $tags)));
            }

            $this->em->persist($entry);
            $this->em->flush();

            $this->addFlash('success', 'Eintrag erstellt!');
            return $this->redirectToRoute('app_entry_index');
        }

        return $this->render('entry/new.html.twig', [
            'areas' => LifeArea::cases(),
            'types' => EntryType::cases(),
            'priorities' => Priority::cases(),
        ]);
    }

    #[Route('/quick', name: 'quick_create', methods: ['POST'])]
    public function quickCreate(Request $request): Response
    {
        if (!$this->isCsrfTokenValid('quick_entry', $request->request->get('_token'))) {
            throw $this->createAccessDeniedException();
        }

        $entry = new Entry();
        $entry->setLifeArea(LifeArea::from($request->request->get('lifeArea', 'job')));
        $entry->setType(EntryType::from($request->request->get('type', 'note')));
        $entry->setContent($request->request->get('content'));
        $entry->setSource(EntrySource::MANUAL);

        $this->em->persist($entry);
        $this->em->flush();

        $this->addFlash('success', 'Eintrag erstellt!');
        return $this->redirectToRoute('app_dashboard');
    }

    #[Route('/{id}', name: 'show', requirements: ['id' => '\d+'])]
    public function show(int $id): Response
    {
        $entry = $this->em->getRepository(Entry::class)->find($id);
        if (!$entry) {
            throw $this->createNotFoundException();
        }

        return $this->render('entry/show.html.twig', [
            'entry' => $entry,
        ]);
    }

    #[Route('/{id}/edit', name: 'edit', requirements: ['id' => '\d+'])]
    public function edit(int $id, Request $request): Response
    {
        $entry = $this->em->getRepository(Entry::class)->find($id);
        if (!$entry) {
            throw $this->createNotFoundException();
        }

        if ($request->isMethod('POST')) {
            $entry->setLifeArea(LifeArea::from($request->request->get('lifeArea')));
            $entry->setType(EntryType::from($request->request->get('type')));
            $entry->setContent($request->request->get('content'));

            if ($priority = $request->request->get('priority')) {
                $entry->setPriority(Priority::from($priority));
            }

            if ($dueDate = $request->request->get('dueDate')) {
                $entry->setDueDate(new \DateTimeImmutable($dueDate));
            }

            $tags = $request->request->get('tags');
            $entry->setTags($tags ? array_map('trim', explode(',', $tags)) : null);

            $this->em->flush();

            $this->addFlash('success', 'Eintrag aktualisiert!');
            return $this->redirectToRoute('app_entry_show', ['id' => $entry->getId()]);
        }

        return $this->render('entry/edit.html.twig', [
            'entry' => $entry,
            'areas' => LifeArea::cases(),
            'types' => EntryType::cases(),
            'priorities' => Priority::cases(),
        ]);
    }

    #[Route('/{id}/complete', name: 'complete', requirements: ['id' => '\d+'], methods: ['POST'])]
    public function complete(int $id, Request $request): Response
    {
        if (!$this->isCsrfTokenValid('complete' . $id, $request->request->get('_token'))) {
            throw $this->createAccessDeniedException();
        }

        $entry = $this->em->getRepository(Entry::class)->find($id);
        if (!$entry) {
            throw $this->createNotFoundException();
        }

        $entry->setCompletedAt(new \DateTimeImmutable());
        $this->em->flush();

        if ($request->headers->has('Turbo-Frame')) {
            return new Response('', Response::HTTP_OK);
        }

        $this->addFlash('success', 'Todo erledigt!');
        return $this->redirect($request->headers->get('referer', $this->generateUrl('app_dashboard')));
    }

    #[Route('/{id}/delete', name: 'delete', requirements: ['id' => '\d+'], methods: ['POST'])]
    public function delete(int $id, Request $request): Response
    {
        if (!$this->isCsrfTokenValid('delete' . $id, $request->request->get('_token'))) {
            throw $this->createAccessDeniedException();
        }

        $entry = $this->em->getRepository(Entry::class)->find($id);
        if (!$entry) {
            throw $this->createNotFoundException();
        }

        $this->em->remove($entry);
        $this->em->flush();

        $this->addFlash('success', 'Eintrag geloescht!');
        return $this->redirectToRoute('app_entry_index');
    }
}
