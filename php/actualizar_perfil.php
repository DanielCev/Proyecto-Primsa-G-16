<?php
// php/actualizar_perfil.php
// Actualiza nombres, apellidos, cedula, foto y (opcionalmente) la contraseña

session_start();
require_once 'conexion.php';

if (!isset($_SESSION['usuario_id'])) {
    header("Location: ../login.php");
    exit();
}

$id_usuario = $_SESSION['usuario_id'];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nombres   = trim($_POST['nombres']);
    $apellidos = trim($_POST['apellidos']);
    $cedula    = trim($_POST['cedula']);
    $passNueva = trim($_POST['passNueva']);
    $passConf  = trim($_POST['passConfirma']);

    try {
        // --- Manejo de la foto de perfil ---
        // IMPORTANTE: antes, si algo fallaba aqui (imagen muy pesada, permisos de la
        // carpeta uploads, extension no soportada) el codigo seguia de largo en
        // silencio y al final igual mostraba "cambios guardados", aunque la foto
        // nunca se guardara. Ahora cada posible falla se detecta y se informa.
        if (isset($_FILES['foto_perfil']) && $_FILES['foto_perfil']['error'] !== UPLOAD_ERR_NO_FILE) {
            $errorSubida = $_FILES['foto_perfil']['error'];

            if ($errorSubida === UPLOAD_ERR_INI_SIZE || $errorSubida === UPLOAD_ERR_FORM_SIZE) {
                // La imagen supera el limite configurado en el servidor (php.ini)
                header("Location: ../vistas/perfil.php?status=foto_grande");
                exit();
            }

            if ($errorSubida !== UPLOAD_ERR_OK) {
                // Cualquier otro error de subida (interrumpida, sin carpeta temporal, etc.)
                header("Location: ../vistas/perfil.php?status=foto_error");
                exit();
            }

            // Limite propio de 5 MB, ademas del que ya imponga el servidor
            if ($_FILES['foto_perfil']['size'] > 5 * 1024 * 1024) {
                header("Location: ../vistas/perfil.php?status=foto_grande");
                exit();
            }

            $dir_subida = '../uploads/';
            if (!file_exists($dir_subida)) {
                mkdir($dir_subida, 0755, true);
            }

            $info_archivo = pathinfo($_FILES['foto_perfil']['name']);
            $extension = strtolower($info_archivo['extension'] ?? '');
            $extensiones_permitidas = array('jpg', 'jpeg', 'png', 'gif', 'webp');

            if (!in_array($extension, $extensiones_permitidas)) {
                header("Location: ../vistas/perfil.php?status=foto_extension");
                exit();
            }

            $nombre_foto = "avatar_" . $id_usuario . "_" . time() . "." . $extension;
            $ruta_destino = $dir_subida . $nombre_foto;

            if (!move_uploaded_file($_FILES['foto_perfil']['tmp_name'], $ruta_destino)) {
                // No se pudo mover el archivo (normalmente permisos de la carpeta uploads/)
                header("Location: ../vistas/perfil.php?status=foto_error");
                exit();
            }

            @chmod($ruta_destino, 0644);

            $queryFoto = "UPDATE usuarios SET foto_perfil = :foto WHERE id = :id";
            $stmtFoto = $conexion->prepare($queryFoto);
            $stmtFoto->execute([':foto' => $nombre_foto, ':id' => $id_usuario]);

            $_SESSION['usuario_foto'] = $nombre_foto;
        }

        $queryDatos = "UPDATE usuarios SET nombres = :nombres, apellidos = :apellidos, cedula = :cedula WHERE id = :id";
        $stmtDatos = $conexion->prepare($queryDatos);
        $stmtDatos->execute([
            ':nombres'   => $nombres,
            ':apellidos' => $apellidos,
            ':cedula'    => $cedula,
            ':id'        => $id_usuario
        ]);

        // Mantener la sesion sincronizada con el nombre actualizado
        $_SESSION['usuario_nombre'] = $nombres . ' ' . $apellidos;

        if (!empty($passNueva)) {
            if ($passNueva !== $passConf) {
                header("Location: ../vistas/perfil.php?status=pass_mismatch");
                exit();
            }
            $password_encriptada = password_hash($passNueva, PASSWORD_BCRYPT);
            $queryPass = "UPDATE usuarios SET contrasena = :pass WHERE id = :id";
            $stmtPass = $conexion->prepare($queryPass);
            $stmtPass->execute([':pass' => $password_encriptada, ':id' => $id_usuario]);
        }

        // Redirección exitosa apuntando correctamente a la carpeta vistas
        header("Location: ../vistas/perfil.php?status=success");
        exit();

    } catch (PDOException $e) {
        header("Location: ../vistas/perfil.php?status=error&msg=" . urlencode($e->getMessage()));
        exit();
    }
}
