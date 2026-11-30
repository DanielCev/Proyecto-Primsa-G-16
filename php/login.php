<?php
// php/login.php
// Procesa el formulario de login.php, valida credenciales contra la BD y abre sesion

session_start();
require_once 'conexion.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ../login.php");
    exit();
}

$correo = strtolower(trim($_POST['correo'] ?? ''));
$pass   = $_POST['contrasena'] ?? '';

if ($correo === '' || $pass === '') {
    header("Location: ../login.php?status=error");
    exit();
}

try {
    $stmt = $conexion->prepare("SELECT * FROM usuarios WHERE correo = :correo");
    $stmt->execute([':correo' => $correo]);
    $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($usuario && password_verify($pass, $usuario['contrasena'])) {
        // Credenciales correctas: se guardan datos minimos en sesion
        $_SESSION['usuario_id']     = $usuario['id'];
        $_SESSION['usuario_nombre'] = $usuario['nombres'] . ' ' . $usuario['apellidos'];
        $_SESSION['usuario_correo'] = $usuario['correo'];
        $_SESSION['usuario_foto']   = $usuario['foto_perfil'];
        $_SESSION['usuario_rol']    = $usuario['rol'] ?? 'estudiante';

        if ($_SESSION['usuario_rol'] === 'admin') {
            header("Location: ../admin/index.php");
        } else {
            header("Location: ../index.php");
        }
        exit();
    } else {
        header("Location: ../login.php?status=error");
        exit();
    }
} catch (PDOException $e) {
    header("Location: ../login.php?status=error");
    exit();
}
