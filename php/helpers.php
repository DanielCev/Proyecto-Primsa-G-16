<?php
// php/helpers.php
// Funciones reutilizables por varias vistas del proyecto

// Convierte una fecha tipo "2026-08-22" a "22 de agosto de 2026"
function formatFechaEs($fechaStr) {
    if (empty($fechaStr)) {
        return 'Por definir';
    }
    
    $meses = [
        1 => 'enero', 2 => 'febrero', 3 => 'marzo', 4 => 'abril',
        5 => 'mayo', 6 => 'junio', 7 => 'julio', 8 => 'agosto',
        9 => 'septiembre', 10 => 'octubre', 11 => 'noviembre', 12 => 'diciembre'
    ];
    
    $ts = strtotime($fechaStr);
    if ($ts === false) {
        return 'Por definir';
    }
    return (int) date('j', $ts) . ' de ' . $meses[(int) date('n', $ts)] . ' de ' . date('Y', $ts);
}


// Devuelve true si la fecha de fin ya pasó (curso finalizado)
function cursoFinalizado($fechaFin) {
    if (empty($fechaFin)) {
        return false;
    }
    return strtotime($fechaFin) < strtotime(date('Y-m-d'));
}

// Devuelve la URL de la foto de perfil de un usuario (o el avatar por defecto)
function fotoUsuario($fotoPerfil, $rutaBase = '../') {
    $avatarDefecto = 'https://cdn-icons-png.flaticon.com/512/3135/3135715.png';
    if (!empty($fotoPerfil) && $fotoPerfil !== 'default.png') {
        return $rutaBase . 'uploads/' . htmlspecialchars($fotoPerfil);
    }
    return $avatarDefecto;
}

// ============================================================
// Asignación AUTOMÁTICA de ícono y color para un curso, según su
// nombre/categoría. Se usa en el catálogo, profesores e inscripciones
// para que cualquier curso nuevo (aunque no exista una pagina propia
// para el) tenga una identidad visual consistente sin configurarla a mano.
// ============================================================

// Paleta de colores fija; se elige una posicion de forma determinista
// (mismo nombre => siempre el mismo color) usando un hash simple.
function colorParaCurso($nombreOCategoria) {
    // Colores ya "oficiales" de los 3 cursos existentes, se respetan tal cual
    $fijos = [
        'panadería'  => '#4dabf7',
        'panaderia'  => '#4dabf7',
        'belleza'    => '#e0b04c',
        'farmacia'   => '#51cf66',
    ];
    $clave = strtolower(trim($nombreOCategoria));
    if (isset($fijos[$clave])) {
        return $fijos[$clave];
    }

    
    // Para cualquier curso nuevo: color determinista tomado de una paleta
    $paleta = ['#845ef7', '#ff6b6b', '#22b8cf', '#f76707', '#20c997', '#e64980', '#748ffc'];
    $indice = abs(crc32($clave)) % count($paleta);
    return $paleta[$indice];
}

// Icono de Font Awesome según palabras clave del nombre/categoria del curso
function iconoParaCurso($nombreOCategoria) {
    $texto = strtolower($nombreOCategoria);

    $mapa = [
        'fa-bread-slice'       => ['pan', 'reposter', 'pastel'],
        'fa-cut'               => ['bell', 'estil', 'peluq', 'cosmet'],
        'fa-pills'             => ['farmac', 'salud', 'medic'],
        'fa-wind'              => ['aire', 'climat', 'refriger'],
        'fa-tools'             => ['mantenim', 'repar', 'tecnic', 'mecan'],
        'fa-laptop-code'       => ['sistem', 'program', 'software', 'comput'],
        'fa-car'               => ['automotr', 'mecanica automotriz', 'vehicul'],
        'fa-utensils'          => ['cocina', 'gastro', 'culinari'],
        'fa-paint-roller'      => ['pintur', 'decorac'],
        'fa-hammer'            => ['construc', 'albañil', 'carpint'],
        'fa-bolt'              => ['electric', 'electron'],
    ];

    foreach ($mapa as $icono => $palabras) {
        foreach ($palabras as $palabra) {
            if (str_contains($texto, $palabra)) {
                return $icono;
            }
        }
    }

    return 'fa-book'; // icono generico por defecto
}

// ============================================================
// Cursos del catálogo -> páginas del sistema
// ------------------------------------------------------------
// El "identificador" de un curso en todo el sistema es su CATEGORÍA
// (es lo que se guarda en profesores.curso e inscripciones.curso).
// Los 3 cursos originales conservan su página propia; cualquier curso
// nuevo creado en el Catálogo usa la página genérica vistas/curso.php.
// ============================================================

function paginasFijasCursos() {
    return [
        'Panadería' => ['archivo' => 'panaderia.php', 'activo' => 'panaderia'],
        'Belleza'   => ['archivo' => 'belleza.php',   'activo' => 'belleza'],
        'Farmacia'  => ['archivo' => 'farmacia.php',  'activo' => 'farmacia'],
    ];
}


// URL de la página de un curso. $rutaBase: '' desde la raíz, '../' desde vistas/ o php/
function urlPaginaCurso($categoria, $rutaBase = '') {
    $fijas = paginasFijasCursos();
    if (isset($fijas[$categoria])) {
        return $rutaBase . 'vistas/' . $fijas[$categoria]['archivo'];
    }
    return $rutaBase . 'vistas/curso.php?c=' . urlencode($categoria);
}

// Valor de $activo que el sidebar espera para marcar un curso como "página actual"
function claveActivoCurso($categoria) {
    $fijas = paginasFijasCursos();
    return $fijas[$categoria]['activo'] ?? ('curso:' . $categoria);
}

// Cursos activos del catálogo (los que ven los estudiantes), en orden de creación
function cursosActivosCatalogo(PDO $db) {
    $stmt = $db->query("SELECT * FROM cursos_catalogo WHERE activo = 1 ORDER BY id ASC");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}


// ============================================================
// Costo y duración de los cursos
// ============================================================

const PRECIO_MENSUAL = 40.00; // cuota mensual por alumno (USD)
const MESES_MINIMOS  = 3;     // duración mínima de un curso

// Aviso con el costo y la duración mínima (se muestra en la página de cada curso)
function bloqueCostoCurso() {
    return '<div class="alert alert-light border shadow-sm d-flex align-items-center" role="alert">'
         . '<i class="fas fa-dollar-sign me-2 fs-5"></i><div><strong>Cuota mensual:</strong> $'
         . number_format(PRECIO_MENSUAL, 2) . ' por alumno &nbsp;|&nbsp; <strong>Duración mínima:</strong> '
         . MESES_MINIMOS . ' meses</div></div>';
}

// true si el curso dura al menos MESES_MINIMOS meses (sin fechas no se valida)
function duracionValida($inicio, $fin) {
    if (empty($inicio) || empty($fin)) {
        return true;
    }
    return strtotime($inicio . ' +' . MESES_MINIMOS . ' months -1 day') <= strtotime($fin);
}

// Cantidad de cuotas mensuales de un curso según sus fechas (mínimo MESES_MINIMOS)
function cuotasDelCurso($inicio, $fin) {
    if (empty($inicio) || empty($fin)) {
        return MESES_MINIMOS;
    }
    return max(MESES_MINIMOS, (int) round((strtotime($fin) - strtotime($inicio)) / 86400 / 30.4));
}


// ============================================================
// Carrito de compras (cursos por inscribir y pagar)
// ============================================================

// Franja real de cada horario (varios horarios caen en la misma franja)
function slotHorario($horario) {
    $mapa = [
        'matutino'   => 'matutino',
        'vespertino' => 'vespertino',
        'intensivo'  => 'sabados_intensivo',
        'sabados'    => 'sabados_intensivo',
    ];
    return $mapa[$horario] ?? $horario;
}

// Texto legible del horario
function etiquetaHorario($horario) {
    $mapa = [
        'matutino'   => 'Matutino (09:00 - 12:00)',
        'vespertino' => 'Vespertino (14:00 - 17:00)',
        'intensivo'  => 'Sábados Intensivo',
        'sabados'    => 'Sábados Intensivo',
    ];
    return $mapa[$horario] ?? ucfirst($horario);
}

// Cantidad de cursos que hay en el carrito
function contarCarrito() {
    return count($_SESSION['carrito'] ?? []);
}

// Primer profesor del curso con cupo libre (devuelve su id o null)
function profesorConCupo(PDO $db, $curso) {
    $stmt = $db->prepare("SELECT id, cupo_maximo FROM profesores WHERE curso = :curso ORDER BY id ASC");
    $stmt->execute([':curso' => $curso]);
    foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $prof) {
        $cuenta = $db->prepare("SELECT COUNT(*) FROM inscripciones WHERE profesor_id = :pid");
        $cuenta->execute([':pid' => $prof['id']]);
        if ((int) $cuenta->fetchColumn() < (int) $prof['cupo_maximo']) {
            return (int) $prof['id'];
        }
    }
    return null;
}

