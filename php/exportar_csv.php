<?php
// php/exportar_csv.php
// Version "por URL" del CSV, para que Power BI pueda actualizarse solo (Obtener datos >
// Texto o CSV > Vinculo al archivo). Power BI en la nube no puede iniciar sesion en el
// sitio, por eso se protege con un TOKEN secreto en la URL. No compartas esa URL.
//
// Uso:  exportar_csv.php?tipo=completo&token=EL_TOKEN
// tipos: completo | pagos | cursos | profesores | usuarios
// (la versión nueva, con JSON y CSV, está en api/datos.php)

ini_set('display_errors', '0'); // un aviso de PHP dentro del CSV lo corrompe

require_once __DIR__ . '/conexion.php';
require_once __DIR__ . '/csv_consultas.php';

$tokenRecibido = $_GET['token'] ?? '';
if (!tokenValido($tokenRecibido)) {
    http_response_code(403);
    header('Content-Type: text/plain; charset=utf-8');
    exit('Acceso denegado.');
}

$tipo = $_GET['tipo'] ?? 'completo';
if (!isset(csvConsultas()[$tipo])) {
    http_response_code(400);
    header('Content-Type: text/plain; charset=utf-8');
    exit('Tipo no valido. Usa: ' . implode(', ', array_keys(csvConsultas())));
}

enviarCsv($conexion, $tipo, false);
