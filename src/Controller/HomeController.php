<?php

namespace App\Controller;

use App\Repository\SalleRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class HomeController extends AbstractController
{
    #[Route('/', name: 'home')]                       // la page d'accueil, adresse "/"
    public function index(SalleRepository $salles): Response
    {
        return $this->render('home/index.html.twig', [
            'nbSalles' => $salles->count([]),         // nombre de salles dans la base
        ]);
    }
}
