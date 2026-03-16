<?php

namespace App\Controller;

use App\Entity\Reservation;
use App\Form\ReservationType;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;

class ReservationController extends AbstractController
{
    public function new(Request $request, EntityManagerInterface $em): Response
    {
        $reservation = new Reservation();


        $form = $this->createForm(ReservationType::class, $reservation);

        // Determine if private dining is selected
        $isPrivate = $reservation->isPrivateDining() ?? false;

        $selectedDate = $reservation->getDate() ?? new \DateTime();
        $timeChoices = [];

        // Determine time range
        $startHour = $isPrivate ? 18 : 12;
        $endHour   = $isPrivate ? 22 : 21;

        // Generate 30-min interval slots
        for ($hour = $startHour; $hour <= $endHour; $hour++) {
            foreach ([0, 30] as $minute) {
                $slot = (clone $selectedDate)->setTime($hour, $minute);

                if ($isPrivate) {
                    $dayOfWeek = (int)$selectedDate->format('N'); // 5=Fri,6=Sat
                    if (!in_array($dayOfWeek, [5,6])) continue;
                }

                // Count total guests already booked for this slot
                $qb = $em->getRepository(Reservation::class)->createQueryBuilder('r')
                    ->select('SUM(r.partySize)')
                    ->where('r.date = :date')
                    ->andWhere('r.time = :time')
                    ->setParameter('date', $slot->format('Y-m-d'))
                    ->setParameter('time', $slot->format('H:i:s'));

                if ($isPrivate) {
                    $qb->andWhere('r.privateDining = true');
                    $maxGuests = 12; // max for private dining
                } else {
                    $qb->andWhere('r.privateDining = false OR r.privateDining IS NULL');
                    $maxGuests = 20; // max for regular reservations
                }

                $totalGuests = (int) $qb->getQuery()->getSingleScalarResult();

                // Only include slot if capacity allows
                if ($totalGuests < $maxGuests) {
                    $timeChoices[$slot->format('H:i')] = $slot;
                }
            }
        }

        $form->add('time', ChoiceType::class, [
            'choices' => $timeChoices,
            'label' => 'Time Slot',
            // Map the selected value back to DateTime
            'choice_value' => function (?\DateTime $dateTime) {
                return $dateTime ? $dateTime->format('H:i') : '';
            },
            'choice_label' => function (\DateTime $dateTime) {
                return $dateTime->format('H:i');
            },
        ]);

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {

            $partySize = $reservation->getPartySize();
            $date = $reservation->getDate();
            $time = $reservation->getTime();

            if ($reservation->isPrivateDining()) {
                if ($partySize < 6 || $partySize > 12) {
                    $this->addFlash('error', 'Private dining requires 6 to 12 guests.');
                    return $this->redirectToRoute('app_reservation');
                }

                $dayOfWeek = (int)$date->format('N'); // 5=Fri, 6=Sat
                if (!in_array($dayOfWeek, [5, 6])) {
                    $this->addFlash('error', 'Private dining is only available on Friday and Saturday.');
                    return $this->redirectToRoute('app_reservation');
                }

                $hour = (int)$time->format('H');
                if ($hour < 18 || $hour > 22) {
                    $this->addFlash('error', 'Private dining is available between 18:00 and 22:00.');
                    return $this->redirectToRoute('app_reservation');
                }

                $existing = $em->getRepository(Reservation::class)
                    ->createQueryBuilder('r')
                    ->select('COUNT(r.id)')
                    ->where('r.date = :date')
                    ->andWhere('r.time = :time')
                    ->andWhere('r.privateDining = true')
                    ->setParameter('date', $date)
                    ->setParameter('time', $time)
                    ->getQuery()
                    ->getSingleScalarResult();

                if ($existing > 0) {
                    $this->addFlash('error', 'Private dining is already booked for this time slot.');
                    return $this->redirectToRoute('app_reservation');
                }

            } else {
                if ($partySize < 1 || $partySize > 10) {
                    $this->addFlash('error', 'Regular reservations allow between 1 and 10 guests.');
                    return $this->redirectToRoute('app_reservation');
                }
            }

            $reservation->setReferenceCode('LM-' . strtoupper(bin2hex(random_bytes(3))));
            $em->persist($reservation);
            $em->flush();

            return $this->render('reservation/confirmation.html.twig', [
                'reservation' => $reservation
            ]);
        }

        return $this->render('reservation/new.html.twig', [
            'form' => $form->createView()
        ]);
    }
}