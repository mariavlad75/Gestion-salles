<?php

namespace App\Entity;

use App\Repository\CritereRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: CritereRepository::class)]
class Critere
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]            // une colonne texte de 255 caractères maximum
    private ?string $nom = null;          // le nom du critère (ex : luminosité naturelle)

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNom(): ?string     // lit le nom
    {
        return $this->nom;
    }

    public function setNom(string $nom): static   // modifie le nom
    {
        $this->nom = $nom;

        return $this;
    }

    public function __toString(): string  // texte affiché dans les listes déroulantes
    {
        return (string) $this->nom;
    }
}
