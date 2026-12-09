<?php
session_start();
require_once 'config/database.php';

if (isset($_SESSION['user'])) {
    header('Location: index.php');
    exit;
}

$pdo = ConnexionBDD::getConnexion();

// Auto-initialisation des comptes de test si absents ou hash invalide
$check = $pdo->prepare("SELECT mot_de_passe FROM utilisateurs WHERE email = 'admin@estock.ma'");
$check->execute();
$adminRow = $check->fetch();

if (!$adminRow || !password_verify('password', $adminRow['mot_de_passe'])) {
    $hash = password_hash('password', PASSWORD_DEFAULT);
    $pdo->exec("DELETE FROM utilisateurs WHERE email IN ('admin@estock.ma', 'stock@estock.ma')");
    $ins = $pdo->prepare("INSERT INTO utilisateurs (nom, prenom, email, mot_de_passe, role) VALUES (?, ?, ?, ?, ?)");
    $ins->execute(['Alami', 'Sara', 'admin@estock.ma', $hash, 'ADMIN']);
    $ins->execute(['Bennani', 'Youssef', 'stock@estock.ma', $hash, 'GESTIONNAIRE']);
}

$erreur = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $mdp = $_POST['mot_de_passe'] ?? '';

    if (empty($email) || empty($mdp)) {
        $erreur = "Veuillez remplir tous les champs.";
    } else {
        $stmt = $pdo->prepare("SELECT * FROM utilisateurs WHERE email = :email");
        $stmt->execute([':email' => $email]);
        $user = $stmt->fetch();

        if ($user && password_verify($mdp, $user['mot_de_passe'])) {
            session_regenerate_id(true);
            $_SESSION['user'] = [
                'id'     => $user['id'],
                'nom'    => $user['nom'],
                'prenom' => $user['prenom'],
                'role'   => $user['role']
            ];
            header('Location: index.php');
            exit;
        } else {
            $erreur = "Email ou mot de passe incorrect.";
        }
    }
}
require_once 'templates/header.php';
?>

<div class="card-form">
    <h2>Connexion - E-Stock Pro</h2>
    <?php if ($erreur): ?>
        <div class="alert-error"><?= e($erreur) ?></div>
    <?php endif; ?>
    <form method="POST">
        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" required value="<?= e($_POST['email'] ?? '') ?>">
        </div>
        <div class="form-group">
            <label>Mot de passe</label>
            <input type="password" name="mot_de_passe" required>
        </div>
        <button type="submit" class="btn btn-primary" style="width:100%;">Se connecter</button>
    </form>
</div>

<?php require_once 'templates/footer.php'; ?>