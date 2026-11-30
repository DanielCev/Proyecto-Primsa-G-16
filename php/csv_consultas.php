<?php
// php/csv_consultas.php
// Consultas y funcion de envio compartidas por:
//   - admin/datos.php        (boton de descarga para el administrador, usa sesion)
//   - php/exportar_csv.php   (URL con token, para que Power BI pueda actualizarse solo)
// Por privacidad NUNCA se exportan contrasenas, cedulas ni correos.

// Token secreto de la URL para Power BI. Se define en config.php (API_TOKEN).
// Si lo cambias, vuelve a copiar la URL desde admin/datos.php en Power BI.
define('TOKEN_EXPORTACION', defined('API_TOKEN') ? API_TOKEN : '');

// true solo si hay token configurado y el recibido coincide
function tokenValido($recibido): bool
{
    return TOKEN_EXPORTACION !== '' && hash_equals(TOKEN_EXPORTACION, (string) $recibido);
}

// Arma la URL completa del endpoint api/datos.php (dominio y protocolo reales del sitio)
function urlExportacion(string $tipo, string $formato = 'csv'): string
{
    $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');
    $esquema = $https ? 'https' : 'http';
    $carpetaRaiz = rtrim(str_replace('\\', '/', dirname(dirname($_SERVER['SCRIPT_NAME'] ?? ''))), '/');
    return $esquema . '://' . ($_SERVER['HTTP_HOST'] ?? 'localhost') . $carpetaRaiz
        . '/api/datos.php?tipo=' . urlencode($tipo) . '&formato=' . urlencode($formato) . '&token=' . TOKEN_EXPORTACION;
}

// Los encabezados ya salen con nombres legibles para que en Power BI las columnas
// queden listas para usar. Todas las tablas tienen todas sus celdas llenas.
function csvConsultas(): array
{
    return [
        // Una fila por inscripcion, solo estudiantes realmente inscritos (sin filas vacias).
        'completo' => "SELECT i.id AS `ID Inscripción`, u.id AS `ID Estudiante`,
                CONCAT(u.nombres, ' ', u.apellidos) AS `Estudiante`,
                i.curso AS `Curso`, i.horario AS `Horario`, i.especialidad AS `Especialidad`,
                COALESCE(p.nombre, 'Sin asignar') AS `Profesor`,
                p.cupo_maximo AS `Cupo Máximo`,
                p.fecha_inicio AS `Fecha Inicio`, p.fecha_fin AS `Fecha Fin`,
                DATE(i.fecha_inscripcion) AS `Fecha Inscripción`
            FROM inscripciones i
            JOIN usuarios u ON u.id = i.usuario_id
            LEFT JOIN profesores p ON p.id = i.profesor_id
            ORDER BY i.id",

        // Una fila por cuota mensual. Solo ID de estudiante (sin nombre, cédula ni correo).
        'pagos' => "SELECT pg.id AS `ID Pago`, i.id AS `ID Inscripción`, i.usuario_id AS `ID Estudiante`,
                i.curso AS `Curso`, i.horario AS `Horario`, COALESCE(p.nombre, 'Sin asignar') AS `Profesor`,
                pg.numero_cuota AS `Cuota`, pg.monto AS `Monto`, pg.estado AS `Estado de Pago`,
                COALESCE(pg.metodo_pago, 'Sin pago') AS `Método de Pago`,
                pg.fecha_vencimiento AS `Fecha Vencimiento`, DATE(pg.fecha_pago) AS `Fecha Pago`
            FROM pagos pg
            JOIN inscripciones i ON i.id = pg.inscripcion_id
            LEFT JOIN profesores p ON p.id = i.profesor_id
            ORDER BY pg.id",

        'cursos' => "SELECT id AS `ID Curso`, nombre AS `Curso`, categoria AS `Categoría`,
                COALESCE(descripcion, 'Sin descripción') AS `Descripción`,
                IF(activo = 1, 'Activo', 'Inactivo') AS `Estado`,
                DATE(fecha_creacion) AS `Fecha Creación`
            FROM cursos_catalogo ORDER BY categoria, nombre",

        'profesores' => "SELECT p.id AS `ID Profesor`, p.nombre AS `Profesor`, p.curso AS `Curso`,
                p.cupo_maximo AS `Cupo Máximo`,
                (SELECT COUNT(*) FROM inscripciones i WHERE i.profesor_id = p.id) AS `Inscritos`,
                p.cupo_maximo - (SELECT COUNT(*) FROM inscripciones i WHERE i.profesor_id = p.id) AS `Cupos Disponibles`,
                p.fecha_inicio AS `Fecha Inicio`, p.fecha_fin AS `Fecha Fin`
            FROM profesores p ORDER BY p.curso, p.nombre",

        'usuarios' => "SELECT id AS `ID Usuario`, nombres AS `Nombres`, apellidos AS `Apellidos`,
                IF(rol = 'admin', 'Administrador', 'Estudiante') AS `Rol`,
                DATE(fecha_registro) AS `Fecha Registro`
            FROM usuarios ORDER BY id",
    ];
}

// Convierte los codigos guardados en la base ("pan_comun", "matutino") a texto legible.
function csvEtiqueta(string $columna, $valor)
{
    if ($valor === null || $valor === '') {
        return $valor;
    }
    $mapas = [
        'Horario' => [
            'matutino' => 'Matutino', 'vespertino' => 'Vespertino',
            'intensivo' => 'Sábados Intensivo', 'sabados' => 'Sábados Intensivo',
        ],
        'Especialidad' => [
            'pan_comun' => 'Panadería Comercial', 'pasteleria' => 'Pastelería y Decoración',
            'reposteria' => 'Repostería Tradicional', 'estetica' => 'Estética Facial y Corporal',
            'estilismo' => 'Estilismo y Corte de Cabello', 'unas' => 'Manicure y Pedicure Avanzado',
            'farmacologia' => 'Farmacología Básica y Dispensación',
            'inventario' => 'Gestión de Inventario Farmacéutico',
        ],
        'Estado de Pago' => ['pagado' => 'Pagado', 'pendiente' => 'Pendiente'],
        'Método de Pago' => ['efectivo' => 'Efectivo', 'transferencia' => 'Transferencia', 'tarjeta' => 'Tarjeta'],
    ];
    // Nombres: quita espacios de mas (p. ej. "Cevallos  Ladines" guardado con doble espacio)
    if (in_array($columna, ['Estudiante', 'Profesor', 'Nombres', 'Apellidos'], true)) {
        return trim(preg_replace('/\s+/u', ' ', (string) $valor));
    }
    if (!isset($mapas[$columna])) {
        return $valor;
    }
    $clave = strtolower(trim((string) $valor));
    // Si no esta en el mapa (valor escrito a mano por el admin), se deja legible igualmente
    return $mapas[$columna][$clave] ?? ucfirst(str_replace('_', ' ', (string) $valor));
}

// Ejecuta la consulta del tipo pedido y devuelve las filas con las etiquetas legibles
function filasConsulta(PDO $conexion, string $tipo): array
{
    $filas = $conexion->query(csvConsultas()[$tipo])->fetchAll(PDO::FETCH_ASSOC);
    foreach ($filas as &$fila) {
        foreach ($fila as $columna => $valor) {
            $fila[$columna] = csvEtiqueta($columna, $valor);
        }
    }
    unset($fila);
    return $filas;
}

// Apaga avisos de PHP y limpia la salida previa (un aviso dentro del archivo lo corrompe)
function prepararSalida(): void
{
    ini_set('display_errors', '0');
    while (ob_get_level() > 0) {
        ob_end_clean();
    }
}

// Envia el CSV al navegador. $descargar = true fuerza la descarga del archivo.
function enviarCsv(PDO $conexion, string $tipo, bool $descargar = false): void
{
    prepararSalida();
    $filas = filasConsulta($conexion, $tipo);
    $nombreArchivo = $descargar ? 'prisma_' . $tipo . '_' . date('Y-m-d') . '.csv' : $tipo . '.csv';

    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: ' . ($descargar ? 'attachment' : 'inline') . '; filename="' . $nombreArchivo . '"');
    header('Cache-Control: no-store');

    $salida = fopen('php://output', 'w');
    fwrite($salida, "\xEF\xBB\xBF"); // BOM UTF-8 para que las tildes se vean bien en Excel/Power BI

    if (!empty($filas)) {
        // El parametro $escape se indica de forma explicita (PHP 8.4 avisa si falta)
        fputcsv($salida, array_keys($filas[0]), ',', '"', '\\');
        foreach ($filas as $fila) {
            fputcsv($salida, $fila, ',', '"', '\\');
        }
    } else {
        fputcsv($salida, ['Sin datos'], ',', '"', '\\');
    }
    fclose($salida);
}

// Envia los mismos datos en JSON: {"tipo": ..., "total": N, "datos": [ ... ]}
function enviarJson(PDO $conexion, string $tipo): void
{
    prepararSalida();
    $filas = filasConsulta($conexion, $tipo);
    header('Content-Type: application/json; charset=utf-8');
    header('Cache-Control: no-store');
    echo json_encode(['tipo' => $tipo, 'total' => count($filas), 'datos' => $filas],
        JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
}
