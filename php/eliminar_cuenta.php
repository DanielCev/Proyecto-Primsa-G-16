<?php
// php/eliminar_cuenta.php
// Permite que el propio usuario elimine su cuenta (Delete del modulo Usuarios).
// Las inscripciones asociadas se borran en cascada (ver database.sql: ON DELETE CASCADE).

session_start();
require_once 'conexion.php';
require_once 'auth.php';
require_once '../models/UsuarioModel.php';

requireLogin('../');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ../vistas/perfil.php");
    exit();
}

$pass = $_POST['confirmar_password'] ?? '';
$usuarioModel = new UsuarioModel($conexion);
$usuario = $usuarioModel->buscarPorId((int) $_SESSION['usuario_id']);

if (!$usuario || !password_verify($pass, $usuario['contrasena'])) {
    header("Location: ../vistas/perfil.php?status=pass_incorrecta");
    exit();
}

// Evitar que se elimine el ultimo administrador del sistema por error
if (($usuario['rol'] ?? 'estudiante') === 'admin' && $usuarioModel->contarAdmins() <= 1) {
    header("Location: ../vistas/perfil.php?status=ultimo_admin");
    exit();
}

try {
    $usuarioModel->eliminar((int) $usuario['id']);
    session_destroy();
    header("Location: ../login.php?status=cuenta_eliminada");
    exit();
} catch (PDOException $e) {
    header("Location: ../vistas/perfil.php?status=error");
    exit();
}
