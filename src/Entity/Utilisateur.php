<?php

namespace App\Entity;

use DateTimeImmutable;

class Utilisateur
{
    private string $id_utilisateur;
    private string $nom;
    private string $prenom;
    private string $username;
    private string $password_hash;
    private string $email;
    private string $telephone;
    private string $role;
    private DateTimeImmutable $date_creation;

    public function __construct(string $id_utilisateur, string $nom, string $prenom, string $username, string $password_hash, string $email, string $telephone, string $role, DateTimeImmutable $date_creation)
    {
        $this->id_utilisateur = $id_utilisateur;
        $this->nom = $nom;
        $this->prenom = $prenom;
        $this->username = $username;
        $this->password_hash = $password_hash;
        $this->email = $email;
        $this->telephone = $telephone;
        $this->role = $role;
        $this->date_creation = $date_creation;
    }

    public function getIdUtilisateur(): string
    {
        return $this->id_utilisateur;
    }

    public function getNom(): string
    {
        return $this->nom;
    }

    public function getPrenom(): string
    {
        return $this->prenom;
    }

    public function getUsername(): string
    {
        return $this->username;
    }

    public function getPasswordHash(): string
    {
        return $this->password_hash;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function getTelephone(): string
    {
        return $this->telephone;
    }

    public function getRole(): string
    {
        return $this->role;
    }

    public function getDateCreation(): DateTimeImmutable
    {
        return $this->date_creation;
    }
}