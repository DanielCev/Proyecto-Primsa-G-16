<?php
session_start();
require_once '../php/conexion.php';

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

$nombreCompleto = trim($usuario['nombres'] . ' ' . $usuario['apellidos']) ?: 'Usuario Prisma';

$fotoPerfil = (!empty($usuario['foto_perfil']) && $usuario['foto_perfil'] !== 'default.png')
    ? '../uploads/' . htmlspecialchars($usuario['foto_perfil'])
    : 'https://cdn-icons-png.flaticon.com/512/3135/3135715.png';

$status = $_GET['status'] ?? '';
$mensaje = '';
$tipoAlerta = 'danger';
if ($status === 'success') {
    $mensaje = '¡Tus cambios han sido guardados correctamente!';
    $tipoAlerta = 'success';
} elseif ($status === 'pass_mismatch') {
    $mensaje = 'Las contraseñas nuevas no coinciden.';
} elseif ($status === 'foto_grande') {
    $mensaje = 'La imagen es demasiado pesada (máximo 5 MB). Tus otros datos sí se guardaron; intenta de nuevo con una foto más liviana.';
} elseif ($status === 'foto_extension') {
    $mensaje = 'Formato de imagen no permitido. Usa JPG, PNG, GIF o WEBP. Tus otros datos sí se guardaron.';
} elseif ($status === 'foto_error') {
    $mensaje = 'No se pudo guardar la foto de perfil (posible problema de permisos en el servidor). Tus otros datos sí se guardaron; contacta al administrador si esto persiste.';
} elseif ($status === 'error') {
    $mensaje = 'Ocurrió un error al guardar los cambios.';
} elseif ($status === 'pass_incorrecta') {
    $mensaje = 'La contraseña ingresada no es correcta. No se eliminó tu cuenta.';
} elseif ($status === 'ultimo_admin') {
    $mensaje = 'No puedes eliminar tu cuenta: eres el único administrador del sistema.';
}
?>
<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="utf-8" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <title>Mi Perfil - Sistema Prisma</title>
        <link rel="icon" type="image/x-icon" href="../img/Logo.ico" />
        <link href="../css/styles.css?v=4" rel="stylesheet" />
        <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
        <style>
            .profile-avatar-container {
                position: relative;
                width: 150px;
                height: 150px;
                margin: 0 auto 20px auto;
            }
            .profile-avatar {
                width: 150px;
                height: 150px;
                object-fit: cover;
                border-radius: 50%;
                border: 4px solid #dfb15b;
            }
            .btn-change-avatar {
                position: absolute;
                bottom: 0;
                right: 0;
                background: #212529;
                color: #fff;
                border-radius: 50%;
                width: 40px;
                height: 40px;
                display: flex;
                align-items: center;
                justify-content: center;
                cursor: pointer;
                border: 2px solid #fff;
                transition: 0.3s;
            }
            .btn-change-avatar:hover {
                background: #dfb15b;
                color: #212529;
            }
        </style>
    </head>
    <body class="sb-nav-fixed">
        <!-- Navbar Superior -->
        <?php $rutaBase = '../'; require '../partials/navbar.php'; ?>
        <div id="layoutSidenav">
            <div id="layoutSidenav_nav">
                <?php $rutaBase = '../'; $activo = 'perfil'; require '../partials/sidebar.php'; ?>
            </div>

            <div id="layoutSidenav_content">
                <main>
                    <div class="container-fluid px-4">
                        <h1 class="mt-4">Mi Perfil de Usuario</h1>
                        <ol class="breadcrumb mb-4">
                            <li class="breadcrumb-item"><a href="../index.php">Inicio</a></li>
                            <li class="breadcrumb-item active">Mi Perfil</li>
                        </ol>

                        <?php if ($mensaje): ?>
                        <div class="alert alert-<?php echo $tipoAlerta; ?> alert-dismissible fade show" role="alert">
                            <i class="fas fa-info-circle me-2"></i> <?php echo htmlspecialchars($mensaje); ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                        <?php endif; ?>

                        <!-- El formulario ahora envia TODO (datos + foto) en una sola peticion a actualizar_perfil.php -->
                        <form id="formPerfil" action="../php/actualizar_perfil.php" method="POST" enctype="multipart/form-data">
                        <div class="row">
                            <!-- Columna Foto de Perfil -->
                            <div class="col-xl-4 col-lg-5">
                                <div class="card mb-4 text-center">
                                    <div class="card-header"><i class="fas fa-camera me-1"></i> Foto de Perfil</div>
                                    <div class="card-body">
                                        <div class="profile-avatar-container">
                                            <img src="<?php echo $fotoPerfil; ?>" id="avatarPreview" class="profile-avatar" alt="Avatar">
                                            <label for="avatarInput" class="btn-change-avatar" title="Cambiar Foto">
                                                <i class="fas fa-pen"></i>
                                            </label>
                                            <input type="file" name="foto_perfil" id="avatarInput" accept="image/*" class="d-none">
                                        </div>
                                        <h5 class="mb-1" id="lblNombreCompleto"><?php echo htmlspecialchars($nombreCompleto); ?></h5>
                                        <p class="text-muted small">Estudiante Matriculado</p>
                                    </div>
                                </div>
                            </div>

                            <!-- Columna Datos Dinámicos del Registro -->
                            <div class="col-xl-8 col-lg-7">
                                <div class="card mb-4">
                                    <div class="card-header"><i class="fas fa-user-edit me-1"></i> Datos de Registro</div>
                                    <div class="card-body">
                                            <div class="row g-3">
                                                <div class="col-md-6">
                                                    <label class="form-label">Nombres Completos</label>
                                                    <input type="text" class="form-control" name="nombres" id="perfilNombre" value="<?php echo htmlspecialchars($usuario['nombres']); ?>" placeholder="No especificado">
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="form-label">Apellidos Completos</label>
                                                    <input type="text" class="form-control" name="apellidos" id="perfilApellido" value="<?php echo htmlspecialchars($usuario['apellidos']); ?>" placeholder="No especificado">
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="form-label">Correo Electrónico</label>
                                                    <input type="email" class="form-control" id="perfilCorreo" value="<?php echo htmlspecialchars($usuario['correo']); ?>" readonly disabled>
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="form-label">Número de Cédula</label>
                                                    <input type="text" class="form-control" name="cedula" id="perfilCedula" value="<?php echo htmlspecialchars($usuario['cedula']); ?>" placeholder="No especificado">
                                                </div>

                                                <hr class="my-4">
                                                <h5>Seguridad de la Cuenta</h5>
                                                <div class="col-md-6">
                                                    <label class="form-label">Nueva Contraseña</label>
                                                    <input type="password" class="form-control" name="passNueva" id="passNueva" placeholder="Dejar en blanco para no cambiar">
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="form-label">Confirmar Nueva Contraseña</label>
                                                    <input type="password" class="form-control" name="passConfirma" id="passConfirma" placeholder="Repite la contraseña nueva">
                                                </div>
                                                <div class="col-12 mt-4">
                                                    <button type="submit" class="btn btn-primary"><i class="fas fa-save me-1"></i> Guardar Cambios</button>
                                                </div>
                                            </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        </form>

                        <!-- Zona de Peligro: eliminar cuenta (Delete del modulo Usuarios) -->
                        <div class="card mb-4 border-danger">
                            <div class="card-header bg-danger text-white"><i class="fas fa-exclamation-triangle me-1"></i> Zona de Peligro</div>
                            <div class="card-body">
                                <p class="text-muted small mb-3">Eliminar tu cuenta borrará permanentemente tu perfil y todas tus inscripciones a cursos. Esta acción no se puede deshacer.</p>
                                <button type="button" class="btn btn-outline-danger btn-sm" data-bs-toggle="modal" data-bs-target="#modalEliminarCuenta">
                                    <i class="fas fa-user-slash me-1"></i> Eliminar mi cuenta
                                </button>
                            </div>
                        </div>

                        <div class="modal fade" id="modalEliminarCuenta" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <form action="../php/eliminar_cuenta.php" method="POST">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Confirmar eliminación de cuenta</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            <p>Ingresa tu contraseña actual para confirmar que deseas eliminar tu cuenta de forma permanente.</p>
                                            <input type="password" class="form-control" name="confirmar_password" placeholder="Tu contraseña actual" required>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                                            <button type="submit" class="btn btn-danger"><i class="fas fa-trash-alt me-1"></i> Eliminar definitivamente</button>
                                        </div>
                                    </form>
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

        <script>
            // Previsualizacion instantanea de la foto antes de subirla (no persiste hasta guardar cambios)
            document.getElementById('avatarInput').addEventListener('change', function (e) {
                const reader = new FileReader();
                reader.onload = function () {
                    document.getElementById('avatarPreview').src = reader.result;
                };
                if (e.target.files[0]) {
                    reader.readAsDataURL(e.target.files[0]);
                }
            });
        </script>
    </body>
</html>
