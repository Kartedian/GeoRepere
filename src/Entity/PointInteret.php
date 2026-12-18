<?php

namespace App\Entity;

use App\Repository\PointInteretRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

// Calée sur la table point_interet de SQL/Schema.sql. La catégorie (id_categorie) n'est pas encore mappée.
#[ORM\Entity(repositoryClass: PointInteretRepository::class)]
#[ORM\Table(name: 'point_interet')]
class PointInteret
{
    public const PRIVE = 'prive';
    public const PARTAGE = 'partage';
    public const PUBLIC = 'public';

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(name: 'id_poi')]
    private ?int $id = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(name: 'id_createur', referencedColumnName: 'id_utilisateur', nullable: false, onDelete: 'CASCADE')]
    private ?Utilisateur $createur = null;

    #[ORM\Column(length: 150)]
    private string $nom;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $descriptif = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $adresse = null;

    #[ORM\Column(type: Types::DATETIME_IMMUTABLE, nullable: true)]
    private ?\DateTimeImmutable $dateCreation;

    #[ORM\Column(type: Types::DECIMAL, precision: 9, scale: 6)]
    private string $longitude;

    #[ORM\Column(type: Types::DECIMAL, precision: 9, scale: 6)]
    private string $latitude;

    #[ORM\Column(type: Types::DATETIME_IMMUTABLE, nullable: true)]
    private ?\DateTimeImmutable $dateDebut = null;

    #[ORM\Column(type: Types::DATETIME_IMMUTABLE, nullable: true)]
    private ?\DateTimeImmutable $dateFin = null;

    #[ORM\Column(length: 10, options: ['default' => self::PRIVE])]
    private string $visibilite = self::PRIVE;

    public function __construct()
    {
        $this->dateCreation = new \DateTimeImmutable();
    }

    public function getId(): ?int { return $this->id; }

    public function getCreateur(): ?Utilisateur { return $this->createur; }
    public function setCreateur(Utilisateur $createur): static { $this->createur = $createur; return $this; }

    public function getNom(): string { return $this->nom; }
    public function setNom(string $nom): static { $this->nom = $nom; return $this; }

    public function getDescriptif(): ?string { return $this->descriptif; }
    public function setDescriptif(?string $descriptif): static { $this->descriptif = $descriptif; return $this; }

    public function getAdresse(): ?string { return $this->adresse; }
    public function setAdresse(?string $adresse): static { $this->adresse = $adresse; return $this; }

    public function getDateCreation(): ?\DateTimeImmutable { return $this->dateCreation; }

    public function getLongitude(): string { return $this->longitude; }
    public function setLongitude(string $longitude): static { $this->longitude = $longitude; return $this; }

    public function getLatitude(): string { return $this->latitude; }
    public function setLatitude(string $latitude): static { $this->latitude = $latitude; return $this; }

    public function getDateDebut(): ?\DateTimeImmutable { return $this->dateDebut; }
    public function setDateDebut(?\DateTimeImmutable $dateDebut): static { $this->dateDebut = $dateDebut; return $this; }

    public function getDateFin(): ?\DateTimeImmutable { return $this->dateFin; }
    public function setDateFin(?\DateTimeImmutable $dateFin): static { $this->dateFin = $dateFin; return $this; }

    public function getVisibilite(): string { return $this->visibilite; }
    public function setVisibilite(string $visibilite): static
    {
        if (!in_array($visibilite, [self::PRIVE, self::PARTAGE, self::PUBLIC], true)) {
            throw new \InvalidArgumentException('Visibilité inconnue : ' . $visibilite);
        }
        $this->visibilite = $visibilite;
        return $this;
    }
}
