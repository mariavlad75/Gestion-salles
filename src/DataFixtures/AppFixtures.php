<?php

namespace App\DataFixtures;

use App\Entity\Critere;
use App\Entity\Equipement;
use App\Entity\Reservation;
use App\Entity\Salle;
use App\Entity\User;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class AppFixtures extends Fixture
{
    public function __construct(private UserPasswordHasherInterface $hasher)
    {
    }

    public function load(ObjectManager $manager): void
    {
        // Création des utilisateurs
        $utilisateurs = [
            ['email' => 'admin@salles.fr', 'roles' => ['ROLE_ADMIN'], 'password' => 'admin123'],
            ['email' => 'maria@salles.fr', 'roles' => ['ROLE_USER'], 'password' => 'user123'],
            ['email' => 'karim@salles.fr', 'roles' => ['ROLE_USER'], 'password' => 'user123'],
        ];

        $utilisateursCrees = [];
        foreach ($utilisateurs as $data) {
            $user = new User();
            $user->setEmail($data['email']);
            $user->setRoles($data['roles']);
            $user->setPassword($this->hasher->hashPassword($user, $data['password']));
            $manager->persist($user);
            $utilisateursCrees[$data['email']] = $user;
        }

        // Création des critères d'ergonomie
        $criteres = [
            ['nom' => 'Luminosité naturelle'],
            ['nom' => 'Accessibilité PMR'],
            ['nom' => 'Mobilier ajustable'],
        ];

        $criteresCrees = [];
        foreach ($criteres as $data) {
            $critere = new Critere();
            $critere->setNom($data['nom']);
            $manager->persist($critere);
            $criteresCrees[$data['nom']] = $critere;
        }

        // Création des équipements
        $equipements = [
            ['nom' => 'Vidéoprojecteur', 'type' => 'matériel'],
            ['nom' => 'Tableau blanc', 'type' => 'matériel'],
            ['nom' => 'Visual Studio Code', 'type' => 'logiciel'],
            ['nom' => 'Microsoft Office', 'type' => 'logiciel'],
        ];

        $equipementsCrees = [];
        foreach ($equipements as $data) {
            $equipement = new Equipement();
            $equipement->setNom($data['nom']);
            $equipement->setType($data['type']);
            $manager->persist($equipement);
            $equipementsCrees[$data['nom']] = $equipement;
        }

        // Création des salles
        $salles = [
            ['nom' => 'Salle Einstein', 'capacite' => 12, 'equipements' => ['Vidéoprojecteur', 'Tableau blanc'], 'criteres' => ['Luminosité naturelle', 'Accessibilité PMR']],
            ['nom' => 'Salle Curie', 'capacite' => 30, 'equipements' => ['Visual Studio Code', 'Microsoft Office'], 'criteres' => ['Mobilier ajustable']],
            ['nom' => 'Amphithéâtre Turing', 'capacite' => 100, 'equipements' => ['Vidéoprojecteur'], 'criteres' => ['Accessibilité PMR']],
            ['nom' => 'Salle Pascal', 'capacite' => 6],
        ];

        $sallesCrees = [];
        foreach ($salles as $data) {
            $salle = new Salle();
            $salle->setNom($data['nom']);
            $salle->setCapacite($data['capacite']);

            foreach ($data['equipements'] ?? [] as $nomEquipement) {
                $salle->addEquipement($equipementsCrees[$nomEquipement]);
            }
            foreach ($data['criteres'] ?? [] as $nomCritere) {
                $salle->addCriteresErgonomie($criteresCrees[$nomCritere]);
            }

            $manager->persist($salle);
            $sallesCrees[$data['nom']] = $salle;
        }

        // Création des réservations
        $reservations = [
            ['debut' => '+10 days 09:00', 'fin' => '+10 days 11:00', 'statut' => 'confirmée', 'salle' => 'Salle Einstein', 'user' => 'maria@salles.fr'],
            ['debut' => '+3 days 14:00', 'fin' => '+3 days 16:00', 'statut' => 'en attente', 'salle' => 'Salle Curie', 'user' => 'karim@salles.fr'],
            ['debut' => '+15 days 10:00', 'fin' => '+15 days 12:00', 'statut' => 'en attente', 'salle' => 'Amphithéâtre Turing', 'user' => 'maria@salles.fr'],
            ['debut' => '+7 days 13:00', 'fin' => '+7 days 15:00', 'statut' => 'annulée', 'salle' => 'Salle Pascal', 'user' => 'karim@salles.fr'],
        ];

        foreach ($reservations as $data) {
            $reservation = new Reservation();
            $reservation->setDateDebut(new \DateTimeImmutable($data['debut']));
            $reservation->setDateFin(new \DateTimeImmutable($data['fin']));
            $reservation->setStatut($data['statut']);
            $reservation->setSalle($sallesCrees[$data['salle']]);
            $reservation->setUser($utilisateursCrees[$data['user']]);
            $manager->persist($reservation);
        }

        $manager->flush();
    }
}