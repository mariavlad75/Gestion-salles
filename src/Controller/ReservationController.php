<?php
namespace App\Controller;

use App\Entity\{Reservation, Salle};                          // les données manipulées
use App\Repository\ReservationRepository;                     // recherche dans les réservations
use Doctrine\ORM\EntityManagerInterface;                      // outil qui écrit dans la base
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Form\Extension\Core\Type\DateTimeType;  // champ date + heure
use Symfony\Component\Form\FormError;                         // pour afficher un message d'erreur
use Symfony\Component\HttpFoundation\{Request, Response};
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;      // pour réserver l'accès à certains rôles

#[IsGranted('ROLE_USER')]                                     // toutes les pages ci-dessous : connexion obligatoire
class ReservationController extends AbstractController
{
    public function __construct(                              // exécuté à la création du contrôleur
        private EntityManagerInterface $em,                   // outil d'écriture, gardé pour plus tard
        private ReservationRepository $repo                   // outil de recherche, gardé pour plus tard
    ) {}                                                      // rien d'autre à faire

    #[Route('/reservation/nouvelle/{id}', name: 'resa_new')]  // {id} = numéro de la salle dans l'adresse
    public function nouvelle(Salle $salle, Request $request): Response // Symfony retrouve la salle grâce à l'id
    {
        $r = new Reservation();                               // réservation vide
        $r->setSalle($salle);                                 // on y met la salle choisie
        $r->setUser($this->getUser());                        // et la personne connectée
        return $this->formulaire($r, $request);               // on affiche le formulaire
    }

    #[Route('/reservation/{id}/modifier', name: 'resa_edit')] // modifier la réservation numéro {id}
    public function modifier(Reservation $r, Request $request): Response
    {
        if ($r->getUser() !== $this->getUser()) {             // la réservation n'est pas la mienne ?
            throw $this->createAccessDeniedException();       // alors accès interdit (erreur 403)
        }
        return $this->formulaire($r, $request);               // sinon on affiche le formulaire
    }

    private function formulaire(Reservation $r, Request $request): Response // commun à création et modification
    {
        $options = ['widget' => 'single_text', 'input' => 'datetime_immutable']; // un seul champ date-heure
        $form = $this->createFormBuilder($r)                  // construit un formulaire lié à la réservation
            ->add('dateDebut', DateTimeType::class, $options) // champ "début"
            ->add('dateFin', DateTimeType::class, $options)   // champ "fin"
            ->getForm();                                      // formulaire prêt
        $form->handleRequest($request);                       // lit ce que l'utilisateur a envoyé

        if ($form->isSubmitted() && $form->isValid()) {       // formulaire envoyé et correct ?
            if ($r->getDateDebut() < new \DateTimeImmutable() // début dans le passé ?
                || $r->getDateFin() <= $r->getDateDebut()) {  // ou fin avant le début ?
                $form->addError(new FormError('Dates incorrectes.')); // message d'erreur
            } elseif (!$this->repo->estLibre($r)) {           // "!" = non ; le créneau est-il pris ?
                $form->addError(new FormError('Salle déjà prise sur ce créneau.')); // message d'erreur
            } else {                                          // tout est bon
                $r->setStatut('en_attente');                  // l'admin devra valider
                $this->em->persist($r);                       // prépare l'enregistrement
                $this->em->flush();                           // écrit dans la base
                return $this->redirectToRoute('resa_mes');    // va sur "Mes réservations"
            }
        }
        return $this->render('reservation/_form.html.twig', ['form' => $form]); // affiche le formulaire (page _form de votre binôme)
    }

    #[Route('/mes-reservations', name: 'resa_mes')]           // page "Mes réservations"
    public function mes(): Response
    {
        return $this->render('reservation/mes.html.twig', [
            'reservations' => $this->repo->findBy(['user' => $this->getUser()]), // seulement les miennes
        ]);
    }

    #[Route('/reservation/{id}/annuler', name: 'resa_annuler', methods: ['POST'])] // POST = envoi de formulaire
    public function annuler(Reservation $r, Request $request): Response
    {
        if ($r->getUser() === $this->getUser()               // c'est bien ma réservation
            && $this->isCsrfTokenValid('annuler'.$r->getId(), // et le jeton de sécurité est valide
                $request->request->get('_token'))) {          // (il prouve que le clic vient de notre site)
            $r->setStatut('annulee');                         // on marque comme annulée
            $this->em->flush();                               // on enregistre
        }
        return $this->redirectToRoute('resa_mes');            // retour à la liste
    }
}
