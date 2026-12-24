<?php
namespace App\Controller;

use App\Repository\{SalleRepository, EquipementRepository, CritereRepository}; // les 3 outils de recherche
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;             // classe de base
use Symfony\Component\HttpFoundation\{Request, Response};                     // demande reçue et réponse envoyée
use Symfony\Component\Routing\Attribute\Route;                                // pour définir l'adresse

class SalleController extends AbstractController
{
    #[Route('/salles', name: 'salles')]                       // page publique /salles
    public function liste(Request $request, SalleRepository $salles,
        EquipementRepository $equipements, CritereRepository $criteres): Response
    {
        $q = $salles->createQueryBuilder('s')                 // on prépare une recherche ; s = une salle
            ->where('s.capacite >= :cap')                     // condition : capacité minimale
            ->setParameter('cap', $request->query->getInt('capacite')); // valeur lue dans l'adresse (?capacite=10)
        if ($e = $request->query->get('equipement')) {        // un équipement a-t-il été choisi ?
            $q->andWhere(':e MEMBER OF s.equipements')        // alors on garde les salles qui l'ont
              ->setParameter('e', $e);                        // valeur du filtre
        }                                                     // fin du filtre équipement
        if ($c = $request->query->get('critere')) {           // un critère d'ergonomie a-t-il été choisi ?
            $q->andWhere(':c MEMBER OF s.criteresErgonomie')  // alors on garde les salles qui le respectent
              ->setParameter('c', $c);                        // valeur du filtre
        }                                                     // fin du filtre ergonomie
        return $this->render('salle/liste.html.twig', [       // affiche la page Twig
            'salles' => $q->getQuery()->getResult(),          // exécute la recherche et envoie les salles
            'equipements' => $equipements->findAll(),         // tous les équipements (menu déroulant)
            'criteres' => $criteres->findAll(),               // tous les critères (menu déroulant)
        ]);
    }
}
