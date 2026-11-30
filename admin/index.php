<?php
session_start();
require_once '../php/conexion.php';
require_once '../php/auth.php';
require_once '../models/PagoModel.php';

requireAdmin('../');

$totalUsuarios = (int) $conexion->query("SELECT COUNT(*) FROM usuarios WHERE rol = 'estudiante'")->fetchColumn();
$totalProfesores = (int) $conexion->query("SELECT COUNT(*) FROM profesores")->fetchColumn();
$totalCursos = (int) $conexion->query("SELECT COUNT(*) FROM cursos_catalogo")->fetchColumn();
$totalInscripciones = (int) $conexion->query("SELECT COUNT(*) FROM inscripciones")->fetchColumn();
// Resumen de pagos (cuota mensual de $40)
$resumenPagos = (new PagoModel($conexion))->resumen();
?>
<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <title>Panel de Administración - Sistema Prisma</title>
        <link rel="icon" type="image/x-icon" href="../img/Logo.ico" />
        <link href="../css/styles.css?v=4" rel="stylesheet" />
        <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
    </head>
    <body class="sb-nav-fixed">
        <?php $rutaBase = '../'; require '../partials/navbar.php'; ?>
        <div id="layoutSidenav">
            <div id="layoutSidenav_nav">
                <?php $rutaBase = '../'; $activo = 'admin_dashboard'; require '../partials/sidebar.php'; ?>
            </div>
            <div id="layoutSidenav_content">
                <main>
                    <div class="container-fluid px-4">
                        <h1 class="mt-4">Panel de Administración</h1>
                        <ol class="breadcrumb mb-4">
                            <li class="breadcrumb-item"><a href="../index.php">Inicio</a></li>
                            <li class="breadcrumb-item active">Administración</li>
                        </ol>

                        <div class="row">
                            <div class="col-xl-3 col-md-6">
                                <div class="card bg-primary text-white mb-4 shadow-sm">
                                    <div class="card-body"><h2 class="mb-0"><?php echo $totalUsuarios; ?></h2><small>Estudiantes registrados</small></div>
                                    <a class="card-footer text-white small d-flex justify-content-between text-decoration-none" href="usuarios.php">Gestionar <i class="fas fa-angle-right"></i></a>
                                </div>
                            </div>
                            <div class="col-xl-3 col-md-6">
                                <div class="card bg-success text-white mb-4 shadow-sm">
                                    <div class="card-body"><h2 class="mb-0"><?php echo $totalProfesores; ?></h2><small>Profesores</small></div>
                                    <a class="card-footer text-white small d-flex justify-content-between text-decoration-none" href="profesores.php">Gestionar <i class="fas fa-angle-right"></i></a>
                                </div>
                            </div>
                            <div class="col-xl-3 col-md-6">
                                <div class="card bg-belleza mb-4 shadow-sm">
                                    <div class="card-body"><h2 class="mb-0"><?php echo $totalCursos; ?></h2><small>Cursos en catálogo</small></div>
                                    <a class="card-footer text-white small d-flex justify-content-between text-decoration-none" href="cursos.php">Gestionar <i class="fas fa-angle-right"></i></a>
                                </div>
                            </div>
                            <div class="col-xl-3 col-md-6">
                                <div class="card bg-dark text-white mb-4 shadow-sm">
                                    <div class="card-body"><h2 class="mb-0"><?php echo $totalInscripciones; ?></h2><small>Inscripciones totales</small></div>
                                    <a class="card-footer text-white small d-flex justify-content-between text-decoration-none" href="inscripciones.php">Gestionar <i class="fas fa-angle-right"></i></a>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-xl-4 col-md-6">
                                <div class="card bg-success text-white mb-4 shadow-sm">
                                    <div class="card-body"><h2 class="mb-0">$<?php echo number_format($resumenPagos['recaudado'], 2); ?></h2><small>Total recaudado (<?php echo $resumenPagos['pagados']; ?> cuotas pagadas)</small></div>
                                    <a class="card-footer text-white small d-flex justify-content-between text-decoration-none" href="pagos.php">Ver pagos <i class="fas fa-angle-right"></i></a>
                                </div>
                            </div>
                            <div class="col-xl-4 col-md-6">
                                <div class="card bg-warning mb-4 shadow-sm">
                                    <div class="card-body"><h2 class="mb-0"><?php echo $resumenPagos['pendientes']; ?></h2><small>Cuotas pendientes ($<?php echo number_format($resumenPagos['por_cobrar'], 2); ?> por cobrar)</small></div>
                                    <a class="card-footer small d-flex justify-content-between text-decoration-none text-dark" href="pagos.php?estado=pendiente">Ver pendientes <i class="fas fa-angle-right"></i></a>
                                </div>
                            </div>
                        </div>

                        <div class="card border-0 shadow-sm mb-4">
                            <div class="card-body bg-light border-start border-dark border-4 rounded-end">
                                <h6 class="fw-bold"><i class="fas fa-info-circle me-2"></i>Bienvenido, <?php echo htmlspecialchars($_SESSION['usuario_nombre']); ?></h6>
                                <p class="text-muted small mb-0 mt-2">Desde aquí puedes administrar usuarios, profesores, el catálogo de cursos y las inscripciones de toda la plataforma.</p>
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
