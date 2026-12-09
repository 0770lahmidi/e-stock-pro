<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/Produit.php';

class StockManager {
    private PDO $pdo;

    public function __construct() {
        $this->pdo = ConnexionBDD::getConnexion();
    }

    public function getAllCategories(): array {
        return $this->pdo->query("SELECT * FROM categories ORDER BY libelle")->fetchAll();
    }

    public function getAllProduits(?int $categorieId = null, ?string $recherche = null): array {
        $sql = "SELECT p.*, c.libelle AS categorie_nom 
                FROM produits p 
                LEFT JOIN categories c ON p.categorie_id = c.id 
                WHERE 1=1";
        $params = [];

        if (!empty($categorieId)) {
            $sql .= " AND p.categorie_id = :cat_id";
            $params[':cat_id'] = $categorieId;
        }
        if (!empty($recherche)) {
            $sql .= " AND p.libelle LIKE :recherche";
            $params[':recherche'] = '%' . $recherche . '%';
        }

        $sql .= " ORDER BY p.id DESC";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);

        $produits = [];
        while ($row = $stmt->fetch()) {
            $produits[] = new Produit(
                $row['id'], $row['libelle'], (float)$row['prix'],
                (int)$row['quantite'], (int)$row['seuil_alerte'],
                $row['categorie_id'], $row['categorie_nom']
            );
        }
        return $produits;
    }

    public function getProduitById(int $id): ?Produit {
        $stmt = $this->pdo->prepare("SELECT p.*, c.libelle AS categorie_nom FROM produits p LEFT JOIN categories c ON p.categorie_id = c.id WHERE p.id = :id");
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();

        if (!$row) return null;

        return new Produit(
            $row['id'], $row['libelle'], (float)$row['prix'],
            (int)$row['quantite'], (int)$row['seuil_alerte'],
            $row['categorie_id'], $row['categorie_nom']
        );
    }

    public function getStatistiques(): array {
        $sql = "SELECT 
                    COALESCE(SUM(prix * quantite), 0) AS valeur_totale,
                    COUNT(*) AS nb_references,
                    SUM(CASE WHEN quantite <= seuil_alerte THEN 1 ELSE 0 END) AS nb_alertes
                FROM produits";
        $res = $this->pdo->query($sql)->fetch();
        return [
            'valeur_totale' => (float)$res['valeur_totale'],
            'nb_references' => (int)$res['nb_references'],
            'nb_alertes'    => (int)($res['nb_alertes'] ?? 0)
        ];
    }

    public function ajouterProduit(Produit $p): bool {
        $sql = "INSERT INTO produits (libelle, prix, quantite, seuil_alerte, categorie_id) 
                VALUES (:libelle, :prix, :quantite, :seuil, :cat_id)";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([
            ':libelle'  => $p->getLibelle(),
            ':prix'     => $p->getPrix(),
            ':quantite' => $p->getQuantite(),
            ':seuil'    => $p->getSeuilAlerte(),
            ':cat_id'   => $p->getCategorieId()
        ]);
    }

    public function modifierProduit(Produit $p): bool {
        $sql = "UPDATE produits 
                SET libelle = :libelle, prix = :prix, quantite = :quantite, seuil_alerte = :seuil, categorie_id = :cat_id 
                WHERE id = :id";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([
            ':libelle'  => $p->getLibelle(),
            ':prix'     => $p->getPrix(),
            ':quantite' => $p->getQuantite(),
            ':seuil'    => $p->getSeuilAlerte(),
            ':cat_id'   => $p->getCategorieId(),
            ':id'       => $p->getId()
        ]);
    }

    public function modifierQuantite(int $idProduit, int $delta): bool {
        // GREATEST(0, ...) katmna3 l'quantité twelli négative
        $sql = "UPDATE produits SET quantite = GREATEST(0, quantite + :delta) WHERE id = :id";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([':delta' => $delta, ':id' => $idProduit]);
    }

    public function supprimerProduit(int $idProduit): bool {
        $stmt = $this->pdo->prepare("DELETE FROM produits WHERE id = :id");
        return $stmt->execute([':id' => $idProduit]);
    }

    public function exporterStockCSV(string $filename): void {
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');

        $output = fopen('php://output', 'w');
        // En-têtes demandés dans le PDF
        fputcsv($output, ['ID', 'Libelle', 'Prix', 'Quantite', 'Statut', 'Categorie'], ';');

        $produits = $this->getAllProduits();
        foreach ($produits as $p) {
            $statut = $p->estEnAlerte() ? 'ALERTE STOCK' : 'EN STOCK';
            fputcsv($output, [
                $p->getId(),
                $p->getLibelle(),
                $p->getPrix(),
                $p->getQuantite(),
                $statut,
                $p->getCategorieNom() ?? 'Aucune'
            ], ';');
        }
        fclose($output);
        exit;
    }
}