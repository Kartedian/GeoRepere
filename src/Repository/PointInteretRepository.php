<?php

namespace App\Repository;

use App\Entity\PointInteret;
use App\Entity\Utilisateur;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<PointInteret>
 */
class PointInteretRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, PointInteret::class);
    }

    /**
     * Points affichables sur la carte : les publics, plus ceux de l'utilisateur connecté.
     * Les événements terminés sont masqués sauf si $avecPasses.
     *
     * ponytail: règle d'accès écrite ici, sans Voter — limite : non centralisée, les partages ne sont pas pris en compte — revoir si : la fiche d'un point ou le partage (UC11-13) est codé
     *
     * @return PointInteret[]
     */
    public function findVisiblesPour(?Utilisateur $utilisateur, bool $avecPasses, \DateTimeImmutable $maintenant): array
    {
        $qb = $this->createQueryBuilder('p')
            ->where('p.visibilite = :public')
            ->setParameter('public', PointInteret::PUBLIC);

        if ($utilisateur !== null) {
            $qb->orWhere('p.createur = :utilisateur')->setParameter('utilisateur', $utilisateur);
        }

        if (!$avecPasses) {
            $qb->andWhere('(p.dateFin IS NULL OR p.dateFin >= :maintenant)')->setParameter('maintenant', $maintenant);
        }

        return $qb->getQuery()->getResult();
    }
}
