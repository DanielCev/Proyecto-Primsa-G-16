<?php
// php/auth.php
// Middleware de autenticacion y control de acceso por rol.
// Debe incluirse DESPUES de session_start().

// Exige que haya una sesion iniciada; si no, redirige al login.
// $rutaBase: '' si el archivo esta en la raiz, '../' si esta en vistas/ o admin/
function requireLogin($rutaBase = '') {
    if (!isset($_SESSION['usuario_id'])) {
        header("Location: " . $rutaBase . "login.php");
        exit();
    }
}

// Exige ademas que el usuario tenga rol 'admin'; si no, lo regresa al panel normal.
function requireAdmin($rutaBase = '') {
    requireLogin($rutaBase);
    if (($_SESSION['usuario_rol'] ?? 'estudiante') !== 'admin') {
        header("Location: " . $rutaBase . "index.php?status=sin_permiso");
        exit();
    }
}

function esAdmin() {
    return ($_SESSION['usuario_rol'] ?? 'estudiante') === 'admin';
}
