<?php
require __DIR__ . '/includes/funciones.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !hash_equals($_SESSION['token'] ?? '', $_POST['token'] ?? '')) {
    http_response_code(403);
    exit('Solicitud no válida.');
}

$_SESSION = [];
session_destroy();
header('Location: login.php');
exit;