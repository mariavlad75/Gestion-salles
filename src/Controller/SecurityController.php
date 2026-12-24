<?php
namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Authentication\AuthenticationUtils; // aide pour la connexion

class SecurityController extends AbstractController
{
    #[Route(path: '/login', name: 'app_login')]              // page de connexion
    public function login(AuthenticationUtils $authenticationUtils): Response
    {
        $error = $authenticationUtils->getLastAuthenticationError(); // erreur de la dernière tentative (ou rien)
        $lastUsername = $authenticationUtils->getLastUsername();     // dernier e-mail saisi
        return $this->render('security/login.html.twig', [           // affiche la page
            'last_username' => $lastUsername,                        // pour pré-remplir le champ
            'error' => $error,                                       // pour afficher l'erreur
        ]);
    }

    #[Route(path: '/logout', name: 'app_logout')]            // adresse de déconnexion
    public function logout(): void                           // ne fait rien : Symfony intercepte l'adresse
    {
        throw new \LogicException('Cette méthode reste vide : Symfony gère la déconnexion.');
    }
}
