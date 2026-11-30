<?php
// php/logout.php
// Cierra la sesion activa del usuario

session_start();
$_SESSION = [];
session_destroy();
header("Location: ../login.php");
exit();
