<?php
namespace App\Controller;

use App\Entity\Reservation;
use App\Repository\ReservationRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\{Request, Response};
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[IsGranted('ROLE_ADMIN')]                                    // administrateurs seulement
class AdminController extends AbstractController
{
    #[Route('/admin', name: 'admin')]                         // tableau de bord /admin
    public function index(ReservationRepository $repo): Response
    {
        return $this->render('admin/index.html.twig', [
            'reservations' => $repo->findBy([], ['dateDebut' => 'ASC']), // toutes, de la plus proche à la plus lointaine
            'limite' => new \DateTimeImmutable('+5 days'),    // date limite de l'alerte : dans 5 jours
        ]);
    }

    #[Route('/admin/traiter/{id}/{statut}', name: 'admin_traiter', methods: ['POST'])] // valider ou refuser
    public function traiter(Reservation $r, string $statut, Request $request,
        EntityManagerInterface $em): Response
    {
        if (in_array($statut, ['confirmee', 'annulee'])       // seules ces 2 valeurs sont acceptées
            && $this->isCsrfTokenValid('traiter'.$r->getId(), // et le jeton de sécurité doit être valide
                $request->request->get('_token'))) {
            $r->setStatut($statut);                           // on change le statut
            $em->flush();                                     // on enregistre dans la base
        }
        return $this->redirectToRoute('admin');               // retour au tableau de bord
    }
}
