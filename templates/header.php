<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once __DIR__ . '/../config/database.php';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>E-Stock Pro</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<?php if (isset($_SESSION['user'])): ?>
<nav class="navbar">
    <div><strong>E-Stock Pro</strong></div>
    <div>
        <span>Bonjour, <?= e($_SESSION['user']['prenom']) ?> (<?= e($_SESSION['user']['role']) ?>)</span>
        <a href="index.php">Tableau de bord</a>
        <a href="logout.php" style="color: #f87171;">Déconnexion</a>
    </div>
</nav>
<?php endif; ?>
<div class="container">