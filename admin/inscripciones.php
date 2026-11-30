<?php
session_start();
require_once '../php/conexion.php';
require_once '../php/auth.php';
require_once '../php/helpers.php';
require_once '../models/InscripcionModel.php';
require_once '../models/ProfesorModel.php';

requireAdmin('../');

$inscripcionModel = new InscripcionModel($conexion);
$profesorModel = new ProfesorModel($conexion);

$mensaje = '';
$tipoAlerta = 'success';

// ---- CONTROLADOR: Actualizar ----
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['accion'] ?? '') === 'guardar') {
    $id = (int) ($_POST['id'] ?? 0);
    $horario = trim($_POST['horario'] ?? '');
    $especialidad = trim($_POST['especialidad'] ?? '');
    $profesorId = !empty($_POST['profesor_id']) ? (int) $_POST['profesor_id'] : null;

    if ($horario === '' || $especialidad === '') {
        header("Location: inscripciones.php?status=error&msg=" . urlencode('Horario y especialidad son obligatorios.'));
        exit();
    }

    $inscripcionModel->actualizar($id, $horario, $especialidad, $profesorId);
    header("Location: inscripciones.php?status=ok&msg=" . urlencode('Inscripción actualizada correctamente.'));
    exit();
}

// ---- CONTROLADOR: Eliminar ----
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['accion'] ?? '') === 'eliminar') {
    $id = (int) ($_POST['id'] ?? 0);
    $inscripcionModel->eliminar($id);
    header("Location: inscripciones.php?status=ok&msg=" . urlencode('Inscripción eliminada correctamente.'));
    exit();
}

if (($_GET['status'] ?? '') === 'ok') { $mensaje = $_GET['msg'] ?? 'Operación exitosa.'; $tipoAlerta = 'success'; }
if (($_GET['status'] ?? '') === 'error') { $mensaje = $_GET['msg'] ?? 'Ocurrió un error.'; $tipoAlerta = 'danger'; }

$inscripcionEditar = isset($_GET['editar']) ? $inscripcionModel->buscarPorId((int) $_GET['editar']) : null;
$profesoresDelCurso = $inscripcionEditar ? $profesorModel->listarPorCurso($inscripcionEditar['curso']) : [];

$inscripciones = $inscripcionModel->listarTodas();

// Agrupar las inscripciones por curso, para mostrarlas en pestañas separadas
// (antes salían todas mezcladas en una sola tabla larga)
$porCurso = [];
foreach ($inscripciones as $i) {
    $porCurso[$i['curso']][] = $i;
}
ksort($porCurso);
$primerCurso = array_key_first($porCurso);
?>
<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <title>Inscripciones - Sistema Prisma</title>
        <link rel="icon" type="image/x-icon" href="../img/Logo.ico" />
        <link href="../css/styles.css?v=5" rel="stylesheet" />
        <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
    </head>
    <body class="sb-nav-fixed">
        <?php $rutaBase = '../'; require '../partials/navbar.php'; ?>
        <div id="layoutSidenav">
            <div id="layoutSidenav_nav">
                <?php $rutaBase = '../'; $activo = 'admin_inscripciones'; require '../partials/sidebar.php'; ?>
            </div>
            <div id="layoutSidenav_content">
                <main>
                    <div class="container-fluid px-4">
                        <h1 class="mt-4">Gestión de Inscripciones</h1>
                        <ol class="breadcrumb mb-4">
                            <li class="breadcrumb-item"><a href="index.php">Administración</a></li>
                            <li class="breadcrumb-item active">Inscripciones</li>
                        </ol>

                        <?php if ($mensaje): ?>
                        <div class="alert alert-<?php echo $tipoAlerta; ?> alert-dismissible fade show" role="alert">
                            <?php echo htmlspecialchars($mensaje); ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                        <?php endif; ?>

                        <?php if ($inscripcionEditar): ?>
                        <div class="card mb-4 shadow-sm">
                            <div class="card-header"><i class="fas fa-edit me-1"></i> Editar Inscripción de <?php echo htmlspecialchars($inscripcionEditar['curso']); ?></div>
                            <div class="card-body">
                                <form method="POST" action="inscripciones.php" class="row g-3">
                                    <input type="hidden" name="accion" value="guardar">
                                    <input type="hidden" name="id" value="<?php echo $inscripcionEditar['id']; ?>">
                                    <div class="col-md-4">
                                        <label class="form-label">Horario</label>
                                        <input type="text" name="horario" class="form-control" required value="<?php echo htmlspecialchars($inscripcionEditar['horario']); ?>">
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label">Especialidad</label>
                                        <input type="text" name="especialidad" class="form-control" required value="<?php echo htmlspecialchars($inscripcionEditar['especialidad']); ?>">
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label">Profesor asignado</label>
                                        <select name="profesor_id" class="form-select">
                                            <option value="">Sin asignar</option>
                                            <?php foreach ($profesoresDelCurso as $p): ?>
                                            <option value="<?php echo $p['id']; ?>" <?php echo ((int) $inscripcionEditar['profesor_id'] === (int) $p['id']) ? 'selected' : ''; ?>><?php echo htmlspecialchars($p['nombre']); ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <div class="col-12">
                                        <button type="submit" class="btn btn-dark"><i class="fas fa-save me-1"></i> Actualizar</button>
                                        <a href="inscripciones.php" class="btn btn-outline-secondary">Cancelar</a>
                                    </div>
                                </form>
                            </div>
                        </div>
                        <?php endif; ?>

                        <?php if (empty($porCurso)): ?>
                        <div class="card shadow-sm">
                            <div class="card-body text-center text-muted py-5">No hay inscripciones registradas todavía.</div>
                        </div>
                        <?php else: ?>

                        <!-- Pestañas: una por cada curso con inscripciones, cada una con su logo/color -->
                        <ul class="nav nav-tabs" id="tabsCursos" role="tablist">
                            <?php $primero = true; foreach ($porCurso as $curso => $lista): $color = colorParaCurso($curso); $icono = iconoParaCurso($curso); $idTab = 'tab' . preg_replace('/[^A-Za-z0-9]/', '', $curso); ?>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link <?php echo $primero ? 'active' : ''; ?>" id="<?php echo $idTab; ?>-btn" data-bs-toggle="tab" data-bs-target="#<?php echo $idTab; ?>" type="button" role="tab">
                                    <span class="d-inline-flex align-items-center justify-content-center me-2" style="width:22px;height:22px;border-radius:50%;background:<?php echo $color; ?>;">
                                        <i class="fas <?php echo $icono; ?> text-white" style="font-size:0.65rem;"></i>
                                    </span>
                                    <?php echo htmlspecialchars($curso); ?>
                                    <span class="badge bg-secondary ms-1"><?php echo count($lista); ?></span>
                                </button>
                            </li>
                            <?php $primero = false; endforeach; ?>
                        </ul>

                        <div class="tab-content border border-top-0 rounded-bottom bg-white p-0" id="tabsCursosContent">
                            <?php $primero = true; foreach ($porCurso as $curso => $lista): $idTab = 'tab' . preg_replace('/[^A-Za-z0-9]/', '', $curso); ?>
                            <div class="tab-pane fade <?php echo $primero ? 'show active' : ''; ?>" id="<?php echo $idTab; ?>" role="tabpanel">
                                <div class="table-responsive">
                                    <table class="table table-hover align-middle mb-0">
                                        <thead><tr><th>Estudiante</th><th>Correo</th><th>Horario</th><th>Especialidad</th><th>Profesor</th><th class="text-end">Acciones</th></tr></thead>
                                        <tbody>
                                        <?php foreach ($lista as $i): ?>
                                            <tr>
                                                <td><?php echo htmlspecialchars($i['nombres'] . ' ' . $i['apellidos']); ?></td>
                                                <td class="small text-muted"><?php echo htmlspecialchars($i['correo']); ?></td>
                                                <td><?php echo htmlspecialchars($i['horario']); ?></td>
                                                <td><?php echo htmlspecialchars($i['especialidad']); ?></td>
                                                <td><?php echo htmlspecialchars($i['profesor_nombre'] ?? 'Sin asignar'); ?></td>
                                                <td class="text-end">
                                                    <a href="inscripciones.php?editar=<?php echo $i['id']; ?>" class="btn btn-sm btn-outline-primary"><i class="fas fa-edit"></i></a>
                                                    <form action="inscripciones.php" method="POST" class="d-inline" onsubmit="return confirm('¿Eliminar esta inscripción?');">
                                                        <input type="hidden" name="accion" value="eliminar">
                                                        <input type="hidden" name="id" value="<?php echo $i['id']; ?>">
                                                        <button type="submit" class="btn btn-sm btn-outline-danger"><i class="fas fa-trash-alt"></i></button>
                                                    </form>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <?php $primero = false; endforeach; ?>
                        </div>
                        <?php endif; ?>
                    </div>
                </main>
                <footer class="py-4 bg-light mt-auto">
                    <div class="container-fluid px-4 text-muted small">Copyright &copy; PRISMA Capacitación 2026</div>
                </footer>
            </div>
        </div>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
        <script src="../js/scripts.js"></script>
    </body>
</html>
