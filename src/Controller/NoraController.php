<?php

namespace App\Controller;

use App\Entity\NoraMilestone;
use App\Enum\NoraMilestoneCategory;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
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
    public function index(Request $request): Response
    {
        $category = $request->query->get('category');
        $q = $request->query->get('q');

        $qb = $this->em->getRepository(NoraMilestone::class)
            ->createQueryBuilder('m')
            ->orderBy('m.date', 'DESC');

        if ($category && $cat = NoraMilestoneCategory::tryFrom($category)) {
            $qb->andWhere('m.category = :category')
               ->setParameter('category', $cat);
        }

        if ($q) {
            $qb->andWhere('m.title LIKE :q OR m.description LIKE :q')
               ->setParameter('q', '%' . $q . '%');
        }

        $milestones = $qb->setMaxResults(50)->getQuery()->getResult();

        return $this->render('nora/index.html.twig', [
            'milestones' => $milestones,
            'categories' => NoraMilestoneCategory::cases(),
            'currentCategory' => $category,
            'searchQuery' => $q,
        ]);
    }

    #[Route('/new', name: 'new', methods: ['GET', 'POST'])]
    public function new(Request $request): Response
    {
        if ($request->isMethod('POST')) {
            $milestone = new NoraMilestone();
            $milestone->setTitle($request->request->get('title'));
            $milestone->setCategory(NoraMilestoneCategory::from($request->request->get('category')));
            $milestone->setDate(new \DateTimeImmutable($request->request->get('date')));

            if ($description = $request->request->get('description')) {
                $milestone->setDescription($description);
            }

            $this->em->persist($milestone);
            $this->em->flush();

            $this->addFlash('success', 'Meilenstein gespeichert!');
            return $this->redirectToRoute('app_nora_show', ['id' => $milestone->getId()]);
        }

        return $this->render('nora/new.html.twig', [
            'categories' => NoraMilestoneCategory::cases(),
        ]);
    }

    #[Route('/{id}', name: 'show', requirements: ['id' => '\d+'])]
    public function show(int $id): Response
    {
        $milestone = $this->em->getRepository(NoraMilestone::class)->find($id);
        if (!$milestone) {
            throw $this->createNotFoundException();
        }

        return $this->render('nora/show.html.twig', [
            'milestone' => $milestone,
        ]);
    }

    #[Route('/{id}/edit', name: 'edit', requirements: ['id' => '\d+'], methods: ['GET', 'POST'])]
    public function edit(int $id, Request $request): Response
    {
        $milestone = $this->em->getRepository(NoraMilestone::class)->find($id);
        if (!$milestone) {
            throw $this->createNotFoundException();
        }

        if ($request->isMethod('POST')) {
            $milestone->setTitle($request->request->get('title'));
            $milestone->setCategory(NoraMilestoneCategory::from($request->request->get('category')));
            $milestone->setDate(new \DateTimeImmutable($request->request->get('date')));
            $milestone->setDescription($request->request->get('description') ?: null);

            $this->em->flush();

            $this->addFlash('success', 'Meilenstein aktualisiert!');
            return $this->redirectToRoute('app_nora_show', ['id' => $milestone->getId()]);
        }

        return $this->render('nora/edit.html.twig', [
            'milestone' => $milestone,
            'categories' => NoraMilestoneCategory::cases(),
        ]);
    }

    #[Route('/{id}/delete', name: 'delete', requirements: ['id' => '\d+'], methods: ['POST'])]
    public function delete(int $id, Request $request): Response
    {
        if (!$this->isCsrfTokenValid('delete' . $id, $request->request->get('_token'))) {
            throw $this->createAccessDeniedException();
        }

        $milestone = $this->em->getRepository(NoraMilestone::class)->find($id);
        if (!$milestone) {
            throw $this->createNotFoundException();
        }

        $this->em->remove($milestone);
        $this->em->flush();

        $this->addFlash('success', 'Meilenstein geloescht!');
        return $this->redirectToRoute('app_nora_index');
    }
}
