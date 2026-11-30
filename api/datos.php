<?php
// api/datos.php
// Endpoint de datos (JSON o CSV) protegido con token, para Power BI / Looker Studio.
// Uso: api/datos.php?tipo=pagos&formato=json&token=EL_TOKEN
// tipos: pagos | completo | cursos | profesores | usuarios   formatos: json | csv

ini_set('display_errors', '0'); // un aviso de PHP dentro de la respuesta la corrompe

require_once __DIR__ . '/../php/conexion.php';
require_once __DIR__ . '/../php/csv_consultas.php';

// Responde un error en JSON y termina
function responderError(int $codigo, string $mensaje): void
{
    http_response_code($codigo);
    header('Content-Type: application/json; charset=utf-8');
    exit(json_encode(['error' => $mensaje], JSON_UNESCAPED_UNICODE));
}

// 1) Token obligatorio
if (!tokenValido($_GET['token'] ?? '')) {
    responderError(403, 'Acceso denegado.');
}

// 2) Tipo de datos
$tipo = $_GET['tipo'] ?? 'pagos';
if (!isset(csvConsultas()[$tipo])) {
    responderError(400, 'Tipo no válido. Usa: ' . implode(', ', array_keys(csvConsultas())));
}

// 3) Formato de salida
$formato = strtolower($_GET['formato'] ?? 'json');
if ($formato === 'csv') {
    enviarCsv($conexion, $tipo, false);
} elseif ($formato === 'json') {
    enviarJson($conexion, $tipo);
} else {
    responderError(400, 'Formato no válido. Usa: json o csv.');
}
