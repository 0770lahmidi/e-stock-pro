<?php
session_start();
if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit;
}

require_once 'classes/StockManager.php';
$manager = new StockManager();
$manager->exporterStockCSV('inventaire_' . date('Y-m-d') . '.csv');