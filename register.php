<?php
session_start();
if (isset($_SESSION['usuario_id'])) {
    header("Location: index.php");
    exit();
}

$status = $_GET['status'] ?? '';
$mensaje = '';

if ($status === 'pass_mismatch') {
    $mensaje = 'Las contraseñas introducidas no coinciden.';
} elseif ($status === 'duplicado') {
    $mensaje = 'El correo electrónico o la cédula ya se encuentran registrados.';
} elseif ($status === 'cedula_invalida') {
    $mensaje = 'La cédula debe tener 10 dígitos numéricos.';
} elseif ($status === 'correo_invalido') {
    $mensaje = 'El correo electrónico ingresado no es válido.';
} elseif ($status === 'vacio') {
    $mensaje = 'Debes completar todos los campos.';
} elseif ($status === 'sin_consentimiento') {
    $mensaje = 'Debes aceptar la política de privacidad para crear tu cuenta.';
} elseif ($status === 'error') {
    $mensaje = 'Ocurrió un error al registrar la cuenta. Intenta nuevamente.';
}
?>
<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="utf-8" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <title>Registro - Sistema Prisma</title>
        <link rel="icon" type="image/x-icon" href="img/Logo.ico" />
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
                            <div class="col-lg-7">
                                <div class="card shadow-lg border-0 rounded-lg mt-5">
                                    <div class="card-header text-center bg-dark text-white py-4">
                                        <h3 class="font-weight-light my-2">
                                            <i class="fas fa-user-plus me-2 text-gold"></i>Crear Cuenta
                                        </h3>
                                        <p class="text-muted small mb-0">PRISMA Capacitación</p>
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

                                        <form id="formRegistro" action="php/registro.php" method="POST">
                                            <div class="row mb-3">
                                                <div class="col-md-6">
                                                    <div class="form-floating mb-3 mb-md-0">
                                                        <input class="form-control" name="nombres" id="inputFirstName" type="text" placeholder="Nombres" required />
                                                        <label for="inputFirstName">Nombres Completos</label>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-floating">
                                                        <input class="form-control" name="apellidos" id="inputLastName" type="text" placeholder="Apellidos" required />
                                                        <label for="inputLastName">Apellidos Completos</label>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row mb-3">
                                                <div class="col-md-6">
                                                    <div class="form-floating mb-3 mb-md-0">
                                                        <input class="form-control" name="correo" id="inputEmail" type="email" placeholder="correo@ejemplo.com" required />
                                                        <label for="inputEmail">Correo Electrónico</label>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-floating">
                                                        <input class="form-control" name="cedula" id="inputCedula" type="text" placeholder="0999999999" maxlength="10" required />
                                                        <label for="inputCedula">Número de Cédula</label>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row mb-3">
                                                <div class="col-md-6">
                                                    <div class="form-floating mb-3 mb-md-0">
                                                        <input class="form-control" name="contrasena" id="inputPassword" type="password" placeholder="Crear contraseña" required />
                                                        <label for="inputPassword">Contraseña</label>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-floating">
                                                        <input class="form-control" name="contrasena_confirm" id="inputPasswordConfirm" type="password" placeholder="Confirmar contraseña" required />
                                                        <label for="inputPasswordConfirm">Confirmar Contraseña</label>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="form-check mt-3">
                                                <input class="form-check-input" type="checkbox" name="acepto_politica" id="aceptoPolitica" value="1" required>
                                                <label class="form-check-label small" for="aceptoPolitica">
                                                    Acepto la <a href="vistas/privacidad.php" target="_blank">política de privacidad</a> y el tratamiento de mis datos personales.
                                                </label>
                                            </div>
                                            <div class="mt-4 mb-0">
                                                <div class="d-grid">
                                                    <button type="submit" class="btn btn-gold btn-block py-2">Registrar Cuenta</button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                    <div class="card-footer text-center py-3 bg-light">
                                        <div class="small"><a href="login.php" class="text-dark">¿Ya tienes cuenta? Ir al Login</a></div>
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
