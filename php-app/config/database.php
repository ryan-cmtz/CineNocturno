<?php
// Lee variables del servidor o .env en la raíz. En XAMPP usa los valores locales.
$archivoEntorno = dirname(__DIR__, 2) . '/.env';
$valoresEntorno = is_file($archivoEntorno)
    ? parse_ini_file($archivoEntorno, false, INI_SCANNER_RAW)
    : [];
if (!is_array($valoresEntorno)) {
    $valoresEntorno = [];
}

$host = getenv('DB_HOST') ?: ($valoresEntorno['DB_HOST'] ?? 'localhost');
$nombreBase = getenv('DB_NAME') ?: ($valoresEntorno['DB_NAME'] ?? 'cinenocturno');
$usuarioBase = getenv('DB_USER') ?: ($valoresEntorno['DB_USER'] ?? 'root');
$contrasenaBase = getenv('DB_PASS') ?: ($valoresEntorno['DB_PASS'] ?? '');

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
