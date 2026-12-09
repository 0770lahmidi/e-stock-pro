<?php
class Produit {
    private ?int $id;
    private string $libelle;
    private float $prix;
    private int $quantite;
    private int $seuilAlerte;
    private ?int $categorieId;
    private ?string $categorieNom;

    public function __construct(?int $id, string $libelle, float $prix, int $quantite, int $seuilAlerte, ?int $categorieId, ?string $categorieNom = null) {
        $this->id = $id;
        $this->libelle = $libelle;
        $this->setPrix($prix);
        $this->setQuantite($quantite);
        $this->seuilAlerte = max(0, $seuilAlerte);
        $this->categorieId = $categorieId;
        $this->categorieNom = $categorieNom;
    }

    public function getId(): ?int { return $this->id; }
    public function getLibelle(): string { return $this->libelle; }
    public function getPrix(): float { return $this->prix; }
    public function getQuantite(): int { return $this->quantite; }
    public function getSeuilAlerte(): int { return $this->seuilAlerte; }
    public function getCategorieId(): ?int { return $this->categorieId; }
    public function getCategorieNom(): ?string { return $this->categorieNom; }

    public function setPrix(float $prix): void {
        if ($prix < 0) throw new InvalidArgumentException("Le prix doit être positif.");
        $this->prix = $prix;
    }

    public function setQuantite(int $quantite): void {
        if ($quantite < 0) throw new InvalidArgumentException("La quantité doit être positive.");
        $this->quantite = $quantite;
    }

    public function estEnAlerte(): bool {
        return $this->quantite <= $this->seuilAlerte;
    }

    public function __toString(): string {
        return "{$this->libelle} ({$this->quantite} en stock - {$this->prix} DH)";
    }
}