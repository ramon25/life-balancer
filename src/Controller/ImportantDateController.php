<?php

namespace App\Controller;

use App\Entity\ImportantDate;
use App\Enum\LifeArea;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/sandra/dates', name: 'app_important_date_')]
class ImportantDateController extends AbstractController
{
    public function __construct(
        private EntityManagerInterface $em,
    ) {
    }

    #[Route('/', name: 'index')]
    public function index(): Response
    {
        $today = new \DateTimeImmutable('today');
        $thirtyDaysLater = $today->modify('+30 days');

        $allDates = $this->em->getRepository(ImportantDate::class)
            ->createQueryBuilder('d')
            ->orderBy('d.date', 'ASC')
            ->getQuery()
            ->getResult();

        $upcoming = [];
        $later = [];

        foreach ($allDates as $date) {
            $effectiveDate = $date->getDate();

            if ($date->isRecurringYearly()) {
                $thisYear = (int) $today->format('Y');
                $effectiveDate = $effectiveDate->setDate($thisYear, (int) $effectiveDate->format('m'), (int) $effectiveDate->format('d'));
                if ($effectiveDate < $today) {
                    $effectiveDate = $effectiveDate->setDate($thisYear + 1, (int) $effectiveDate->format('m'), (int) $effectiveDate->format('d'));
                }
            }

            if ($effectiveDate >= $today && $effectiveDate <= $thirtyDaysLater) {
                $upcoming[] = ['date' => $date, 'effectiveDate' => $effectiveDate];
            } else {
                $later[] = ['date' => $date, 'effectiveDate' => $effectiveDate];
            }
        }

        usort($upcoming, fn($a, $b) => $a['effectiveDate'] <=> $b['effectiveDate']);
        usort($later, fn($a, $b) => $a['effectiveDate'] <=> $b['effectiveDate']);

        return $this->render('important_date/index.html.twig', [
            'upcoming' => $upcoming,
            'later' => $later,
        ]);
    }

    #[Route('/new', name: 'new', methods: ['GET', 'POST'])]
    public function new(Request $request): Response
    {
        if ($request->isMethod('POST')) {
            $date = new ImportantDate();
            $date->setTitle($request->request->get('title'));
            $date->setDate(new \DateTimeImmutable($request->request->get('date')));
            $date->setLifeArea(LifeArea::from($request->request->get('lifeArea')));
            $date->setIsRecurringYearly($request->request->getBoolean('isRecurringYearly'));
            $date->setReminderDaysBefore((int) $request->request->get('reminderDaysBefore', 7));
            $date->setNotes($request->request->get('notes') ?: null);

            $this->em->persist($date);
            $this->em->flush();

            $this->addFlash('success', 'Wichtiges Datum gespeichert!');
            return $this->redirectToRoute('app_important_date_show', ['id' => $date->getId()]);
        }

        return $this->render('important_date/new.html.twig', [
            'areas' => LifeArea::cases(),
        ]);
    }

    #[Route('/{id}', name: 'show', requirements: ['id' => '\d+'])]
    public function show(int $id): Response
    {
        $date = $this->em->getRepository(ImportantDate::class)->find($id);
        if (!$date) {
            throw $this->createNotFoundException();
        }

        return $this->render('important_date/show.html.twig', [
            'date' => $date,
        ]);
    }

    #[Route('/{id}/edit', name: 'edit', requirements: ['id' => '\d+'], methods: ['GET', 'POST'])]
    public function edit(int $id, Request $request): Response
    {
        $date = $this->em->getRepository(ImportantDate::class)->find($id);
        if (!$date) {
            throw $this->createNotFoundException();
        }

        if ($request->isMethod('POST')) {
            $date->setTitle($request->request->get('title'));
            $date->setDate(new \DateTimeImmutable($request->request->get('date')));
            $date->setLifeArea(LifeArea::from($request->request->get('lifeArea')));
            $date->setIsRecurringYearly($request->request->getBoolean('isRecurringYearly'));
            $date->setReminderDaysBefore((int) $request->request->get('reminderDaysBefore', 7));
            $date->setNotes($request->request->get('notes') ?: null);

            $this->em->flush();

            $this->addFlash('success', 'Wichtiges Datum aktualisiert!');
            return $this->redirectToRoute('app_important_date_show', ['id' => $date->getId()]);
        }

        return $this->render('important_date/edit.html.twig', [
            'date' => $date,
            'areas' => LifeArea::cases(),
        ]);
    }

    #[Route('/{id}/delete', name: 'delete', requirements: ['id' => '\d+'], methods: ['POST'])]
    public function delete(int $id, Request $request): Response
    {
        if (!$this->isCsrfTokenValid('delete' . $id, $request->request->get('_token'))) {
            throw $this->createAccessDeniedException();
        }

        $date = $this->em->getRepository(ImportantDate::class)->find($id);
        if (!$date) {
            throw $this->createNotFoundException();
        }

        $this->em->remove($date);
        $this->em->flush();

        $this->addFlash('success', 'Wichtiges Datum geloescht!');
        return $this->redirectToRoute('app_important_date_index');
    }
}
