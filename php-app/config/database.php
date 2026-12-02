<?php
// En XAMPP usa los valores por defecto. En un hosting, define DB_HOST, DB_NAME, DB_USER y DB_PASS.
$host = getenv('DB_HOST') ?: 'localhost';
$nombreBase = getenv('DB_NAME') ?: 'cinenocturno';
$usuarioBase = getenv('DB_USER') ?: 'root';
$contrasenaBase = getenv('DB_PASS') ?: '';

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$nombreBase;charset=utf8mb4",
        $usuarioBase,
        $contrasenaBase,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
         PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]
    );
} catch (PDOException $error) {
    http_response_code(500);
    exit('No se pudo conectar a MySQL. Revisa los datos de conexión e importa la base de datos.');
}