<?php
namespace App\Controller;

use App\Entity\User;
use App\Form\RegistrationFormType;                           // le formulaire d'inscription
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Bundle\SecurityBundle\Security;                  // pour connecter l'utilisateur
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface; // chiffre les mots de passe
use Symfony\Component\Routing\Attribute\Route;

class RegistrationController extends AbstractController
{
    #[Route('/register', name: 'app_register')]              // page d'inscription
    public function register(Request $request, UserPasswordHasherInterface $userPasswordHasher,
        Security $security, EntityManagerInterface $entityManager): Response
    {
        $user = new User();                                  // nouvel utilisateur vide
        $form = $this->createForm(RegistrationFormType::class, $user); // formulaire lié à cet utilisateur
        $form->handleRequest($request);                      // lit ce qui a été envoyé

        if ($form->isSubmitted() && $form->isValid()) {      // envoyé et correct ?
            /** @var string $plainPassword */
            $plainPassword = $form->get('plainPassword')->getData(); // mot de passe saisi en clair
            $user->setPassword($userPasswordHasher->hashPassword($user, $plainPassword)); // on le chiffre
            $entityManager->persist($user);                  // prépare l'enregistrement
            $entityManager->flush();                         // écrit dans la base
            return $security->login($user, 'form_login', 'main'); // connecte l'utilisateur tout de suite
        }

        return $this->render('registration/register.html.twig', [ // sinon on (ré)affiche le formulaire
            'registrationForm' => $form,
        ]);
    }
}
