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
    public function index(): Response
    {
        $memories = $this->em->getRepository(SandraMemory::class)
            ->findBy([], ['createdAt' => 'DESC'], 20);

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
            return $this->redirectToRoute('app_sandra_index');
        }

        return $this->render('sandra/new.html.twig', [
            'categories' => SandraMemoryCategory::cases(),
        ]);
    }
}
