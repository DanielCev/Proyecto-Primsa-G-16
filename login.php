<?php
session_start();
// Si ya hay sesion activa, no tiene sentido ver el login de nuevo
if (isset($_SESSION['usuario_id'])) {
    header("Location: index.php");
    exit();
}

// Mensajes segun el parametro ?status= que envia php/login.php o php/registro.php
$status = $_GET['status'] ?? '';
$mensaje = '';
$tipoAlerta = 'danger';

if ($status === 'error') {
    $mensaje = 'Correo o contraseña incorrectos.';
} elseif ($status === 'registro_exitoso') {
    $mensaje = '¡Registro completado con éxito! Ya puedes iniciar sesión.';
    $tipoAlerta = 'success';
} elseif ($status === 'pass_actualizada') {
    $mensaje = '¡Contraseña actualizada correctamente! Ya puedes iniciar sesión.';
    $tipoAlerta = 'success';
} elseif ($status === 'cuenta_eliminada') {
    $mensaje = 'Tu cuenta fue eliminada correctamente. ¡Gracias por haber sido parte de PRISMA!';
    $tipoAlerta = 'success';
} elseif ($status === 'sesion_expirada') {
    $mensaje = 'Tu sesión expiró o no tienes permisos para acceder a esa sección.';
}
?>
<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="utf-8" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <title>Login - Sistema Prisma</title>
        <link rel="icon" type="image/x-icon" href="img/Logo.ico" />
        <link href="css/styles.css?v=4" rel="stylesheet" />
        <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
        <style>
            .bg-prisma { background-color: #212529; }
            .text-gold { color: #dfb15b; }
            .btn-gold { background-color: #dfb15b; color: #212529; font-weight: bold; border: none; }
            .btn-gold:hover { background-color: #cda24b; color: #212529; }
        </style>
    </head>
    <body class="bg-prisma">
        <div id="layoutAuthentication">
            <div id="layoutAuthentication_content">
                <main>
                    <div class="container">
                        <div class="row justify-content-center">
                            <div class="col-lg-5">
                                <div class="card shadow-lg border-0 rounded-lg mt-5">
                                    <div class="card-header text-center bg-dark text-white py-4">
                                        <h3 class="font-weight-light my-2">
                                            <i class="fas fa-graduation-cap me-2 text-gold"></i>Sistema PRISMA
                                        </h3>
                                        <p class="text-muted small mb-0">Control de Accesos</p>
                                    </div>
                                    <div class="card-body">
                                        <!-- Zona de Alertas -->
                                        <div id="alertZone">
                                            <?php if ($mensaje): ?>
                                            <div class="alert alert-<?php echo $tipoAlerta; ?> alert-dismissible fade show" role="alert">
                                                <i class="fas fa-info-circle me-2"></i> <?php echo htmlspecialchars($mensaje); ?>
                                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                            </div>
                                            <?php endif; ?>
                                        </div>

                                        <form id="formLogin" action="php/login.php" method="POST">
                                            <div class="form-floating mb-3">
                                                <input class="form-control" name="correo" id="inputEmail" type="email" placeholder="correo@ejemplo.com" required />
                                                <label for="inputEmail">Correo Electrónico</label>
                                            </div>
                                            <div class="form-floating mb-3">
                                                <input class="form-control" name="contrasena" id="inputPassword" type="password" placeholder="Contraseña" required />
                                                <label for="inputPassword">Contraseña</label>
                                            </div>
                                            <div class="d-flex align-items-center justify-content-between mt-4 mb-0">
                                                <a class="small text-muted" href="password.php">¿Olvidaste tu contraseña?</a>
                                                <button type="submit" class="btn btn-gold px-4 py-2">Ingresar</button>
                                            </div>
                                        </form>
                                    </div>
                                    <div class="card-footer text-center py-3 bg-light">
                                        <div class="small"><a href="register.php" class="text-dark">¿No tienes una cuenta? ¡Regístrate!</a></div>
                                        <div class="small mt-1"><a href="vistas/privacidad.php" class="text-muted">Política de privacidad</a></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </main>
            </div>
        </div>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
    </body>
</html>
