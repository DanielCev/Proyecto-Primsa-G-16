<?php
// admin/pagos.php
// Módulo de pagos: registra la cuota mensual de cada alumno y lista todos los pagos.

session_start();
require_once '../php/conexion.php';
require_once '../php/auth.php';
require_once '../php/helpers.php';
require_once '../models/PagoModel.php';

requireAdmin('../');

$pagoModel = new PagoModel($conexion);
$mensaje = '';
$tipoAlerta = 'success';

// ---- CONTROLADOR: registrar el pago de la próxima cuota ----
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['accion'] ?? '') === 'registrar') {
    $inscripcionId = (int) ($_POST['inscripcion_id'] ?? 0);
    $metodo = $_POST['metodo_pago'] ?? '';
    $fecha = $_POST['fecha_pago'] ?? date('Y-m-d');
    // La fecha de pago no puede ser futura
    if ($fecha > date('Y-m-d')) {
        $fecha = date('Y-m-d');
    }
    $error = $pagoModel->registrar($inscripcionId, $metodo, $fecha);
    if ($error === '') {
        header("Location: pagos.php?status=ok&msg=" . urlencode('Pago registrado correctamente.'));
    } else {
        header("Location: pagos.php?status=error&msg=" . urlencode($error));
    }
    exit();
}

// ---- CONTROLADOR: eliminar un pago ----
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['accion'] ?? '') === 'eliminar') {
    $pagoModel->eliminar((int) ($_POST['id'] ?? 0));
    header("Location: pagos.php?status=ok&msg=" . urlencode('Pago eliminado.'));
    exit();
}

if (($_GET['status'] ?? '') === 'ok') { $mensaje = $_GET['msg'] ?? 'Operación exitosa.'; }
if (($_GET['status'] ?? '') === 'error') { $mensaje = $_GET['msg'] ?? 'Ocurrió un error.'; $tipoAlerta = 'danger'; }

// Filtro por estado (opcional)
$filtro = $_GET['estado'] ?? '';
$filtro = in_array($filtro, ['pagado', 'pendiente'], true) ? $filtro : null;

$resumen = $pagoModel->resumen();
$pagos = $pagoModel->listar($filtro);
$inscripciones = $pagoModel->inscripcionesParaPago();
?>
<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <title>Pagos - Sistema Prisma</title>
        <link rel="icon" type="image/x-icon" href="../img/Logo.ico" />
        <link href="../css/styles.css?v=5" rel="stylesheet" />
        <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
    </head>
    <body class="sb-nav-fixed">
        <?php $rutaBase = '../'; require '../partials/navbar.php'; ?>
        <div id="layoutSidenav">
            <div id="layoutSidenav_nav">
                <?php $rutaBase = '../'; $activo = 'admin_pagos'; require '../partials/sidebar.php'; ?>
            </div>
            <div id="layoutSidenav_content">
                <main>
                    <div class="container-fluid px-4">
                        <h1 class="mt-4">Pagos</h1>
                        <ol class="breadcrumb mb-4">
                            <li class="breadcrumb-item"><a href="index.php">Administración</a></li>
                            <li class="breadcrumb-item active">Pagos</li>
                        </ol>

                        <?php if ($mensaje): ?>
                        <div class="alert alert-<?php echo $tipoAlerta; ?> alert-dismissible fade show" role="alert">
                            <?php echo htmlspecialchars($mensaje); ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                        <?php endif; ?>

                        <!-- Tarjetas de resumen -->
                        <div class="row">
                            <div class="col-xl-3 col-md-6">
                                <div class="card bg-success text-white mb-4 shadow-sm"><div class="card-body">
                                    <h2 class="mb-0">$<?php echo number_format($resumen['recaudado'], 2); ?></h2><small>Total recaudado</small>
                                </div></div>
                            </div>
                            <div class="col-xl-3 col-md-6">
                                <div class="card bg-dark text-white mb-4 shadow-sm"><div class="card-body">
                                    <h2 class="mb-0"><?php echo $resumen['pagados']; ?></h2><small>Cuotas pagadas</small>
                                </div></div>
                            </div>
                            <div class="col-xl-3 col-md-6">
                                <div class="card bg-warning mb-4 shadow-sm"><div class="card-body">
                                    <h2 class="mb-0"><?php echo $resumen['pendientes']; ?></h2><small>Cuotas pendientes</small>
                                </div></div>
                            </div>
                            <div class="col-xl-3 col-md-6">
                                <div class="card bg-danger text-white mb-4 shadow-sm"><div class="card-body">
                                    <h2 class="mb-0">$<?php echo number_format($resumen['por_cobrar'], 2); ?></h2><small>Por cobrar</small>
                                </div></div>
                            </div>
                        </div>

                        <!-- Formulario: registrar pago -->
                        <div class="card mb-4 shadow-sm">
                            <div class="card-header"><i class="fas fa-cash-register me-1"></i> Registrar pago de la cuota mensual</div>
                            <div class="card-body">
                                <form action="pagos.php" method="POST" class="row g-3">
                                    <input type="hidden" name="accion" value="registrar">
                                    <div class="col-md-5">
                                        <label class="form-label">Estudiante y curso</label>
                                        <select name="inscripcion_id" class="form-select" required>
                                            <option value="" selected disabled>Seleccione...</option>
                                            <?php foreach ($inscripciones as $i): $completo = (int) $i['pagadas'] >= (int) $i['total_cuotas']; ?>
                                            <option value="<?php echo $i['id']; ?>" <?php echo $completo ? 'disabled' : ''; ?>>
                                                <?php echo htmlspecialchars($i['apellidos'] . ' ' . $i['nombres'] . ' — ' . $i['curso']
                                                    . ' (' . $i['pagadas'] . '/' . $i['total_cuotas'] . ' cuotas)'); ?>
                                            </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <div class="col-md-2">
                                        <label class="form-label">Monto</label>
                                        <input type="text" class="form-control" value="$<?php echo number_format(PRECIO_MENSUAL, 2); ?>" readonly>
                                    </div>
                                    <div class="col-md-2">
                                        <label class="form-label">Método</label>
                                        <select name="metodo_pago" class="form-select" required>
                                            <option value="efectivo">Efectivo</option>
                                            <option value="transferencia">Transferencia</option>
                                            <option value="tarjeta">Tarjeta</option>
                                        </select>
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label">Fecha de pago</label>
                                        <input type="date" name="fecha_pago" class="form-control" value="<?php echo date('Y-m-d'); ?>" max="<?php echo date('Y-m-d'); ?>" required>
                                    </div>
                                    <div class="col-12">
                                        <button type="submit" class="btn btn-dark"><i class="fas fa-save me-1"></i> Registrar pago</button>
                                        <span class="text-muted small ms-2">Se registra la próxima cuota que le toca pagar a ese estudiante.</span>
                                    </div>
                                </form>
                            </div>
                        </div>

                        <!-- Lista de pagos -->
                        <div class="card shadow-sm mb-4">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <span><i class="fas fa-money-bill-wave me-1"></i> Historial de pagos (<?php echo count($pagos); ?>)</span>
                                <span>
                                    <a class="btn btn-sm <?php echo $filtro === null ? 'btn-dark' : 'btn-outline-dark'; ?>" href="pagos.php">Todos</a>
                                    <a class="btn btn-sm <?php echo $filtro === 'pagado' ? 'btn-dark' : 'btn-outline-dark'; ?>" href="pagos.php?estado=pagado">Pagados</a>
                                    <a class="btn btn-sm <?php echo $filtro === 'pendiente' ? 'btn-dark' : 'btn-outline-dark'; ?>" href="pagos.php?estado=pendiente">Pendientes</a>
                                </span>
                            </div>
                            <div class="card-body table-responsive p-0">
                                <table class="table table-hover align-middle mb-0">
                                    <thead><tr><th>#</th><th>Estudiante</th><th>Curso</th><th>Cuota</th><th>Monto</th><th>Vence</th><th>Estado</th><th>Método</th><th>Fecha de pago</th><th class="text-end">Acción</th></tr></thead>
                                    <tbody>
                                    <?php foreach ($pagos as $p): ?>
                                        <tr>
                                            <td><?php echo $p['id']; ?></td>
                                            <td><?php echo htmlspecialchars(trim($p['nombres'] . ' ' . $p['apellidos'])); ?></td>
                                            <td><?php echo htmlspecialchars($p['curso']); ?></td>
                                            <td><?php echo (int) $p['numero_cuota']; ?></td>
                                            <td>$<?php echo number_format($p['monto'], 2); ?></td>
                                            <td><?php echo htmlspecialchars($p['fecha_vencimiento']); ?></td>
                                            <td><span class="badge bg-<?php echo $p['estado'] === 'pagado' ? 'success' : 'warning text-dark'; ?>"><?php echo ucfirst($p['estado']); ?></span></td>
                                            <td><?php echo htmlspecialchars(ucfirst($p['metodo_pago'] ?? '—')); ?></td>
                                            <td><?php echo $p['fecha_pago'] ? htmlspecialchars(substr($p['fecha_pago'], 0, 10)) : '—'; ?></td>
                                            <td class="text-end">
                                                <form action="pagos.php" method="POST" class="d-inline" onsubmit="return confirm('¿Eliminar este pago?');">
                                                    <input type="hidden" name="accion" value="eliminar">
                                                    <input type="hidden" name="id" value="<?php echo $p['id']; ?>">
                                                    <button type="submit" class="btn btn-sm btn-outline-danger"><i class="fas fa-trash-alt"></i></button>
                                                </form>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                    <?php if (empty($pagos)): ?>
                                        <tr><td colspan="10" class="text-center text-muted py-4">No hay pagos para mostrar.</td></tr>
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
