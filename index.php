<?php
session_start();
if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit;
}

require_once 'classes/StockManager.php';
$manager = new StockManager();

// Traitement rapide + / - quantité (PRG)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action_qte'])) {
    $id = (int)($_POST['id'] ?? 0);
    $delta = ($_POST['action_qte'] === 'plus') ? 1 : -1;
    if ($id > 0) {
        $manager->modifierQuantite($id, $delta);
    }
    header('Location: index.php');
    exit;
}

$catId = !empty($_GET['categorie']) ? (int)$_GET['categorie'] : null;
$recherche = trim($_GET['recherche'] ?? '');

$stats = $manager->getStatistiques();
$categories = $manager->getAllCategories();
$produits = $manager->getAllProduits($catId, $recherche);
$isAdmin = ($_SESSION['user']['role'] === 'ADMIN');

require_once 'templates/header.php';
?>

<!-- Cartes KPI -->
<div class="kpi-grid">
    <div class="kpi-card success">
        <h3>Valeur Totale du Stock</h3>
        <p><?= number_format($stats['valeur_totale'], 2, ',', ' ') ?> DH</p>
    </div>
    <div class="kpi-card">
        <h3>Total Références</h3>
        <p><?= $stats['nb_references'] ?></p>
    </div>
    <div class="kpi-card danger">
        <h3>Alertes Critiques</h3>
        <p><?= $stats['nb_alertes'] ?></p>
    </div>
</div>

<!-- Barre de recherche & Boutons -->
<div class="toolbar">
    <form method="GET">
        <input type="text" name="recherche" placeholder="Rechercher un produit..." value="<?= e($recherche) ?>">
        <select name="categorie">
            <option value="">-- Toutes les catégories --</option>
            <?php foreach ($categories as $cat): ?>
                <option value="<?= $cat['id'] ?>" <?= ($catId === (int)$cat['id']) ? 'selected' : '' ?>>
                    <?= e($cat['libelle']) ?>
                </option>
            <?php endforeach; ?>
        </select>
        <button type="submit" class="btn btn-primary">Filtrer</button>
        <a href="index.php" class="btn" style="background:#64748b;">Reset</a>
    </form>

    <div>
        <a href="export.php" class="btn btn-success">📥 Exporter CSV</a>
        <?php if ($isAdmin): ?>
            <a href="ajouter.php" class="btn btn-primary">+ Ajouter un produit</a>
        <?php endif; ?>
    </div>
</div>

<!-- Tableau Catalogue -->
<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Libellé</th>
            <th>Catégorie</th>
            <th>Prix (DH)</th>
            <th>Quantité</th>
            <th>Seuil Alerte</th>
            <?php if ($isAdmin): ?><th>Actions</th><?php endif; ?>
        </tr>
    </thead>
    <tbody>
        <?php if (empty($produits)): ?>
            <tr><td colspan="7" style="text-align:center;">Aucun produit trouvé.</td></tr>
        <?php else: ?>
            <?php foreach ($produits as $p): ?>
                <tr class="<?= $p->estEnAlerte() ? 'alerte' : '' ?>">
                    <td><?= $p->getId() ?></td>
                    <td><strong><?= e($p->getLibelle()) ?></strong></td>
                    <td><?= e($p->getCategorieNom() ?? 'Non classé') ?></td>
                    <td><?= number_format($p->getPrix(), 2) ?></td>
                    <td>
                        <form method="POST" style="display:inline;">
                            <input type="hidden" name="id" value="<?= $p->getId() ?>">
                            <button type="submit" name="action_qte" value="moins" class="btn btn-warning btn-sm">-</button>
                            <strong style="margin: 0 8px;"><?= $p->getQuantite() ?></strong>
                            <button type="submit" name="action_qte" value="plus" class="btn btn-success btn-sm">+</button>
                        </form>
                    </td>
                    <td><?= $p->getSeuilAlerte() ?></td>
                    <?php if ($isAdmin): ?>
                    <td>
                        <a href="modifier.php?id=<?= $p->getId() ?>" class="btn btn-warning btn-sm">Modifier</a>
                        <form method="POST" action="supprimer.php" style="display:inline;" onsubmit="return confirm('Supprimer ce produit ?');">
                            <input type="hidden" name="id" value="<?= $p->getId() ?>">
                            <button type="submit" class="btn btn-danger btn-sm">Supprimer</button>
                        </form>
                    </td>
                    <?php endif; ?>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </tbody>
</table>

<?php require_once 'templates/footer.php'; ?>