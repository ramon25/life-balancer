<?php

namespace App\Command;

use App\Entity\ImportantDate;
use App\Entity\Nudge;
use App\Enum\LifeArea;
use App\Enum\NudgeType;
use App\Enum\Priority;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand(
    name: 'app:check-date-reminders',
    description: 'Check ImportantDates and create reminder nudges',
)]
class CheckDateRemindersCommand extends Command
{
    public function __construct(
        private EntityManagerInterface $em,
    ) {
        parent::__construct();
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);
        $today = new \DateTimeImmutable('today');
        $reminderLevels = [14, 7, 3, 1];

        $dates = $this->em->getRepository(ImportantDate::class)->findAll();
        $created = 0;

        foreach ($dates as $importantDate) {
            $effectiveDate = $importantDate->getDate();

            if ($importantDate->isRecurringYearly()) {
                $thisYear = (int) $today->format('Y');
                $effectiveDate = $effectiveDate->setDate(
                    $thisYear,
                    (int) $effectiveDate->format('m'),
                    (int) $effectiveDate->format('d')
                );
                if ($effectiveDate < $today) {
                    $effectiveDate = $effectiveDate->setDate(
                        $thisYear + 1,
                        (int) $effectiveDate->format('m'),
                        (int) $effectiveDate->format('d')
                    );
                }
            }

            $daysUntil = (int) $today->diff($effectiveDate)->format('%r%a');

            if ($daysUntil < 0) {
                continue;
            }

            foreach ($reminderLevels as $level) {
                if ($daysUntil !== $level) {
                    continue;
                }

                if ($daysUntil > $importantDate->getReminderDaysBefore()) {
                    continue;
                }

                $existingNudge = $this->em->getRepository(Nudge::class)
                    ->createQueryBuilder('n')
                    ->where('n.triggerReason = :reason')
                    ->setParameter('reason', sprintf('date_reminder_%d_%d_%s', $importantDate->getId(), $level, $effectiveDate->format('Y')))
                    ->getQuery()
                    ->getOneOrNullResult();

                if ($existingNudge) {
                    continue;
                }

                $nudge = new Nudge();
                $nudge->setLifeArea($importantDate->getLifeArea());
                $nudge->setType(NudgeType::REMINDER);
                $nudge->setMessage(sprintf(
                    '%s in %d %s!',
                    $importantDate->getTitle(),
                    $level,
                    $level === 1 ? 'Tag' : 'Tagen'
                ));
                $nudge->setPriority($level <= 1 ? Priority::HIGH : ($level <= 3 ? Priority::MEDIUM : Priority::LOW));
                $nudge->setTriggerReason(sprintf('date_reminder_%d_%d_%s', $importantDate->getId(), $level, $effectiveDate->format('Y')));
                $nudge->setDeliveredAt(new \DateTimeImmutable());

                $this->em->persist($nudge);
                $created++;
            }
        }

        $this->em->flush();

        $io->success(sprintf('%d Erinnerungen erstellt.', $created));

        return Command::SUCCESS;
    }
}
