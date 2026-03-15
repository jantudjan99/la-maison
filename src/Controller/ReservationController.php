<?php

namespace App\Controller;

use App\Entity\Reservation;
use App\Form\ReservationType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class ReservationController extends AbstractController
{
    #[Route('/reservation', name: 'app_reservation')]
    public function reserve(Request $request, EntityManagerInterface $em): Response
    {
        $reservation = new Reservation();

        $form = $this->createForm(ReservationType::class, $reservation);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // generiranje reference code
            $reservation->setReferenceCode('LM-' . strtoupper(bin2hex(random_bytes(3))));
            $reservation->setStatus('Pending');

            $em->persist($reservation);
            $em->flush();

            return $this->render('reservation/confirmation.html.twig', [
                'reservation' => $reservation
            ]);
        }

        return $this->render('reservation/form.html.twig', [
            'form' => $form->createView()
        ]);
    }
}