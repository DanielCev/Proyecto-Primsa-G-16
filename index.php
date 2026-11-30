<?php
session_start();
require_once 'php/conexion.php';
require_once 'php/helpers.php';

// Validacion estricta de sesion activa (reemplaza la validacion por localStorage)
if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit();
}

// Traer datos reales del usuario desde la base de datos
$stmt = $conexion->prepare("SELECT * FROM usuarios WHERE id = :id");
$stmt->execute([':id' => $_SESSION['usuario_id']]);
$usuario = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$usuario) {
    session_destroy();
    header("Location: login.php");
    exit();
}

$nombreCompleto = $usuario['nombres'] . ' ' . $usuario['apellidos'];

// Tarjetas de cursos: salen del Catalogo de Cursos (activos), asi un curso nuevo aparece solo.
// Los 3 cursos originales conservan su color de tarjeta de siempre.
$cursosPanel = cursosActivosCatalogo($conexion);
$clasesTarjetaFija = [
    'Panadería' => 'bg-primary text-white',
    'Belleza'   => 'bg-belleza',
    'Farmacia'  => 'bg-success text-white',
];
?>
<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="utf-8" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <title>Panel Principal - Sistema Prisma</title>
        <link rel="icon" type="image/x-icon" href="img/Logo.ico" />
        <link href="css/styles.css?v=4" rel="stylesheet" />
        <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
    </head>
    <body class="sb-nav-fixed">
        <!-- Navbar Superior -->
        <?php $rutaBase = ''; require 'partials/navbar.php'; ?>
        <div id="layoutSidenav">
            <!-- Menú Lateral (compartido por todas las paginas) -->
            <div id="layoutSidenav_nav">
                <?php $rutaBase = ''; $activo = 'inicio'; require 'partials/sidebar.php'; ?>
            </div>

            <!-- Contenido Principal -->
            <div id="layoutSidenav_content">
                <main>
                    <div class="container-fluid px-4">
                        <h1 class="mt-4">Panel de Control</h1>
                        <ol class="breadcrumb mb-4">
                            <li class="breadcrumb-item active">Inicio / Resumen</li>
                        </ol>

                        <!-- Tarjetas de Ofertas Académicas -->
                        <div class="row">
                            <?php if (empty($cursosPanel)): ?>
                            <div class="col-12">
                                <div class="alert alert-secondary shadow-sm">Por ahora no hay cursos disponibles.</div>
                            </div>
                            <?php endif; ?>
                            <?php foreach ($cursosPanel as $cp):
                                $cat = $cp['categoria'];
                                $claseTarjeta = $clasesTarjetaFija[$cat] ?? 'text-white';
                                $estiloTarjeta = isset($clasesTarjetaFija[$cat]) ? '' : 'background-color:' . colorParaCurso($cat) . ' !important;';
                            ?>
                            <div class="col-xl-4 col-md-6">
                                <div class="card <?php echo $claseTarjeta; ?> mb-4 shadow-sm" style="<?php echo htmlspecialchars($estiloTarjeta); ?>">
                                    <div class="card-body d-flex align-items-center justify-content-between">
                                        <div>
                                            <h5 class="mb-0"><?php echo htmlspecialchars($cp['nombre']); ?></h5>
                                            <small><?php echo htmlspecialchars($cp['descripcion'] ?? ''); ?></small>
                                        </div>
                                        <i class="fas <?php echo htmlspecialchars(iconoParaCurso($cat)); ?> fa-2x opacity-50"></i>
                                    </div>
                                    <div class="card-footer d-flex align-items-center justify-content-between small">
                                        <a class="small text-white stretched-link text-decoration-none" href="<?php echo htmlspecialchars(urlPaginaCurso($cat, '')); ?>">Ver detalles del curso</a>
                                        <div class="text-white"><i class="fas fa-angle-right"></i></div>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>

                        <!-- Sección de Bienvenida Informativa -->
                        <div class="card mb-4 border-0 shadow-sm">
                            <div class="card-body bg-light border-start border-dark border-4 rounded-end">
                                <h6 class="fw-bold"><i class="fas fa-bullhorn me-2 text-dark"></i>Bienvenidos al Sistema de Gestión de Capacitaciones PRISMA</h6>
                                <p class="text-muted small mb-0 mt-2">
                                    Desde este panel podrás explorar las diferentes ofertas académicas disponibles en nuestro centro técnico, realizar tus solicitudes de inscripción y actualizar tus datos reales de manera segura a través de tu pestaña de configuración personal.
                                </p>
                            </div>
                        </div>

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
        <script src="js/scripts.js"></script>
    </body>
</html>
