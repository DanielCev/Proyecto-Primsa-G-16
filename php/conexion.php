<?php
// php/conexion.php
// Conexión a MySQL. Los datos van en config.php (no se sube a GitHub).

$archivoConfig = __DIR__ . '/../config.php';
if (!file_exists($archivoConfig)) {
    die('Falta el archivo config.php (copie config.ejemplo.php y complete los datos).');
}
require_once $archivoConfig;

try {
    $conexion = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4", DB_USER, DB_PASS);
    // Que PDO lance excepciones si falla una consulta
    $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Error de conexión a la base de datos."); // sin mostrar detalles
}
