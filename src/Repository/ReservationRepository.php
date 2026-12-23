<?php

namespace App\Repository;

use App\Entity\Reservation;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Reservation>
 */
class ReservationRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Reservation::class);
    }

    // Répond vrai si aucune autre réservation ne chevauche ce créneau
    public function estLibre(Reservation $r): bool
    {
        $q = $this->createQueryBuilder('r')
            ->select('COUNT(r.id)')                          // on compte les conflits
            ->where('r.salle = :salle')                      // même salle
            ->andWhere('r.statut != :annulee')               // on ignore les annulées
            ->andWhere('r.dateDebut < :fin AND r.dateFin > :debut') // horaires qui se croisent
            ->setParameter('salle', $r->getSalle())
            ->setParameter('annulee', 'annulee')
            ->setParameter('debut', $r->getDateDebut())
            ->setParameter('fin', $r->getDateFin());
        if ($r->getId()) {                                   // modification : on s'ignore soi-même
            $q->andWhere('r.id != :id')->setParameter('id', $r->getId());
        }
        return $q->getQuery()->getSingleScalarResult() == 0; // 0 conflit = libre
    }
}
