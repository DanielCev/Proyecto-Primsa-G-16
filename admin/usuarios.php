<?php
session_start();
require_once '../php/conexion.php';
require_once '../php/auth.php';
require_once '../models/UsuarioModel.php';

requireAdmin('../');

$usuarioModel = new UsuarioModel($conexion);
$mensaje = '';
$tipoAlerta = 'success';

// ---- CONTROLADOR: Cambiar rol (Update) ----
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['accion'] ?? '') === 'cambiar_rol') {
    $id = (int) ($_POST['id'] ?? 0);
    $nuevoRol = $_POST['rol'] ?? 'estudiante';

    $objetivo = $usuarioModel->buscarPorId($id);
    if ($objetivo && $objetivo['rol'] === 'admin' && $nuevoRol !== 'admin' && $usuarioModel->contarAdmins() <= 1) {
        header("Location: usuarios.php?status=error&msg=" . urlencode('No puedes quitar el rol admin al único administrador.'));
        exit();
    }

    $usuarioModel->actualizarRol($id, $nuevoRol);
    header("Location: usuarios.php?status=ok&msg=" . urlencode('Rol actualizado correctamente.'));
    exit();
}

// ---- CONTROLADOR: Eliminar (Delete) ----
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['accion'] ?? '') === 'eliminar') {
    $id = (int) ($_POST['id'] ?? 0);

    if ($id === (int) $_SESSION['usuario_id']) {
        header("Location: usuarios.php?status=error&msg=" . urlencode('No puedes eliminar tu propia cuenta desde aquí; usa "Mi Perfil".'));
        exit();
    }

    $objetivo = $usuarioModel->buscarPorId($id);
    if ($objetivo && $objetivo['rol'] === 'admin' && $usuarioModel->contarAdmins() <= 1) {
        header("Location: usuarios.php?status=error&msg=" . urlencode('No puedes eliminar al único administrador.'));
        exit();
    }

    $usuarioModel->eliminar($id);
    header("Location: usuarios.php?status=ok&msg=" . urlencode('Usuario eliminado correctamente.'));
    exit();
}

if (($_GET['status'] ?? '') === 'ok') { $mensaje = $_GET['msg'] ?? 'Operación exitosa.'; $tipoAlerta = 'success'; }
if (($_GET['status'] ?? '') === 'error') { $mensaje = $_GET['msg'] ?? 'Ocurrió un error.'; $tipoAlerta = 'danger'; }

$usuarios = $usuarioModel->listarTodos();
?>
<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <title>Usuarios - Sistema Prisma</title>
        <link rel="icon" type="image/x-icon" href="../img/Logo.ico" />
        <link href="../css/styles.css?v=4" rel="stylesheet" />
        <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
    </head>
    <body class="sb-nav-fixed">
        <?php $rutaBase = '../'; require '../partials/navbar.php'; ?>
        <div id="layoutSidenav">
            <div id="layoutSidenav_nav">
                <?php $rutaBase = '../'; $activo = 'admin_usuarios'; require '../partials/sidebar.php'; ?>
            </div>
            <div id="layoutSidenav_content">
                <main>
                    <div class="container-fluid px-4">
                        <h1 class="mt-4">Gestión de Usuarios</h1>
                        <ol class="breadcrumb mb-4">
                            <li class="breadcrumb-item"><a href="index.php">Administración</a></li>
                            <li class="breadcrumb-item active">Usuarios</li>
                        </ol>

                        <?php if ($mensaje): ?>
                        <div class="alert alert-<?php echo $tipoAlerta; ?> alert-dismissible fade show" role="alert">
                            <?php echo htmlspecialchars($mensaje); ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                        <?php endif; ?>

                        <div class="card shadow-sm">
                            <div class="card-header"><i class="fas fa-table me-1"></i> Lista de Usuarios Registrados</div>
                            <div class="card-body table-responsive">
                                <table class="table table-hover align-middle">
                                    <thead><tr><th>Nombre</th><th>Correo</th><th>Cédula</th><th>Rol</th><th>Registrado</th><th class="text-end">Acciones</th></tr></thead>
                                    <tbody>
                                    <?php foreach ($usuarios as $u): ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($u['nombres'] . ' ' . $u['apellidos']); ?></td>
                                            <td><?php echo htmlspecialchars($u['correo']); ?></td>
                                            <td><?php echo htmlspecialchars($u['cedula']); ?></td>
                                            <td>
                                                <form action="usuarios.php" method="POST" class="d-flex align-items-center gap-2">
                                                    <input type="hidden" name="accion" value="cambiar_rol">
                                                    <input type="hidden" name="id" value="<?php echo $u['id']; ?>">
                                                    <select name="rol" class="form-select form-select-sm" style="width:auto" onchange="this.form.submit()" <?php echo ((int) $u['id'] === (int) $_SESSION['usuario_id']) ? 'disabled title="No puedes cambiar tu propio rol"' : ''; ?>>
                                                        <option value="estudiante" <?php echo $u['rol'] === 'estudiante' ? 'selected' : ''; ?>>Estudiante</option>
                                                        <option value="admin" <?php echo $u['rol'] === 'admin' ? 'selected' : ''; ?>>Administrador</option>
                                                    </select>
                                                </form>
                                            </td>
                                            <td class="small text-muted"><?php echo htmlspecialchars($u['fecha_registro']); ?></td>
                                            <td class="text-end">
                                                <?php if ((int) $u['id'] !== (int) $_SESSION['usuario_id']): ?>
                                                <form action="usuarios.php" method="POST" class="d-inline" onsubmit="return confirm('¿Eliminar a este usuario? Se borrarán también sus inscripciones.');">
                                                    <input type="hidden" name="accion" value="eliminar">
                                                    <input type="hidden" name="id" value="<?php echo $u['id']; ?>">
                                                    <button type="submit" class="btn btn-sm btn-outline-danger"><i class="fas fa-trash-alt"></i></button>
                                                </form>
                                                <?php else: ?>
                                                <span class="badge bg-light text-dark">Tú</span>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                    <?php if (empty($usuarios)): ?>
                                        <tr><td colspan="6" class="text-center text-muted py-4">No hay usuarios registrados.</td></tr>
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
