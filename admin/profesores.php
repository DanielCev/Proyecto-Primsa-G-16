<?php
session_start();
require_once '../php/conexion.php';
require_once '../php/auth.php';
require_once '../php/helpers.php';
require_once '../models/ProfesorModel.php';
require_once '../models/CursoModel.php';

requireAdmin('../');

$profesorModel = new ProfesorModel($conexion);
$cursoModel = new CursoModel($conexion);

// Los cursos asignables ahora vienen del catálogo (admin/cursos.php), ya no
// estan fijos en el código: cualquier curso nuevo que se cree ahí aparece aquí.
$cursosDisponibles = $cursoModel->categoriasExistentes();
$cursosCatalogo = $cursoModel->listarTodos(); // para la seccion "Asignar profesor a un curso"

$mensaje = '';
$tipoAlerta = 'success';

// ---- CONTROLADOR: Crear / Actualizar ----
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['accion'] ?? '') === 'guardar') {
    $id = (int) ($_POST['id'] ?? 0);
    $datos = [
        'nombre'       => trim($_POST['nombre'] ?? ''),
        'curso'        => $_POST['curso'] ?? '',
        'cupo_maximo'  => (int) ($_POST['cupo_maximo'] ?? 25),
        'fecha_inicio' => $_POST['fecha_inicio'] ?? null,
        'fecha_fin'    => $_POST['fecha_fin'] ?? null,
    ];

    if ($datos['nombre'] === '' || !in_array($datos['curso'], $cursosDisponibles, true)) {
        $mensaje = 'Nombre y curso son obligatorios (el curso debe existir en el Catálogo de Cursos).';
        $tipoAlerta = 'danger';
    } elseif (!duracionValida($datos['fecha_inicio'], $datos['fecha_fin'])) {
        // Cada curso debe durar como mínimo MESES_MINIMOS meses
        $mensaje = 'Cada curso dura mínimo ' . MESES_MINIMOS . ' meses: revisa las fechas de inicio y fin.';
        $tipoAlerta = 'danger';
    } elseif ($id > 0
        && ($profActual = $profesorModel->buscarPorId($id))
        && $profActual['curso'] !== $datos['curso']
        && $profesorModel->tieneEstudiantesAsignados($id)) {
        $mensaje = 'No se puede cambiar el curso de este profesor: tiene ' . $profesorModel->contarEstudiantes($id)
                 . ' estudiante(s) inscritos en ' . $profActual['curso'] . '. Reasígnalos primero desde Inscripciones.';
        $tipoAlerta = 'danger';
    } else {
        try {
            if ($id > 0) {
                $profesorModel->actualizar($id, $datos);
                $idGuardado = $id;
            } else {
                $idGuardado = $profesorModel->crear($datos);
            }

            // ---- Manejo de la foto del profesor (opcional) ----
            if (isset($_FILES['foto']) && $_FILES['foto']['error'] !== UPLOAD_ERR_NO_FILE) {
                if ($_FILES['foto']['error'] === UPLOAD_ERR_OK) {
                    $extensionesPermitidas = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
                    $info = pathinfo($_FILES['foto']['name']);
                    $extension = strtolower($info['extension'] ?? '');

                    if (in_array($extension, $extensionesPermitidas) && $_FILES['foto']['size'] <= 5 * 1024 * 1024) {
                        $dirSubida = '../uploads/';
                        if (!file_exists($dirSubida)) {
                            mkdir($dirSubida, 0755, true);
                        }
                        $nombreFoto = 'profesor_' . $idGuardado . '_' . time() . '.' . $extension;
                        if (move_uploaded_file($_FILES['foto']['tmp_name'], $dirSubida . $nombreFoto)) {
                            @chmod($dirSubida . $nombreFoto, 0644);
                            $profesorModel->actualizarFoto($idGuardado, $nombreFoto);
                        }
                    }
                }
            }

            $mensaje = $id > 0 ? 'Profesor actualizado correctamente.' : 'Profesor creado correctamente.';
            header("Location: profesores.php?status=ok&msg=" . urlencode($mensaje));
            exit();
        } catch (PDOException $e) {
            $mensaje = 'Error al guardar: ' . $e->getMessage();
            $tipoAlerta = 'danger';
        }
    }
}

// ---- CONTROLADOR: Asignar un profesor existente a un curso ----
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['accion'] ?? '') === 'asignar') {
    $profId = (int) ($_POST['profesor_id'] ?? 0);
    $cursoSel = $_POST['curso'] ?? '';
    $inicio = trim($_POST['fecha_inicio'] ?? '');
    $fin = trim($_POST['fecha_fin'] ?? '');
    $prof = $profesorModel->buscarPorId($profId);

    $error = '';
    if (!$prof) {
        $error = 'Selecciona un profesor válido.';
    } elseif (!in_array($cursoSel, $cursosDisponibles, true)) {
        $error = 'Selecciona un curso válido del Catálogo de Cursos.';
    } elseif ($inicio !== '' && $fin !== '' && $fin < $inicio) {
        $error = 'La fecha de fin no puede ser anterior a la fecha de inicio.';
    } elseif (!duracionValida($inicio, $fin)) {
        $error = 'Cada curso dura mínimo ' . MESES_MINIMOS . ' meses: revisa las fechas de inicio y fin.';
    } elseif ($prof['curso'] !== $cursoSel && $profesorModel->tieneEstudiantesAsignados($profId)) {
        $error = $prof['nombre'] . ' tiene ' . $profesorModel->contarEstudiantes($profId)
               . ' estudiante(s) inscritos en ' . $prof['curso'] . ', así que no puede pasar a otro curso. Reasígnalos primero desde Inscripciones.';
    }

    if ($error !== '') {
        header("Location: profesores.php?status=error&msg=" . urlencode($error));
        exit();
    }

    $cursoAnterior = $prof['curso'];
    $profesorModel->asignarACurso($profId, $cursoSel, $inicio, $fin);

    $msg = $prof['nombre'] . ' quedó asignado a ' . $cursoSel . '.';
    // Aviso si el curso que dejó se quedó sin ningún profesor
    if ($cursoAnterior !== $cursoSel && empty($profesorModel->listarPorCurso($cursoAnterior))) {
        $msg .= ' Atención: ' . $cursoAnterior . ' se quedó sin profesores.';
    }
    header("Location: profesores.php?status=ok&msg=" . urlencode($msg));
    exit();
}

// ---- CONTROLADOR: Eliminar ----
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['accion'] ?? '') === 'eliminar') {
    $id = (int) ($_POST['id'] ?? 0);
    if ($profesorModel->tieneEstudiantesAsignados($id)) {
        header("Location: profesores.php?status=error&msg=" . urlencode('No se puede eliminar: tiene estudiantes asignados. Reasígnalos primero desde Inscripciones.'));
        exit();
    }
    $profesorModel->eliminar($id);
    header("Location: profesores.php?status=ok&msg=" . urlencode('Profesor eliminado correctamente.'));
    exit();
}

if (($_GET['status'] ?? '') === 'ok') { $mensaje = $_GET['msg'] ?? 'Operación exitosa.'; $tipoAlerta = 'success'; }
if (($_GET['status'] ?? '') === 'error') { $mensaje = $_GET['msg'] ?? 'Ocurrió un error.'; $tipoAlerta = 'danger'; }

// Si viene ?editar=ID cargamos ese profesor para el formulario
$profesorEditar = null;
if (isset($_GET['editar'])) {
    $profesorEditar = $profesorModel->buscarPorId((int) $_GET['editar']);
}

$profesores = $profesorModel->listarTodos();

$profesoresPorCurso = [];
foreach ($profesores as $p) {
    $profesoresPorCurso[$p['curso']][] = $p;
}
$cursoPreseleccionado = $_GET['asignar'] ?? '';
?>
<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <title>Profesores - Sistema Prisma</title>
        <link rel="icon" type="image/x-icon" href="../img/Logo.ico" />
        <link href="../css/styles.css?v=5" rel="stylesheet" />
        <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
    </head>
    <body class="sb-nav-fixed">
        <?php $rutaBase = '../'; require '../partials/navbar.php'; ?>
        <div id="layoutSidenav">
            <div id="layoutSidenav_nav">
                <?php $rutaBase = '../'; $activo = 'admin_profesores'; require '../partials/sidebar.php'; ?>
            </div>
            <div id="layoutSidenav_content">
                <main>
                    <div class="container-fluid px-4">
                        <h1 class="mt-4">Gestión de Profesores</h1>
                        <ol class="breadcrumb mb-4">
                            <li class="breadcrumb-item"><a href="index.php">Administración</a></li>
                            <li class="breadcrumb-item active">Profesores</li>
                        </ol>

                        <?php if ($mensaje): ?>
                        <div class="alert alert-<?php echo $tipoAlerta; ?> alert-dismissible fade show" role="alert">
                            <?php echo htmlspecialchars($mensaje); ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                        <?php endif; ?>

                        <?php if (empty($cursosDisponibles)): ?>
                        <div class="alert alert-warning">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            Aún no hay cursos en el <a href="cursos.php">Catálogo de Cursos</a>. Crea uno primero para poder asignarle un profesor.
                        </div>
                        <?php endif; ?>

                        <!-- Formulario Crear / Editar -->
                        <div class="card mb-4 shadow-sm">
                            <div class="card-header">
                                <i class="fas fa-<?php echo $profesorEditar ? 'edit' : 'plus'; ?> me-1"></i>
                                <?php echo $profesorEditar ? 'Editar Profesor' : 'Nuevo Profesor'; ?>
                            </div>
                            <div class="card-body">
                                <form method="POST" action="profesores.php" enctype="multipart/form-data" class="row g-3">
                                    <input type="hidden" name="accion" value="guardar">
                                    <input type="hidden" name="id" value="<?php echo $profesorEditar['id'] ?? 0; ?>">
                                    <div class="col-md-3">
                                        <label class="form-label">Nombre completo</label>
                                        <input type="text" name="nombre" class="form-control" required
                                            value="<?php echo htmlspecialchars($profesorEditar['nombre'] ?? ''); ?>">
                                    </div>
                                    <div class="col-md-2">
                                        <label class="form-label">Curso</label>
                                        <select name="curso" class="form-select" required>
                                            <option value="">Seleccione...</option>
                                            <?php foreach ($cursosDisponibles as $c): ?>
                                            <option value="<?php echo htmlspecialchars($c); ?>" <?php echo (($profesorEditar['curso'] ?? '') === $c) ? 'selected' : ''; ?>><?php echo htmlspecialchars($c); ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <div class="col-md-2">
                                        <label class="form-label">Cupo máximo</label>
                                        <input type="number" name="cupo_maximo" min="1" class="form-control"
                                            value="<?php echo htmlspecialchars($profesorEditar['cupo_maximo'] ?? 25); ?>">
                                    </div>
                                    <div class="col-md-2">
                                        <label class="form-label">Fecha inicio</label>
                                        <input type="date" name="fecha_inicio" class="form-control"
                                            value="<?php echo htmlspecialchars($profesorEditar['fecha_inicio'] ?? ''); ?>">
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label">Fecha fin</label>
                                        <input type="date" name="fecha_fin" class="form-control"
                                            value="<?php echo htmlspecialchars($profesorEditar['fecha_fin'] ?? ''); ?>">
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label">Foto del profesor</label>
                                        <input type="file" name="foto" class="form-control" accept="image/*">
                                        <?php if (!empty($profesorEditar['foto'])): ?>
                                        <div class="form-text">
                                            Foto actual: <img src="<?php echo htmlspecialchars(fotoUsuario($profesorEditar['foto'])); ?>" style="height:40px;width:40px;object-fit:cover;border-radius:50%;" class="ms-2">
                                            (sube una nueva solo si quieres reemplazarla)
                                        </div>
                                        <?php endif; ?>
                                    </div>

                                    <div class="col-12">
                                        <button type="submit" class="btn btn-dark"><i class="fas fa-save me-1"></i> <?php echo $profesorEditar ? 'Actualizar' : 'Crear'; ?></button>
                                        <?php if ($profesorEditar): ?>
                                        <a href="profesores.php" class="btn btn-outline-secondary">Cancelar edición</a>
                                        <?php endif; ?>
                                    </div>
                                </form>
                            </div>
                        </div>

                        <!-- Asignar un profesor existente a un curso -->
                        <div class="card mb-4 shadow-sm" id="asignar">
                            <div class="card-header"><i class="fas fa-link me-1"></i> Asignar profesor a un curso</div>
                            <div class="card-body">
                                <?php if (empty($cursosCatalogo) || empty($profesores)): ?>
                                    <p class="text-muted mb-0">Necesitas al menos un curso en el Catálogo y un profesor registrado para poder asignar.</p>
                                <?php else: ?>
                                <form method="POST" action="profesores.php" class="row g-3 align-items-end">
                                    <input type="hidden" name="accion" value="asignar">
                                    <div class="col-md-3">
                                        <label class="form-label">Curso</label>
                                        <select name="curso" class="form-select" required>
                                            <option value="">Seleccione...</option>
                                            <?php foreach ($cursosCatalogo as $cc): ?>
                                            <option value="<?php echo htmlspecialchars($cc['categoria']); ?>" <?php echo ($cursoPreseleccionado === $cc['categoria']) ? 'selected' : ''; ?>>
                                                <?php echo htmlspecialchars($cc['nombre'] . ' (' . $cc['categoria'] . ')' . ($cc['activo'] ? '' : ' - inactivo')); ?>
                                            </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label">Profesor</label>
                                        <select name="profesor_id" class="form-select" required>
                                            <option value="">Seleccione...</option>
                                            <?php foreach ($profesores as $p): ?>
                                            <option value="<?php echo (int) $p['id']; ?>">
                                                <?php echo htmlspecialchars($p['nombre'] . ' — actual: ' . $p['curso'] . ' (' . (int) $p['ocupados'] . ' estudiantes)'); ?>
                                            </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <div class="col-md-2">
                                        <label class="form-label">Fecha inicio</label>
                                        <input type="date" name="fecha_inicio" class="form-control">
                                    </div>
                                    <div class="col-md-2">
                                        <label class="form-label">Fecha fin</label>
                                        <input type="date" name="fecha_fin" class="form-control">
                                    </div>
                                    <div class="col-md-2">
                                        <button type="submit" class="btn btn-dark w-100"><i class="fas fa-user-check me-1"></i> Asignar</button>
                                    </div>
                                    <div class="col-12">
                                        <div class="form-text">
                                            Un profesor atiende un solo curso a la vez: al asignarlo a otro curso, deja el anterior.
                                            Las fechas son opcionales; si las dejas vacías se conservan las que ya tiene el profesor.
                                        </div>
                                    </div>
                                </form>

                                <hr>
                                <h6 class="mb-3">Profesores por curso</h6>
                                <div class="table-responsive">
                                    <table class="table table-sm align-middle mb-0">
                                        <thead>
                                            <tr><th>Curso</th><th>Profesores asignados</th><th>Cupos libres</th><th>Estado</th><th class="text-end">Acción</th></tr>
                                        </thead>
                                        <tbody>
                                        <?php foreach ($cursosCatalogo as $cc):
                                            $cat = $cc['categoria'];
                                            $colorC = colorParaCurso($cat);
                                            $profsC = $profesoresPorCurso[$cat] ?? [];
                                            $libres = 0;
                                            foreach ($profsC as $pc) { $libres += max(0, (int) $pc['cupo_maximo'] - (int) $pc['ocupados']); }
                                        ?>
                                            <tr>
                                                <td>
                                                    <?php echo htmlspecialchars($cc['nombre']); ?>
                                                    <span class="badge ms-1" style="background:<?php echo $colorC; ?>;"><?php echo htmlspecialchars($cat); ?></span>
                                                    <?php if (!$cc['activo']): ?><span class="badge bg-secondary">Inactivo</span><?php endif; ?>
                                                </td>
                                                <td>
                                                    <?php if (empty($profsC)): ?>
                                                        <span class="text-muted">—</span>
                                                    <?php else: ?>
                                                        <?php echo htmlspecialchars(implode(', ', array_column($profsC, 'nombre'))); ?>
                                                    <?php endif; ?>
                                                </td>
                                                <td><?php echo empty($profsC) ? '—' : $libres; ?></td>
                                                <td>
                                                    <?php if (empty($profsC)): ?>
                                                        <span class="badge bg-warning text-dark">Sin profesor</span>
                                                    <?php else: ?>
                                                        <span class="badge bg-success"><?php echo count($profsC); ?> profesor<?php echo count($profsC) > 1 ? 'es' : ''; ?></span>
                                                    <?php endif; ?>
                                                </td>
                                                <td class="text-end">
                                                    <a href="profesores.php?asignar=<?php echo urlencode($cat); ?>#asignar" class="btn btn-sm btn-outline-primary"><i class="fas fa-user-plus me-1"></i> Asignar</a>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                                <?php endif; ?>
                            </div>
                        </div>

                        <!-- Listado -->
                        <div class="card shadow-sm">
                            <div class="card-header"><i class="fas fa-table me-1"></i> Lista de Profesores</div>
                            <div class="card-body table-responsive">
                                <table class="table table-hover align-middle">
                                    <thead>
                                        <tr>
                                            <th>Foto</th><th>Nombre</th><th>Curso</th><th>Cupo</th><th>Ocupados</th><th>Inicio</th><th>Fin</th><th class="text-end">Acciones</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    <?php foreach ($profesores as $p): $color = colorParaCurso($p['curso']); ?>
                                        <tr>
                                            <td><img src="<?php echo htmlspecialchars(fotoUsuario($p['foto'])); ?>" style="width:40px;height:40px;object-fit:cover;border-radius:50%;border:2px solid <?php echo $color; ?>;"></td>
                                            <td><?php echo htmlspecialchars($p['nombre']); ?></td>
                                            <td><span class="badge" style="background:<?php echo $color; ?>;"><?php echo htmlspecialchars($p['curso']); ?></span></td>
                                            <td><?php echo (int) $p['cupo_maximo']; ?></td>
                                            <td><?php echo (int) $p['ocupados']; ?></td>
                                            <td><?php echo htmlspecialchars($p['fecha_inicio'] ?? '—'); ?></td>
                                            <td><?php echo htmlspecialchars($p['fecha_fin'] ?? '—'); ?></td>
                                            <td class="text-end">
                                                <a href="profesores.php?editar=<?php echo $p['id']; ?>" class="btn btn-sm btn-outline-primary"><i class="fas fa-edit"></i></a>
                                                <form action="profesores.php" method="POST" class="d-inline" onsubmit="return confirm('¿Eliminar a este profesor?');">
                                                    <input type="hidden" name="accion" value="eliminar">
                                                    <input type="hidden" name="id" value="<?php echo $p['id']; ?>">
                                                    <button type="submit" class="btn btn-sm btn-outline-danger"><i class="fas fa-trash-alt"></i></button>
                                                </form>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                    <?php if (empty($profesores)): ?>
                                        <tr><td colspan="8" class="text-center text-muted py-4">No hay profesores registrados.</td></tr>
                                    <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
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
