<?php
require_once __DIR__ . '/Personne.php';

class Utilisateur extends Personne {
    private ?int $id;
    private string $motDePasse;
    private string $role;

    public function __construct(?int $id, string $nom, string $prenom, string $email, string $motDePasse, string $role = 'GESTIONNAIRE') {
        parent::__construct($nom, $prenom, $email);
        $this->id = $id;
        $this->motDePasse = $motDePasse;
        $this->role = $role;
    }

    public function getId(): ?int { return $this->id; }
    public function getMotDePasse(): string { return $this->motDePasse; }
    public function getRole(): string { return $this->role; }

    public function setMotDePasse(string $mdp): void {
        $this->motDePasse = password_hash($mdp, PASSWORD_DEFAULT);
    }
    public function setRole(string $role): void { $this->role = $role; }
}