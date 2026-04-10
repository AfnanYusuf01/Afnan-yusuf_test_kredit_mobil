<?php
/**
 * IMS Finance - Main Router
 */

// Error reporting untuk debugging (matikan di production)
error_reporting(E_ALL);
ini_set('display_errors', 0);

// Auto load semua file
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/models/KreditModel.php';
require_once __DIR__ . '/models/AngsuranModel.php';
require_once __DIR__ . '/models/DendaModel.php';
require_once __DIR__ . '/controllers/KreditController.php';

// Inisialisasi controller
$controller = new KreditController();

// Proses request
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['hitung_soal1'])) {
    $controller->hitungUlang($_POST);
} else {
    $controller->index();
}
?>