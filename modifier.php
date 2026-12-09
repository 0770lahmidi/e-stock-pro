<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'ADMIN') {
    header('Location: index.php');
    exit;
}

require_once 'classes/StockManager.php';
$manager = new StockManager();

$id = (int)($_GET['id'] ?? 0);
$produit = $manager->getProduitById($id);
if (!$produit) {
    header('Location: index.php');
    exit;
}

$categories = $manager->getAllCategories();
$erreurs = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $libelle = trim($_POST['libelle'] ?? '');
    $prix = (float)($_POST['prix'] ?? -1);
    $quantite = (int)($_POST['quantite'] ?? -1);
    $seuil = (int)($_POST['seuil_alerte'] ?? 5);
    $catId = !empty($_POST['categorie_id']) ? (int)$_POST['categorie_id'] : null;

    if (empty($libelle)) $erreurs[] = "Le libellé est obligatoire.";
    if ($prix < 0) $erreurs[] = "Le prix doit être positif.";
    if ($quantite < 0) $erreurs[] = "La quantité doit être positive.";

    if (empty($erreurs)) {
        try {
            $produitModifie = new Produit($id, $libelle, $prix, $quantite, $seuil, $catId);
            $manager->modifierProduit($produitModifie);
            header('Location: index.php');
            exit;
        } catch (Exception $e) {
            $erreurs[] = "Erreur : " . $e->getMessage();
        }
    }
}

require_once 'templates/header.php';
?>

<div class="card-form">
    <h2>Modifier le produit #<?= $produit->getId() ?></h2>
    <?php foreach ($erreurs as $err): ?>
        <div class="alert-error"><?= e($err) ?></div>
    <?php endforeach; ?>

    <form method="POST">
        <div class="form-group">
            <label>Libellé</label>
            <input type="text" name="libelle" required value="<?= e($_POST['libelle'] ?? $produit->getLibelle()) ?>">
        </div>
        <div class="form-group">
            <label>Catégorie</label>
            <select name="categorie_id">
                <option value="">-- Aucune --</option>
                <?php foreach ($categories as $cat): ?>
                    <option value="<?= $cat['id'] ?>" <?= ($produit->getCategorieId() == $cat['id']) ? 'selected' : '' ?>>
                        <?= e($cat['libelle']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group">
            <label>Prix (DH)</label>
            <input type="number" step="0.01" min="0" name="prix" required value="<?= e($_POST['prix'] ?? $produit->getPrix()) ?>">
        </div>
        <div class="form-group">
            <label>Quantité</label>
            <input type="number" min="0" name="quantite" required value="<?= e($_POST['quantite'] ?? $produit->getQuantite()) ?>">
        </div>
        <div class="form-group">
            <label>Seuil d'alerte</label>
            <input type="number" min="0" name="seuil_alerte" required value="<?= e($_POST['seuil_alerte'] ?? $produit->getSeuilAlerte()) ?>">
        </div>
        <button type="submit" class="btn btn-warning">Mettre à jour</button>
        <a href="index.php" class="btn" style="background:#64748b;">Annuler</a>
    </form>
</div>

<?php require_once 'templates/footer.php'; ?>