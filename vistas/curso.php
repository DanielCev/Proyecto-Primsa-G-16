<?php
// vistas/curso.php
// Pagina GENERICA de un curso del Catalogo (admin/cursos.php). Se usa para todo curso nuevo
// (ej. Mantenimiento de Aires). Panaderia, Belleza y Farmacia conservan sus paginas propias.
// Uso: vistas/curso.php?c=<Categoria del curso>

session_start();
require_once '../php/conexion.php';
require_once '../php/helpers.php';

$categoria = trim($_GET['c'] ?? '');

$stmtCurso = $conexion->prepare("SELECT * FROM cursos_catalogo WHERE categoria = :c AND activo = 1 ORDER BY id ASC LIMIT 1");
$stmtCurso->execute([':c' => $categoria]);
$curso = $stmtCurso->fetch(PDO::FETCH_ASSOC);

// Curso inexistente o desactivado desde el catalogo
if (!$curso) {
    header("Location: ../index.php");
    exit();
}

$colorCurso = colorParaCurso($categoria);
$iconoCurso = iconoParaCurso($categoria);

$sesionActiva = isset($_SESSION['usuario_id']);
$yaInscrito = false;

if ($sesionActiva) {
    $stmtCheck = $conexion->prepare("SELECT id FROM inscripciones WHERE usuario_id = :id AND curso = :curso");
    $stmtCheck->execute([':id' => $_SESSION['usuario_id'], ':curso' => $categoria]);
    $yaInscrito = (bool) $stmtCheck->fetch();
}

// Profesores a cargo de este curso + cupos disponibles
$avatarDefecto = 'https://cdn-icons-png.flaticon.com/512/3135/3135715.png';
$stmtProf = $conexion->prepare("SELECT * FROM profesores WHERE curso = :curso ORDER BY id ASC");
$stmtProf->execute([':curso' => $categoria]);
$profesores = $stmtProf->fetchAll(PDO::FETCH_ASSOC);

foreach ($profesores as &$prof) {
    $stmtCount = $conexion->prepare("SELECT COUNT(*) FROM inscripciones WHERE profesor_id = :pid");
    $stmtCount->execute([':pid' => $prof['id']]);
    $ocupados = (int) $stmtCount->fetchColumn();
    $prof['ocupados'] = $ocupados;
    $prof['disponibles'] = max(0, (int) $prof['cupo_maximo'] - $ocupados);
    $prof['foto_final'] = !empty($prof['foto']) ? '../uploads/' . htmlspecialchars($prof['foto']) : $avatarDefecto;
}
unset($prof);

// Imagenes del carrusel: la portada va primero (igual que en los otros cursos), luego la galeria.
// Si la tabla de la galeria aun no existe, simplemente no hay imagenes extra (la pagina no se rompe).
$imagenesCarrusel = [];
if (!empty($curso['imagen'])) {
    $imagenesCarrusel[] = $curso['imagen'];
}
try {
    $stmtGal = $conexion->prepare("SELECT imagen FROM cursos_galeria WHERE curso_id = :id ORDER BY id ASC");
    $stmtGal->execute([':id' => $curso['id']]);
    foreach ($stmtGal->fetchAll(PDO::FETCH_COLUMN) as $imgGal) {
        $imagenesCarrusel[] = $imgGal;
    }
} catch (PDOException $e) {
    // sin galeria
}

$sinProfesores = empty($profesores);
$fechaInicioCurso = $profesores[0]['fecha_inicio'] ?? null;
$fechaFinCurso = $profesores[0]['fecha_fin'] ?? null;

$status = $_GET['status'] ?? '';
$mensaje = '';
$tipoAlerta = 'success';
if ($status === 'success') {
    $mensaje = '¡Inscripción registrada correctamente!';
} elseif ($status === 'ya_inscrito') {
    $mensaje = 'Ya te encuentras inscrito en este curso.';
    $tipoAlerta = 'info';
} elseif ($status === 'horario_conflicto') {
    $cursoChoque = htmlspecialchars($_GET['choque'] ?? 'otro curso');
    $mensaje = "No puedes inscribirte: el horario que elegiste choca con el que ya tienes registrado en \"$cursoChoque\". Elige un horario distinto.";
    $tipoAlerta = 'warning';
} elseif ($status === 'sin_cupos') {
    $mensaje = 'En este momento no tenemos cupos disponibles para este curso. Intenta nuevamente más adelante o contacta al centro de capacitación.';
    $tipoAlerta = 'danger';
} elseif ($status === 'error') {
    $mensaje = 'Ocurrió un error al registrar la inscripción. Verifica los datos.';
    $tipoAlerta = 'danger';
}

$botonBloqueado = (!$sesionActiva || $yaInscrito || $sinProfesores);
?>
<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="utf-8" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <title><?php echo htmlspecialchars($curso['nombre']); ?> - Sistema Prisma</title>
        <link rel="icon" type="image/x-icon" href="../img/Logo.ico" />
        <link href="../css/styles.css?v=5" rel="stylesheet" />
        <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
        <style>
            .profesor-avatar {
                width: 60px;
                height: 60px;
                object-fit: cover;
                border-radius: 50%;
                border: 3px solid #dfb15b;
            }
        </style>
    </head>
    <body class="sb-nav-fixed">
        <?php $rutaBase = '../'; require '../partials/navbar.php'; ?>
        <div id="layoutSidenav">
            <div id="layoutSidenav_nav">
                <?php $rutaBase = '../'; $activo = claveActivoCurso($categoria); require '../partials/sidebar.php'; ?>
            </div>

            <div id="layoutSidenav_content">
                <main>
                    <div class="container-fluid px-4">
                        <h1 class="mt-4">Módulo de <?php echo htmlspecialchars($curso['nombre']); ?></h1>
                        <ol class="breadcrumb mb-4">
                            <li class="breadcrumb-item"><a href="../index.php">Inicio</a></li>
                            <li class="breadcrumb-item active"><?php echo htmlspecialchars($categoria); ?></li>
                        </ol>

                        <div class="alert alert-secondary d-flex align-items-center border-0 shadow-sm" role="alert">
                            <i class="fas fa-calendar-alt me-2 fs-5"></i>
                            <div>
                                <strong>Fecha de inicio:</strong> <?php echo formatFechaEs($fechaInicioCurso); ?>
                                &nbsp;|&nbsp;
                                <strong>Fecha de cierre:</strong> <?php echo formatFechaEs($fechaFinCurso); ?>
                            </div>
                        </div>

                        <?php echo bloqueCostoCurso(); ?>

                        <?php if (!$sesionActiva): ?>
                        <div class="alert alert-warning" role="alert">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            <strong>¡Atención!</strong> Debes iniciar sesión o registrarte en el sistema para poder inscribirte en este curso.
                            <div class="mt-2">
                                <a href="../login.php" class="btn btn-sm btn-primary me-2"><i class="fas fa-sign-in-alt"></i> Iniciar Sesión</a>
                                <a href="../register.php" class="btn btn-sm btn-outline-secondary"><i class="fas fa-user-plus"></i> Registrarse</a>
                            </div>
                        </div>
                        <?php elseif ($mensaje): ?>
                        <div class="alert alert-<?php echo $tipoAlerta; ?> alert-dismissible fade show" role="alert">
                            <i class="fas fa-info-circle me-2"></i> <?php echo $mensaje; ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                        <?php endif; ?>

                        <?php if ($sesionActiva && $sinProfesores): ?>
                        <div class="alert alert-info" role="alert">
                            <i class="fas fa-info-circle me-2"></i>
                            Este curso aún no tiene profesor asignado, por lo que las inscripciones se abrirán cuando el centro lo designe.
                        </div>
                        <?php endif; ?>

                        <div class="row">
                            <div class="col-xl-7 col-lg-6">
                                <!-- Formulario de inscripción -->
                                <div class="card mb-4 border-0 shadow-sm">
                                    <div class="card-header text-white fw-bold" style="background-color: <?php echo htmlspecialchars($colorCurso); ?>;">
                                        <i class="text-white fas fa-edit me-1"></i> Formulario de Inscripción - <?php echo htmlspecialchars($curso['nombre']); ?>
                                    </div>
                                    <div class="card-body border rounded-bottom bg-white">
                                        <div class="alert alert-light border mb-4 text-muted small">
                                            <i class="fas fa-user border-0 me-2" style="color: <?php echo htmlspecialchars($colorCurso); ?>;"></i> La inscripción se registrará automáticamente a nombre del usuario activo en el sistema. El cupo depende de los profesores asignados al curso.
                                        </div>
                                        <form id="formInscripcion" action="../php/inscripcion.php" method="POST" class="row g-3">
                                            <input type="hidden" name="curso" value="<?php echo htmlspecialchars($categoria); ?>">
                                            <input type="hidden" name="especialidad" value="General">
                                            <div class="col-md-6">
                                                <label for="horario" class="form-label fw-bold text-secondary small">Horario Preferido</label>
                                                <select id="horario" name="horario" class="form-select" required>
                                                    <option value="" selected disabled>Seleccione...</option>
                                                    <option value="matutino">Matutino (09:00 - 12:00)</option>
                                                    <option value="vespertino">Vespertino (14:00 - 17:00)</option>
                                                    <option value="intensivo">Sábados Intensivo</option>
                                                </select>
                                            </div>
                                            <div class="col-12 mt-4">
                                                <button type="submit" id="btnRegistrar" class="btn <?php echo $botonBloqueado ? 'btn-secondary' : 'btn-dark'; ?> px-4 fw-bold" <?php echo $botonBloqueado ? 'disabled' : ''; ?>>
                                                    <?php if (!$sesionActiva): ?>
                                                        <i class="fas fa-lock me-2"></i> Registro Bloqueado
                                                    <?php elseif ($yaInscrito): ?>
                                                        <i class="fas fa-check me-2"></i> Ya Matriculado
                                                    <?php elseif ($sinProfesores): ?>
                                                        <i class="fas fa-hourglass-half me-2"></i> Próximamente
                                                    <?php else: ?>
                                                        <i class="fas fa-cart-plus me-2"></i> Agregar al carrito
                                                    <?php endif; ?>
                                                </button>
                                            </div>
                                        </form>
                                    </div>
                                </div>

                                <!-- Profesores a cargo del curso -->
                                <div class="card mb-4 border-0 shadow-sm">
                                    <div class="card-header bg-dark text-white fw-bold">
                                        <i class="fas fa-chalkboard-teacher me-2 text-white"></i> Profesores a Cargo
                                    </div>
                                    <div class="card-body border rounded-bottom bg-white">
                                        <?php if ($sinProfesores): ?>
                                            <p class="text-muted small mb-0">Aún no hay profesores asignados a este curso.</p>
                                        <?php else: ?>
                                            <div class="row g-3">
                                                <?php foreach ($profesores as $prof): ?>
                                                <div class="col-md-6">
                                                    <div class="d-flex align-items-center border rounded p-2">
                                                        <img src="<?php echo $prof['foto_final']; ?>" class="profesor-avatar me-3" alt="Foto profesor">
                                                        <div>
                                                            <div class="fw-bold"><?php echo htmlspecialchars($prof['nombre']); ?></div>
                                                            <?php if ($prof['disponibles'] > 0): ?>
                                                                <span class="badge bg-success"><?php echo $prof['disponibles']; ?> cupos disponibles</span>
                                                            <?php else: ?>
                                                                <span class="badge bg-danger">Cupo lleno</span>
                                                            <?php endif; ?>
                                                        </div>
                                                    </div>
                                                </div>
                                                <?php endforeach; ?>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>

                            <div class="col-xl-5 col-lg-6">
                                <div class="card mb-4">
                                    <div class="card-header">
                                        <i class="fas fa-images me-1"></i> Galería del Programa
                                    </div>
                                    <div class="card-body">
                                        <?php if (empty($imagenesCarrusel)): ?>
                                            <div class="d-flex align-items-center justify-content-center rounded border" style="height: 350px; background-color: <?php echo htmlspecialchars($colorCurso); ?>;">
                                                <i class="fas <?php echo htmlspecialchars($iconoCurso); ?> text-white" style="font-size: 6rem; opacity: .85;"></i>
                                            </div>
                                        <?php else: ?>
                                            <div id="carouselCurso" class="carousel slide carousel-fade" data-bs-ride="carousel" data-bs-interval="3000">
                                                <div class="carousel-inner">
                                                    <?php foreach ($imagenesCarrusel as $i => $imgCar): ?>
                                                    <div class="carousel-item <?php echo $i === 0 ? 'active' : ''; ?>">
                                                        <img src="../uploads/<?php echo htmlspecialchars($imgCar); ?>" class="d-block w-100 rounded border" alt="<?php echo htmlspecialchars($curso['nombre']); ?> - imagen <?php echo $i + 1; ?>" style="height: 350px; object-fit: contain; background: #f8f9fa;">
                                                    </div>
                                                    <?php endforeach; ?>
                                                </div>
                                                <?php if (count($imagenesCarrusel) > 1): ?>
                                                <button class="carousel-control-prev" type="button" data-bs-target="#carouselCurso" data-bs-slide="prev">
                                                    <span class="carousel-control-prev-icon bg-dark rounded-circle" aria-hidden="true"></span>
                                                    <span class="visually-hidden">Anterior</span>
                                                </button>
                                                <button class="carousel-control-next" type="button" data-bs-target="#carouselCurso" data-bs-slide="next">
                                                    <span class="carousel-control-next-icon bg-dark rounded-circle" aria-hidden="true"></span>
                                                    <span class="visually-hidden">Siguiente</span>
                                                </button>
                                                <?php endif; ?>
                                            </div>
                                        <?php endif; ?>
                                        <?php if (!empty($curso['descripcion'])): ?>
                                            <p class="mt-3 mb-0"><?php echo htmlspecialchars($curso['descripcion']); ?></p>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </main>
                <footer class="py-4 bg-light mt-auto">
                    <div class="container-fluid px-4 text-muted">
                        Copyright &copy; PRISMA Capacitación 2026
                    </div>
                </footer>
            </div>
        </div>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
        <script src="../js/scripts.js"></script>
    </body>
</html>
