<?php
session_start();
require_once '../php/conexion.php';
require_once '../php/helpers.php';

if (!isset($_SESSION['usuario_id'])) {
    header("Location: ../login.php");
    exit();
}

$curso = $_GET['curso'] ?? '';

$stmt = $conexion->prepare(
    "SELECT i.curso, i.especialidad, p.nombre AS profesor_nombre, p.fecha_inicio, p.fecha_fin
     FROM inscripciones i
     LEFT JOIN profesores p ON p.id = i.profesor_id
     WHERE i.usuario_id = :id AND i.curso = :curso"
);
$stmt->execute([':id' => $_SESSION['usuario_id'], ':curso' => $curso]);
$insc = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$insc) {
    header("Location: mis-cursos.php?status=no_encontrado");
    exit();
}

// Solo se puede ver/descargar el certificado si el curso ya finalizo
$finalizado = !empty($insc['fecha_fin']) && strtotime($insc['fecha_fin']) < strtotime(date('Y-m-d'));
if (!$finalizado) {
    header("Location: mis-cursos.php?status=curso_no_finalizado");
    exit();
}

$stmtUser = $conexion->prepare("SELECT nombres, apellidos, cedula FROM usuarios WHERE id = :id");
$stmtUser->execute([':id' => $_SESSION['usuario_id']]);
$usuario = $stmtUser->fetch(PDO::FETCH_ASSOC);
$nombreCompleto = trim($usuario['nombres'] . ' ' . $usuario['apellidos']);
?>
<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <title>Certificado - <?php echo htmlspecialchars($insc['curso']); ?></title>
        <link rel="icon" type="image/x-icon" href="../img/Logo.ico" />
        <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
        <style>
            body {
                font-family: 'Georgia', serif;
                background: #e9e9e9;
                margin: 0;
                padding: 30px 0;
            }
            .toolbar {
                max-width: 900px;
                margin: 0 auto 20px auto;
                text-align: right;
            }
            .toolbar button, .toolbar a {
                background: #212529;
                color: #fff;
                border: none;
                padding: 10px 18px;
                border-radius: 6px;
                text-decoration: none;
                font-family: Arial, sans-serif;
                font-size: 14px;
                cursor: pointer;
            }
            .certificado {
                max-width: 900px;
                margin: 0 auto;
                background: #fff;
                border: 14px solid #dfb15b;
                outline: 2px solid #212529;
                outline-offset: -22px;
                padding: 60px 50px;
                text-align: center;
                position: relative;
            }
            .certificado h1 {
                font-size: 20px;
                letter-spacing: 4px;
                color: #6b6b6b;
                margin-bottom: 0;
            }
            .certificado h2 {
                font-size: 40px;
                color: #212529;
                margin: 10px 0 30px 0;
            }
            .certificado .otorgado {
                font-size: 16px;
                color: #555;
            }
            .certificado .nombre {
                font-size: 32px;
                font-weight: bold;
                color: #dfb15b;
                margin: 15px 0;
                border-bottom: 2px solid #dfb15b;
                display: inline-block;
                padding-bottom: 8px;
            }
            .certificado .curso-nombre {
                font-size: 22px;
                font-weight: bold;
                color: #212529;
                margin: 20px 0;
            }
            .certificado .detalle {
                font-size: 15px;
                color: #555;
                max-width: 600px;
                margin: 0 auto 30px auto;
                line-height: 1.6;
            }
            .firmas {
                display: flex;
                justify-content: space-around;
                margin-top: 60px;
            }
            .firma {
                text-align: center;
            }
            .firma .linea {
                border-top: 1px solid #212529;
                width: 220px;
                margin-bottom: 6px;
            }
            @media print {
                body { background: #fff; padding: 0; }
                .toolbar { display: none; }
                .certificado { border: 10px solid #dfb15b; box-shadow: none; }
            }
        </style>
    </head>
    <body>
        <div class="toolbar">
            <a href="mis-cursos.php">&larr; Volver a Mis Cursos</a>
            <button onclick="window.print()"><i class="fas fa-download"></i> Descargar como PDF</button>
        </div>

        <div class="certificado">
            <h1>PRISMA CAPACITACIÓN</h1>
            <h2>Certificado de Finalización</h2>
            <div class="otorgado">Se otorga el presente certificado a:</div>
            <div class="nombre"><?php echo htmlspecialchars($nombreCompleto); ?></div>
            <div class="detalle">Con cédula de identidad N.º <?php echo htmlspecialchars($usuario['cedula']); ?></div>

            <div class="detalle">Por haber completado satisfactoriamente el curso de:</div>
            <div class="curso-nombre"><?php echo htmlspecialchars($insc['curso']); ?></div>

            <div class="detalle">
                Impartido del <?php echo formatFechaEs($insc['fecha_inicio']); ?> al <?php echo formatFechaEs($insc['fecha_fin']); ?>,
                bajo la instrucción de <?php echo htmlspecialchars($insc['profesor_nombre'] ?? 'un docente asignado'); ?>.
            </div>

            <div class="firmas">
                <div class="firma">
                    <div class="linea"></div>
                    <?php echo htmlspecialchars($insc['profesor_nombre'] ?? 'Docente'); ?><br>
                    <small>Profesor a cargo</small>
                </div>
                <div class="firma">
                    <div class="linea"></div>
                    Dirección Académica<br>
                    <small>PRISMA Capacitación</small>
                </div>
            </div>
        </div>
    </body>
</html>
