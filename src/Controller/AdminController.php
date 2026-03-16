<?php

namespace App\Controller;

use App\Entity\Reservation;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/admin')]
class AdminController extends AbstractController
{
    #[Route('/', name: 'admin_dashboard')]
    public function dashboard(Request $request, EntityManagerInterface $em): Response
    {
        $repo = $em->getRepository(Reservation::class);

        $query = $repo->createQueryBuilder('r');

        if ($request->query->get('status')) {
            $query->andWhere('r.status = :status')
                ->setParameter('status', $request->query->get('status'));
        }

        if ($request->query->get('date')) {
            $date = new \DateTime($request->query->get('date'));
            $query->andWhere('r.date = :date')
                  ->setParameter('date', $date->format('Y-m-d'));
        }

        // Order by date/time
        $query->orderBy('r.date', 'ASC')
              ->addOrderBy('r.time', 'ASC');

        $reservations = $query->getQuery()->getResult();

        return $this->render('admin/dashboard.html.twig', [
            'reservations' => $reservations,
        ]);
    }

    #[Route('/reservation/{id}', name: 'admin_reservation_detail')]
    public function reservationDetail(Reservation $reservation): Response
    {
        return $this->render('admin/reservation_detail.html.twig', [
            'reservation' => $reservation
        ]);
    }

    #[Route('/reservation/{id}/status/{status}', name: 'admin_reservation_status')]
    public function changeStatus(Reservation $reservation, string $status, EntityManagerInterface $em): Response
    {
        $allowed = ['Pending', 'Confirmed', 'Cancelled', 'Completed'];
        if (!in_array($status, $allowed)) {
            $this->addFlash('error', 'Invalid status.');
            return $this->redirectToRoute('admin_dashboard');
        }

        $reservation->setStatus($status);
        $em->flush();

        $this->addFlash('success', 'Status updated.');
        return $this->redirectToRoute('admin_dashboard');
    }
}