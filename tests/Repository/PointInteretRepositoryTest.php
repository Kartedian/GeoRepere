<?php

namespace App\Tests\Repository;

use App\Entity\PointInteret;
use App\Entity\Utilisateur;
use App\Repository\PointInteretRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;

// Base de test (app_test) chargée avec SQL/Schema.sql.
final class PointInteretRepositoryTest extends KernelTestCase
{
    private EntityManagerInterface $em;
    private PointInteretRepository $repo;
    private \DateTimeImmutable $maintenant;

    protected function setUp(): void
    {
        $this->em = self::getContainer()->get(EntityManagerInterface::class);
        $this->repo = $this->em->getRepository(PointInteret::class);
        $this->maintenant = new \DateTimeImmutable('2026-12-18 12:00');
        $this->em->getConnection()->beginTransaction();
    }

    protected function tearDown(): void
    {
        $this->em->getConnection()->rollBack();
        parent::tearDown();
    }

    private function utilisateur(string $nom): Utilisateur
    {
        $u = (new Utilisateur())->setUsername($nom)->setEmail($nom . '@test.fr')->setTelephone('0600000000')->setPassword('x');
        $this->em->persist($u);
        return $u;
    }

    private function point(Utilisateur $createur, string $nom, string $visibilite, ?string $fin = null): void
    {
        $p = (new PointInteret())->setCreateur($createur)->setNom($nom)->setVisibilite($visibilite)
            ->setLatitude('48.692054')->setLongitude('6.184417');
        if ($fin !== null) {
            $p->setDateDebut(new \DateTimeImmutable($fin . ' -2 hours'))->setDateFin(new \DateTimeImmutable($fin));
        }
        $this->em->persist($p);
    }

    /** @return string[] */
    private function noms(?Utilisateur $u, bool $passes = false): array
    {
        $noms = array_map(fn (PointInteret $p) => $p->getNom(), $this->repo->findVisiblesPour($u, $passes, $this->maintenant));
        sort($noms);
        return $noms;
    }

    public function testRegleDeVisibiliteEtEvenementsPasses(): void
    {
        $alice = $this->utilisateur('alice');
        $bob = $this->utilisateur('bob');
        $this->point($alice, 'alice-prive', PointInteret::PRIVE);
        $this->point($alice, 'alice-partage', PointInteret::PARTAGE);
        $this->point($alice, 'alice-public', PointInteret::PUBLIC);
        $this->point($bob, 'bob-prive', PointInteret::PRIVE);
        $this->point($bob, 'bob-public-passe', PointInteret::PUBLIC, '2026-12-01 20:00');
        $this->point($bob, 'bob-public-futur', PointInteret::PUBLIC, '2026-12-31 20:00');
        $this->em->flush();

        // Visiteur : publics seulement, passés masqués.
        self::assertSame(['alice-public', 'bob-public-futur'], $this->noms(null));
        self::assertSame(['alice-public', 'bob-public-futur', 'bob-public-passe'], $this->noms(null, true));

        // Connecté : ses points (toutes visibilités) + publics des autres, jamais les privés des autres.
        self::assertSame(['alice-partage', 'alice-prive', 'alice-public', 'bob-public-futur'], $this->noms($alice));
        self::assertSame(['alice-public', 'bob-prive', 'bob-public-futur'], $this->noms($bob));
        self::assertSame(['alice-public', 'bob-prive', 'bob-public-futur', 'bob-public-passe'], $this->noms($bob, true));
    }
}
