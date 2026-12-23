<?php

namespace App\Controller;

use App\Repository\{SalleRepository, EquipementRepository, CritereRepository};
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\{Request, Response};
use Symfony\Component\Routing\Attribute\Route;

class SalleController extends AbstractController
{
    #[Route('/salles', name: 'salles')]               // page publique
    public function liste(
        Request $request,
        SalleRepository $salles,
        EquipementRepository $equipements,
        CritereRepository $criteres
    ): Response {
        $q = $salles->createQueryBuilder('s')         // s = les salles
            ->where('s.capacite >= :cap')             // capacité minimale
            ->setParameter('cap', $request->query->getInt('capacite'));
        if ($e = $request->query->get('equipement')) { // filtre choisi ?
            $q->andWhere(':e MEMBER OF s.equipements')->setParameter('e', $e);
        }
        if ($c = $request->query->get('critere')) {
            $q->andWhere(':c MEMBER OF s.criteres')->setParameter('c', $c);
        }
        return $this->render('salle/liste.html.twig', [ // envoie à la page
            'salles' => $q->getQuery()->getResult(),
            'equipements' => $equipements->findAll(),
            'criteres' => $criteres->findAll(),
        ]);
    }
}
