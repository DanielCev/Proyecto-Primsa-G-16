<?php
session_start();

$status = $_GET['status'] ?? '';
$mensaje = '';

if ($status === 'pass_mismatch') {
    $mensaje = 'Las nuevas contraseñas no coinciden.';
} elseif ($status === 'no_existe') {
    $mensaje = 'El correo electrónico ingresado no coincide con ningún usuario registrado.';
} elseif ($status === 'pass_corta') {
    $mensaje = 'La nueva contraseña debe tener al menos 6 caracteres.';
} elseif ($status === 'error') {
    $mensaje = 'Ocurrió un error al actualizar la contraseña. Intenta nuevamente.';
}
?>
<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="utf-8" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <title>Recuperar Contraseña - Sistema Prisma</title>
        <link class="text-gold" rel="icon" type="image/x-icon" href="img/Logo.ico" />
        <link href="css/styles.css?v=3" rel="stylesheet" />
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
                                            <i class="fas fa-key me-2 text-gold"></i>Recuperar Clave
                                        </h3>
                                        <p class="text-muted small mb-0">Introduce tu correo y nueva contraseña</p>
                                    </div>
                                    <div class="card-body">
                                        <div id="alertZone">
                                            <?php if ($mensaje): ?>
                                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                                <i class="fas fa-exclamation-circle me-2"></i> <?php echo htmlspecialchars($mensaje); ?>
                                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                            </div>
                                            <?php endif; ?>
                                        </div>

                                        <form id="formRecuperar" action="php/recuperar_password.php" method="POST">
                                            <div class="form-floating mb-3">
                                                <input class="form-control" name="correo" id="inputEmail" type="email" placeholder="correo@ejemplo.com" required />
                                                <label for="inputEmail">Correo Electrónico Registrado</label>
                                            </div>
                                            <div class="form-floating mb-3">
                                                <input class="form-control" name="nueva_contrasena" id="inputNewPassword" type="password" placeholder="Nueva contraseña" required />
                                                <label for="inputNewPassword">Nueva Contraseña</label>
                                            </div>
                                            <div class="form-floating mb-3">
                                                <input class="form-control" name="confirmar_contrasena" id="inputNewPasswordConfirm" type="password" placeholder="Confirmar contraseña" required />
                                                <label for="inputNewPasswordConfirm">Confirmar Nueva Contraseña</label>
                                            </div>
                                            <div class="d-flex align-items-center justify-content-between mt-4 mb-0">
                                                <a class="small text-dark" href="login.php">Regresar al Login</a>
                                                <button type="submit" class="btn btn-gold py-2 px-3">Actualizar Clave</button>
                                            </div>
                                        </form>
                                    </div>
                                    <div class="card-footer text-center py-3 bg-light">
                                        <div class="small"><a href="register.php" class="text-dark">¿Necesitas una cuenta nueva? ¡Regístrate!</a></div>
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
