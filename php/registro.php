<?php
// php/registro.php
// Procesa el formulario de register.php e inserta un nuevo usuario en la BD

session_start();
require_once 'conexion.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ../register.php");
    exit();
}

$nombres    = trim($_POST['nombres'] ?? '');
$apellidos  = trim($_POST['apellidos'] ?? '');
$correo     = strtolower(trim($_POST['correo'] ?? ''));
$cedula     = trim($_POST['cedula'] ?? '');
$pass       = $_POST['contrasena'] ?? '';
$passConfirm = $_POST['contrasena_confirm'] ?? '';

// Validaciones basicas de servidor
if ($nombres === '' || $apellidos === '' || $correo === '' || $cedula === '' || $pass === '') {
    header("Location: ../register.php?status=vacio");
    exit();
}

// El consentimiento es obligatorio (LOPDP): sin aceptar la politica no se crea la cuenta
if (($_POST['acepto_politica'] ?? '') !== '1') {
    header("Location: ../register.php?status=sin_consentimiento");
    exit();
}

if ($pass !== $passConfirm) {
    header("Location: ../register.php?status=pass_mismatch");
    exit();
}

if (!ctype_digit($cedula) || strlen($cedula) !== 10) {
    header("Location: ../register.php?status=cedula_invalida");
    exit();
}

if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
    header("Location: ../register.php?status=correo_invalido");
    exit();
}

try {
    // Verificar si el correo o la cedula ya existen
    $stmt = $conexion->prepare("SELECT id FROM usuarios WHERE correo = :correo OR cedula = :cedula");
    $stmt->execute([':correo' => $correo, ':cedula' => $cedula]);

    if ($stmt->fetch()) {
        header("Location: ../register.php?status=duplicado");
        exit();
    }

    $passwordEncriptada = password_hash($pass, PASSWORD_BCRYPT);

    $insert = $conexion->prepare(
        "INSERT INTO usuarios (nombres, apellidos, cedula, correo, contrasena)
         VALUES (:nombres, :apellidos, :cedula, :correo, :contrasena)"
    );
    $insert->execute([
        ':nombres'    => $nombres,
        ':apellidos'  => $apellidos,
        ':cedula'     => $cedula,
        ':correo'     => $correo,
        ':contrasena' => $passwordEncriptada
    ]);

    header("Location: ../login.php?status=registro_exitoso");
    exit();

} catch (PDOException $e) {
    header("Location: ../register.php?status=error");
    exit();
}
