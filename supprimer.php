<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'ADMIN') {
    header('Location: index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_once 'classes/StockManager.php';
    $id = (int)($_POST['id'] ?? 0);
    if ($id > 0) {
        $manager = new StockManager();
        $manager->supprimerProduit($id);
    }
}

header('Location: index.php');
exit;