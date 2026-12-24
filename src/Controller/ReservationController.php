<?php
namespace App\Controller;

use App\Entity\{Reservation, Salle};
use App\Repository\ReservationRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Form\Extension\Core\Type\DateTimeType;
use Symfony\Component\Form\FormError;
use Symfony\Component\HttpFoundation\{Request, Response};
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[IsGranted('ROLE_USER')]                              // réservé aux inscrits
class ReservationController extends AbstractController
{
    public function __construct(
        private EntityManagerInterface $em,            // écrit dans la base
        private ReservationRepository $repo            // lit dans la base
    ) {}

    #[Route('/reservation/nouvelle/{id}', name: 'resa_new')]
    public function nouvelle(Salle $salle, Request $request): Response
    {
        $r = new Reservation();                        // réservation vide
        $r->setSalle($salle);                          // salle choisie
        $r->setUser($this->getUser());                 // personne connectée
        return $this->formulaire($r, $request);
    }

    #[Route('/reservation/{id}/modifier', name: 'resa_edit')]
    public function modifier(Reservation $r, Request $request): Response
    {
        if ($r->getUser() !== $this->getUser()) {
            throw $this->createAccessDeniedException(); // pas la vôtre : interdit
        }
        return $this->formulaire($r, $request);
    }

    // fonction commune à la création et à la modification
    private function formulaire(Reservation $r, Request $request): Response
    {
        $options = ['widget' => 'single_text', 'input' => 'datetime_immutable'];
        $form = $this->createFormBuilder($r)
            ->add('dateDebut', DateTimeType::class, $options)
            ->add('dateFin', DateTimeType::class, $options)
            ->getForm();
        $form->handleRequest($request);                // lit ce qui a été envoyé

        if ($form->isSubmitted() && $form->isValid()) {
            if ($r->getDateDebut() < new \DateTimeImmutable() || $r->getDateFin() <= $r->getDateDebut()) {
                $form->addError(new FormError('Dates incorrectes.'));
            } elseif (!$this->repo->estLibre($r)) {    // "!" veut dire "non"
                $form->addError(new FormError('Salle déjà prise sur ce créneau.'));
            } else {
                $r->setStatut('en_attente');           // l'admin devra valider
                $this->em->persist($r);                // prépare l'enregistrement
                $this->em->flush();                    // écrit dans la base
                return $this->redirectToRoute('resa_mes');
            }
        }
        return $this->render('reservation/_form.html.twig', ['form' => $form]);
    }

    #[Route('/mes-reservations', name: 'resa_mes')]
    public function mes(): Response
    {
        return $this->render('reservation/mes.html.twig', [
            'reservations' => $this->repo->findBy(['user' => $this->getUser()]),
        ]);
    }

    #[Route('/reservation/{id}/annuler', name: 'resa_annuler', methods: ['POST'])]
    public function annuler(Reservation $r, Request $request): Response
    {
        // le jeton prouve que le clic vient bien de notre site
        if ($r->getUser() === $this->getUser()
            && $this->isCsrfTokenValid('annuler'.$r->getId(), $request->request->get('_token'))) {
            $r->setStatut('annulee');
            $this->em->flush();
        }
        return $this->redirectToRoute('resa_mes');
    }
}
