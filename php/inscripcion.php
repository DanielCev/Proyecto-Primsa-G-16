<?php
// php/inscripcion.php
// Agrega un curso al CARRITO (la inscripcion se confirma en php/checkout.php), validando:
//  1) Que no se repita el mismo curso
//  2) Que el horario elegido no choque con otro curso ya inscrito
//  3) Que haya cupo (max 25 estudiantes por curso (1 solo profesor)); si el/los
//     profesores de ese curso ya estan llenos, se informa al usuario


session_start();
require_once 'conexion.php';
require_once 'helpers.php';

if (!isset($_SESSION['usuario_id'])) {
    header("Location: ../login.php");
    exit();
}

// Cursos validos = los ACTIVOS del Catalogo de Cursos (admin/cursos.php).
// Los 3 originales conservan su pagina; los nuevos usan vistas/curso.php.
$cursosValidos = array_column(cursosActivosCatalogo($conexion), 'categoria');

// Cada curso tiene sus propias etiquetas de horario, pero varias caen en
// la misma franja real de tiempo. Aqui las agrupamos para poder detectar choques
// entre cursos distintos (ej. "matutino" de Panaderia choca con "matutino" de Belleza).
$slotHorario = [
    'matutino'   => 'matutino',            // 09:00 - 12:00 Lunes a Viernes
    'vespertino' => 'vespertino',          // 14:00 - 17:00 Lunes a Viernes
    'intensivo'  => 'sabados_intensivo',   // Sabados (Panaderia)
    'sabados'    => 'sabados_intensivo',   // Sabados (Farmacia)
];


$etiquetaHorario = [
    'matutino'   => 'Matutino (09:00 - 12:00)',
    'vespertino' => 'Vespertino (14:00 - 17:00)',
    'intensivo'  => 'Sábados Intensivo',
    'sabados'    => 'Sábados Intensivo',
];

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ../index.php");
    exit();
}

$curso        = $_POST['curso'] ?? '';
$horario      = trim($_POST['horario'] ?? '');
$especialidad = trim($_POST['especialidad'] ?? '');
$idUsuario    = $_SESSION['usuario_id'];

$destino = in_array($curso, $cursosValidos, true) ? urlPaginaCurso($curso, '../') : '../index.php';
// Si la pagina destino ya trae ?c=..., los parametros siguientes se unen con &
$sep = str_contains($destino, '?') ? '&' : '?';

if (!in_array($curso, $cursosValidos, true) || $horario === '' || $especialidad === '') {
    header("Location: {$destino}{$sep}status=error");
    exit();
}


try {
    // 1) Evitar que el mismo usuario se inscriba dos veces en el mismo curso
    $check = $conexion->prepare("SELECT id FROM inscripciones WHERE usuario_id = :id AND curso = :curso");
    $check->execute([':id' => $idUsuario, ':curso' => $curso]);

    if ($check->fetch()) {
        header("Location: {$destino}{$sep}status=ya_inscrito");
        exit();
    }

    // 1.b) Evitar repetir el curso dentro del carrito
    if (isset($_SESSION['carrito'][$curso])) {
        header("Location: ../vistas/carrito.php?status=ya_en_carrito");
        exit();
    }

    
    // 2) Verificar que el horario elegido no choque con otro curso ya inscrito
    $slotNuevo = $slotHorario[$horario] ?? $horario;

    $stmtActuales = $conexion->prepare("SELECT curso, horario FROM inscripciones WHERE usuario_id = :id");
    $stmtActuales->execute([':id' => $idUsuario]);
    $inscripcionesActuales = $stmtActuales->fetchAll(PDO::FETCH_ASSOC);

    foreach ($inscripcionesActuales as $insc) {
        $slotExistente = $slotHorario[$insc['horario']] ?? $insc['horario'];
        if ($slotExistente === $slotNuevo) {
            $cursoChoque = urlencode($insc['curso']);
            header("Location: {$destino}{$sep}status=horario_conflicto&choque=$cursoChoque");
            exit();
        }
    }
    

    // 2.b) Tampoco puede chocar con otro curso que ya esta en el carrito
    foreach (($_SESSION['carrito'] ?? []) as $enCarrito) {
        if (slotHorario($enCarrito['horario']) === $slotNuevo) {
            $cursoChoque = urlencode($enCarrito['curso']);
            header("Location: {$destino}{$sep}status=horario_conflicto&choque=$cursoChoque");
            exit();
        }
    }
    

    // 3) Buscar un profesor de ese curso que aun tenga cupo disponible (max 25 por profesor)
    $stmtProf = $conexion->prepare("SELECT id, cupo_maximo FROM profesores WHERE curso = :curso ORDER BY id ASC");
    $stmtProf->execute([':curso' => $curso]);
    $profesores = $stmtProf->fetchAll(PDO::FETCH_ASSOC);

    $profesorAsignado = null;
    foreach ($profesores as $prof) {
        $stmtCount = $conexion->prepare("SELECT COUNT(*) FROM inscripciones WHERE profesor_id = :pid");
        $stmtCount->execute([':pid' => $prof['id']]);
        $ocupados = (int) $stmtCount->fetchColumn();

        if ($ocupados < (int) $prof['cupo_maximo']) {
            $profesorAsignado = $prof['id'];
            break;
        }
    }

    // Si no hay ningun profesor con cupo (o no hay profesores registrados para el curso)
    if ($profesorAsignado === null) {
        header("Location: {$destino}{$sep}status=sin_cupos");
        exit();
    }

    // 4) Guardar el curso en el carrito (en la sesion); el cupo se descuenta al confirmar
    $_SESSION['carrito'][$curso] = [
        'curso'        => $curso,
        'horario'      => $horario,
        'especialidad' => $especialidad,
    ];

    header("Location: ../vistas/carrito.php?status=agregado");
    exit();

} catch (PDOException $e) {
    header("Location: {$destino}{$sep}status=error");
    exit();
}
