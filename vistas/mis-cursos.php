<?php
session_start();
require_once '../php/conexion.php';
require_once '../php/helpers.php';

if (!isset($_SESSION['usuario_id'])) {
    header("Location: ../login.php");
    exit();
}

$stmt = $conexion->prepare("SELECT * FROM usuarios WHERE id = :id");
$stmt->execute([':id' => $_SESSION['usuario_id']]);
$usuario = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$usuario) {
    session_destroy();
    header("Location: ../login.php");
    exit();
}

$nombreCompleto = trim($usuario['nombres'] . ' ' . $usuario['apellidos']);

$stmtCursos = $conexion->prepare(
    "SELECT i.curso, i.horario, i.especialidad, p.nombre AS profesor_nombre, p.foto AS profesor_foto, p.fecha_inicio, p.fecha_fin
     FROM inscripciones i
     LEFT JOIN profesores p ON p.id = i.profesor_id
     WHERE i.usuario_id = :id
     ORDER BY i.fecha_inscripcion DESC"
);
$stmtCursos->execute([':id' => $_SESSION['usuario_id']]);
$misCursosDetalle = $stmtCursos->fetchAll(PDO::FETCH_ASSOC);
$misCursos = array_column($misCursosDetalle, 'curso'); // se mantiene para el menu lateral

// Si viene ?curso=Panadería (por ejemplo, desde el submenu "Mis Cursos"), filtrar solo ese curso
$cursoFiltro = $_GET['curso'] ?? '';
if ($cursoFiltro !== '') {
    $misCursosDetalle = array_values(array_filter($misCursosDetalle, fn($c) => $c['curso'] === $cursoFiltro));
}

// Para cada curso inscrito: traer integrantes (profesor primero, luego estudiantes por nombre)
foreach ($misCursosDetalle as &$item) {
    $item['finalizado'] = cursoFinalizado($item['fecha_fin']);

    $stmtComp = $conexion->prepare(
        "SELECT u.nombres, u.apellidos, u.foto_perfil
         FROM inscripciones i2
         JOIN usuarios u ON u.id = i2.usuario_id
         WHERE i2.curso = :curso
         ORDER BY u.nombres ASC"
    );
    $stmtComp->execute([':curso' => $item['curso']]);
    $item['estudiantes'] = $stmtComp->fetchAll(PDO::FETCH_ASSOC);
    $item['total_integrantes'] = count($item['estudiantes']) + ($item['profesor_nombre'] ? 1 : 0);
}
unset($item);

$activos = array_filter($misCursosDetalle, fn($c) => !$c['finalizado']);
$finalizados = array_filter($misCursosDetalle, fn($c) => $c['finalizado']);

$config = [
    'Panadería' => ['ruta' => 'panaderia.php', 'icono' => 'fa-bread-slice', 'color' => 'bg-primary', 'imagen' => '../img/Reposteria-pasteleria.jfif'],
    'Belleza'   => ['ruta' => 'belleza.php',   'icono' => 'fa-cut',         'color' => 'bg-belleza', 'imagen' => '../img/Belleza-Integral.jfif'],
    'Farmacia'  => ['ruta' => 'farmacia.php',  'icono' => 'fa-pills',       'color' => 'bg-success', 'imagen' => '../img/Auxiliar-Farmacia.jfif'],
];

// Imagenes de los cursos nuevos (las sube el admin en el Catalogo de Cursos)
$imagenesCatalogo = $conexion->query("SELECT categoria, imagen FROM cursos_catalogo WHERE imagen IS NOT NULL AND imagen <> ''")->fetchAll(PDO::FETCH_KEY_PAIR);

$status = $_GET['status'] ?? '';
$mensaje = '';
$tipoAlerta = 'success';
if ($status === 'cancelado') {
    $mensaje = 'Tu cupo fue cancelado correctamente. El curso quedó liberado para otro estudiante.';
} elseif ($status === 'curso_finalizado') {
    $mensaje = 'No puedes cancelar un curso que ya finalizó.';
    $tipoAlerta = 'warning';
} elseif ($status === 'curso_no_finalizado') {
    $mensaje = 'El certificado solo está disponible una vez que el curso haya finalizado.';
    $tipoAlerta = 'warning';
} elseif ($status === 'no_encontrado') {
    $mensaje = 'No se encontró esa inscripción.';
    $tipoAlerta = 'danger';
} elseif ($status === 'error') {
    $mensaje = 'Ocurrió un error al procesar tu solicitud.';
    $tipoAlerta = 'danger';
}

function renderIntegrantes(array $item): string {
    $html = '<ul class="list-group list-group-flush mb-0 integrantes-lista">';
    if ($item['profesor_nombre']) {
        $fotoProf = fotoUsuario($item['profesor_foto']);
        $html .= '<li class="list-group-item d-flex align-items-center bg-light">'
               . '<img src="' . htmlspecialchars($fotoProf) . '" class="integrante-avatar me-3" alt="Foto profesor">'
               . '<div><span class="fw-bold">' . htmlspecialchars($item['profesor_nombre']) . '</span>'
               . '<br><span class="badge bg-dark">Profesor a Cargo</span></div></li>';
    }
    if (empty($item['estudiantes'])) {
        $html .= '<li class="list-group-item text-muted small">Aún no hay estudiantes registrados.</li>';
    } else {
        foreach ($item['estudiantes'] as $est) {
            $foto = fotoUsuario($est['foto_perfil']);
            $nombre = trim($est['nombres'] . ' ' . $est['apellidos']);
            $html .= '<li class="list-group-item d-flex align-items-center">'
                   . '<img src="' . htmlspecialchars($foto) . '" class="integrante-avatar me-3" alt="Foto estudiante">'
                   . '<span>' . htmlspecialchars($nombre) . '</span></li>';
        }
    }
    $html .= '</ul>';
    return $html;
}
?>
<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="utf-8" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <title>Mis Cursos - Sistema Prisma</title>
        <link rel="icon" type="image/x-icon" href="../img/Logo.ico" />
        <link href="../css/styles.css?v=4" rel="stylesheet" />
        <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
        <style>
            .integrante-avatar {
                width: 42px;
                height: 42px;
                object-fit: cover;
                border-radius: 50%;
                border: 2px solid #dfb15b;
            }
            .curso-card {
                display: flex;
                border: 1px solid #e3e6ea;
                border-radius: 10px;
                overflow: hidden;
                margin-bottom: 24px;
                background: #fff;
            }
            .curso-card .curso-img {
                width: 220px;
                min-width: 220px;
                object-fit: cover;
                background: #f4f4f4;
            }
            .curso-card .curso-body {
                padding: 18px 22px;
                flex: 1;
            }
            @media (max-width: 767px) {
                .curso-card { flex-direction: column; }
                .curso-card .curso-img { width: 100%; height: 160px; }
            }
        </style>
    </head>
    <body class="sb-nav-fixed">
        <?php $rutaBase = '../'; require '../partials/navbar.php'; ?>
        <div id="layoutSidenav">
            <!-- Menú Lateral (compartido por todas las paginas) -->
            <div id="layoutSidenav_nav">
                <?php $rutaBase = '../'; $activo = 'miscursos'; require '../partials/sidebar.php'; ?>
            </div>

            <!-- Cuerpo Central -->
            <div id="layoutSidenav_content">
                <main>
                    <div class="container-fluid px-4">
                        <h1 class="mt-4">Mis Asignaturas Matriculadas</h1>
                        <ol class="breadcrumb mb-4">
                            <li class="breadcrumb-item"><a href="../index.php">Inicio</a></li>
                            <li class="breadcrumb-item<?php echo $cursoFiltro === '' ? ' active' : ''; ?>">
                                <?php echo $cursoFiltro === '' ? 'Mis Cursos' : '<a href="mis-cursos.php">Mis Cursos</a>'; ?>
                            </li>
                            <?php if ($cursoFiltro !== ''): ?>
                            <li class="breadcrumb-item active"><?php echo htmlspecialchars($cursoFiltro); ?></li>
                            <?php endif; ?>
                        </ol>

                        <?php if ($mensaje): ?>
                        <div class="alert alert-<?php echo $tipoAlerta; ?> alert-dismissible fade show" role="alert">
                            <i class="fas fa-info-circle me-2"></i> <?php echo htmlspecialchars($mensaje); ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                        <?php endif; ?>

                        <?php if (empty($misCursosDetalle)): ?>
                        <div class="card border-0 shadow-sm">
                            <div class="card-body text-center py-5">
                                <i class="fas fa-folder-open fa-3x text-muted mb-3 opacity-50"></i>
                                <h5 class="text-muted fw-light">Aún no registras matrículas en ningún curso técnico.</h5>
                                <p class="text-muted small">Explora nuestra oferta académica e inscríbete para acceder al contenido.</p>
                                <a href="../index.php" class="btn btn-sm btn-dark mt-2 px-4">Volver al Panel General</a>
                            </div>
                        </div>
                        <?php endif; ?>

                        <!-- CURSOS EN CURSO -->
                        <?php if (!empty($activos)): ?>
                        <h5 class="mt-2 mb-3"><i class="fas fa-play-circle text-primary me-2"></i>Cursos en Curso</h5>
                        <?php foreach ($activos as $item): $curso = $item['curso']; $c = $config[$curso] ?? ['ruta' => '#', 'icono' => 'fa-book', 'color' => 'bg-primary', 'imagen' => !empty($imagenesCatalogo[$curso]) ? '../uploads/' . $imagenesCatalogo[$curso] : '../img/Logo.ico']; ?>
                        <div class="curso-card shadow-sm">
                            <img src="<?php echo htmlspecialchars($c['imagen']); ?>" class="curso-img" alt="Imagen <?php echo htmlspecialchars($curso); ?>">
                            <div class="curso-body">
                                <div class="d-flex align-items-start justify-content-between flex-wrap">
                                    <div>
                                        <span class="badge bg-success mb-2"><i class="fas fa-check-circle me-1"></i>Matriculado</span>
                                        <h5 class="fw-bold mb-1"><?php echo htmlspecialchars($curso); ?></h5>
                                        <p class="text-muted small mb-2">
                                            Horario: <?php echo htmlspecialchars($item['horario']); ?> &middot; Modalidad: <?php echo htmlspecialchars($item['especialidad']); ?>
                                        </p>
                                    </div>
                                    <form action="../php/cancelar_inscripcion.php" method="POST" onsubmit="return confirm('¿Seguro que deseas cancelar tu cupo en este curso? Esta acción liberará tu lugar.');">
                                        <input type="hidden" name="curso" value="<?php echo htmlspecialchars($curso); ?>">
                                        <button type="submit" class="btn btn-sm btn-outline-danger"><i class="fas fa-times-circle me-1"></i> Cancelar Cupo</button>
                                    </form>
                                </div>

                                <p class="small mb-3">
                                    <i class="fas fa-calendar-alt me-1 text-gold"></i>
                                    <?php echo formatFechaEs($item['fecha_inicio']); ?> — <?php echo formatFechaEs($item['fecha_fin']); ?>
                                    &nbsp;&middot;&nbsp;
                                    <i class="fas fa-users me-1 text-gold"></i><?php echo $item['total_integrantes']; ?> integrantes
                                </p>

                                <button class="btn btn-sm btn-dark" type="button" data-bs-toggle="collapse" data-bs-target="#integrantes-<?php echo md5($curso); ?>">
                                    <i class="fas fa-chalkboard-teacher me-1"></i> Ver profesor y compañeros
                                </button>
                                <div class="collapse mt-3" id="integrantes-<?php echo md5($curso); ?>">
                                    <?php echo renderIntegrantes($item); ?>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                        <?php endif; ?>

                        <!-- HISTORIAL DE CURSOS FINALIZADOS -->
                        <?php if (!empty($finalizados)): ?>
                        <h5 class="mt-4 mb-3"><i class="fas fa-history text-secondary me-2"></i>Historial de Cursos Finalizados</h5>
                        <?php foreach ($finalizados as $item): $curso = $item['curso']; $c = $config[$curso] ?? ['ruta' => '#', 'icono' => 'fa-book', 'color' => 'bg-secondary', 'imagen' => !empty($imagenesCatalogo[$curso]) ? '../uploads/' . $imagenesCatalogo[$curso] : '../img/Logo.ico']; ?>
                        <div class="curso-card shadow-sm" style="opacity: 0.92;">
                            <img src="<?php echo htmlspecialchars($c['imagen']); ?>" class="curso-img" alt="Imagen <?php echo htmlspecialchars($curso); ?>">
                            <div class="curso-body">
                                <div class="d-flex align-items-start justify-content-between flex-wrap">
                                    <div>
                                        <span class="badge bg-secondary mb-2"><i class="fas fa-flag-checkered me-1"></i>Finalizado</span>
                                        <h5 class="fw-bold mb-1"><?php echo htmlspecialchars($curso); ?></h5>
                                        <p class="text-muted small mb-2">
                                            Horario: <?php echo htmlspecialchars($item['horario']); ?> &middot; Modalidad: <?php echo htmlspecialchars($item['especialidad']); ?>
                                        </p>
                                    </div>
                                    <a href="certificado.php?curso=<?php echo urlencode($curso); ?>" class="btn btn-sm btn-gold-solid" style="background:#dfb15b; color:#212529; font-weight:bold;">
                                        <i class="fas fa-certificate me-1"></i> Descargar Certificado
                                    </a>
                                </div>

                                <p class="small mb-3">
                                    <i class="fas fa-calendar-alt me-1 text-gold"></i>
                                    <?php echo formatFechaEs($item['fecha_inicio']); ?> — <?php echo formatFechaEs($item['fecha_fin']); ?>
                                    &nbsp;&middot;&nbsp;
                                    <i class="fas fa-users me-1 text-gold"></i><?php echo $item['total_integrantes']; ?> integrantes
                                </p>

                                <button class="btn btn-sm btn-dark" type="button" data-bs-toggle="collapse" data-bs-target="#integrantes-<?php echo md5($curso . '_fin'); ?>">
                                    <i class="fas fa-chalkboard-teacher me-1"></i> Ver profesor y compañeros
                                </button>
                                <div class="collapse mt-3" id="integrantes-<?php echo md5($curso . '_fin'); ?>">
                                    <?php echo renderIntegrantes($item); ?>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                        <?php endif; ?>

                    </div>
                </main>

                <footer class="py-4 bg-light mt-auto">
                    <div class="container-fluid px-4 text-muted small">
                        Copyright &copy; PRISMA Capacitación 2026
                    </div>
                </footer>
            </div>
        </div>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
        <script src="../js/scripts.js"></script>
    </body>
</html>
