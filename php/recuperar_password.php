<?php
// php/recuperar_password.php
// Procesa el formulario de password.php y actualiza la contraseña en la BD

session_start();
require_once 'conexion.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ../password.php");
    exit();
}

$correo    = strtolower(trim($_POST['correo'] ?? ''));
$nueva     = $_POST['nueva_contrasena'] ?? '';
$confirmar = $_POST['confirmar_contrasena'] ?? '';

if ($nueva !== $confirmar) {
    header("Location: ../password.php?status=pass_mismatch");
    exit();
}

if (strlen($nueva) < 6) {
    header("Location: ../password.php?status=pass_corta");
    exit();
}

try {
    $stmt = $conexion->prepare("SELECT id FROM usuarios WHERE correo = :correo");
    $stmt->execute([':correo' => $correo]);
    $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$usuario) {
        header("Location: ../password.php?status=no_existe");
        exit();
    }

    $hash = password_hash($nueva, PASSWORD_BCRYPT);
    $update = $conexion->prepare("UPDATE usuarios SET contrasena = :contrasena WHERE id = :id");
    $update->execute([':contrasena' => $hash, ':id' => $usuario['id']]);

    header("Location: ../login.php?status=pass_actualizada");
    exit();

} catch (PDOException $e) {
    header("Location: ../password.php?status=error");
    exit();
}
