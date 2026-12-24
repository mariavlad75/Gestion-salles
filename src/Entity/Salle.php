<?php

namespace App\Entity;

use App\Repository\SalleRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: SalleRepository::class)]
class Salle
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $nom = null;

    #[ORM\Column]
    private ?int $capacite = null;

    /**
     * @var Collection<int, Equipement>
     */
    #[ORM\ManyToMany(targetEntity: Equipement::class)]
    private Collection $equipements;

    /**
     * @var Collection<int, Critere>
     */
    #[ORM\ManyToMany(targetEntity: Critere::class)]
    private Collection $criteresErgonomie;

    #[ORM\OneToMany(targetEntity: Reservation::class, mappedBy: 'salle')]
    private Collection $reservations;   // toutes les réservations de cette salle

    public function __construct()
    {
        $this->equipements = new ArrayCollection();
        $this->criteresErgonomie = new ArrayCollection();
        $this->reservations = new ArrayCollection();
    }


    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNom(): ?string
    {
        return $this->nom;
    }

    public function setNom(string $nom): static
    {
        $this->nom = $nom;

        return $this;
    }

    public function getCapacite(): ?int
    {
        return $this->capacite;
    }

    public function setCapacite(int $capacite): static
    {
        $this->capacite = $capacite;

        return $this;
    }

    /**
     * @return Collection<int, Equipement>
     */
    public function getEquipements(): Collection
    {
        return $this->equipements;
    }

    public function addEquipement(Equipement $equipement): static
    {
        if (!$this->equipements->contains($equipement)) {
            $this->equipements->add($equipement);
        }

        return $this;
    }

    public function removeEquipement(Equipement $equipement): static
    {
        $this->equipements->removeElement($equipement);

        return $this;
    }

    /**
     * @return Collection<int, Critere>
     */
    public function getCriteresErgonomie(): Collection
    {
        return $this->criteresErgonomie;
    }

    public function addCriteresErgonomie(Critere $criteresErgonomie): static
    {
        if (!$this->criteresErgonomie->contains($criteresErgonomie)) {
            $this->criteresErgonomie->add($criteresErgonomie);
        }

        return $this;
    }

    public function removeCriteresErgonomie(Critere $criteresErgonomie): static
    {
        $this->criteresErgonomie->removeElement($criteresErgonomie);

        return $this;
    }

    /**
     * @return Collection<int, Reservation>
     */
    public function getReservations(): Collection   // lit les réservations de la salle
    {
        return $this->reservations;
    }

    public function __toString(): string  // texte affiché dans les listes déroulantes
    {
        return (string) $this->nom;
    }
}
