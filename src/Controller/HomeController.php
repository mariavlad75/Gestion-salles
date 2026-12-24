<?php                                                         // début du code PHP
namespace App\Controller;                                     // "dossier logique" de cette classe

use App\Repository\SalleRepository;                           // pour chercher les salles dans la base
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController; // classe de base des contrôleurs Symfony
use Symfony\Component\HttpFoundation\Response;                // la réponse envoyée au navigateur
use Symfony\Component\Routing\Attribute\Route;                // permet de définir l'adresse d'une page

class HomeController extends AbstractController               // notre contrôleur hérite des outils de base
{
    #[Route('/', name: 'home')]                               // adresse "/" ; nom interne "home"
    public function index(SalleRepository $salles): Response  // Symfony fournit $salles tout seul
    {
        return $this->render('home/index.html.twig', [        // affiche la page Twig d'accueil
            'nbSalles' => $salles->count([]),                 // envoie à la page le nombre de salles
        ]);                                                   // fin des données envoyées
    }
}
