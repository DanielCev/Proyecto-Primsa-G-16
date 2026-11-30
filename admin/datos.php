<?php
session_start();
require_once '../php/conexion.php';
require_once '../php/auth.php';
require_once '../php/csv_consultas.php';
require_once '../models/PagoModel.php';

requireAdmin('../');

// ---- CONTROLADOR: descarga del CSV (solo administradores, protegido por sesion) ----
if (isset($_GET['descargar'])) {
    $tipo = $_GET['descargar'];
    if (isset(csvConsultas()[$tipo])) {
        enviarCsv($conexion, $tipo, true);
        exit();
    }
}

// Cantidad actual de registros, solo informativa
$totales = [
    'usuarios'      => (int) $conexion->query("SELECT COUNT(*) FROM usuarios")->fetchColumn(),
    'inscripciones' => (int) $conexion->query("SELECT COUNT(*) FROM inscripciones")->fetchColumn(),
    'profesores'    => (int) $conexion->query("SELECT COUNT(*) FROM profesores")->fetchColumn(),
    'cursos'        => (int) $conexion->query("SELECT COUNT(*) FROM cursos_catalogo")->fetchColumn(),
    'pagos'         => count((new PagoModel($conexion))->listar()),
];
?>
<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <title>Exportar datos - Sistema Prisma</title>
        <link rel="icon" type="image/x-icon" href="../img/Logo.ico" />
        <link href="../css/styles.css?v=5" rel="stylesheet" />
        <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
    </head>
    <body class="sb-nav-fixed">
        <?php $rutaBase = '../'; require '../partials/navbar.php'; ?>
        <div id="layoutSidenav">
            <div id="layoutSidenav_nav">
                <?php $rutaBase = '../'; $activo = 'admin_datos'; require '../partials/sidebar.php'; ?>
            </div>
            <div id="layoutSidenav_content">
                <main>
                    <div class="container-fluid px-4">
                        <h1 class="mt-4">Exportar Datos (CSV)</h1>
                        <ol class="breadcrumb mb-4">
                            <li class="breadcrumb-item"><a href="index.php">Administración</a></li>
                            <li class="breadcrumb-item active">Exportar datos</li>
                        </ol>

                        <div class="card mb-4 shadow-sm">
                            <div class="card-header"><i class="fas fa-file-csv me-1"></i> CSV completo para Power BI</div>
                            <div class="card-body">
                                <p class="mb-3">
                                    Genera un archivo con <strong>los datos actuales</strong>: una fila por inscripción, con estudiante, curso, horario, especialidad, profesor, cupo y fechas. Todas las celdas vienen llenas y las columnas ya tienen nombres listos para Power BI. Cada vez que pulses el botón, el archivo se genera de nuevo con la información más reciente.
                                </p>
                                <a href="datos.php?descargar=completo" class="btn btn-dark btn-lg">
                                    <i class="fas fa-download me-2"></i> Generar y descargar CSV completo
                                </a>
                                <p class="text-muted small mt-3 mb-0">
                                    Por privacidad el archivo no incluye contraseñas, cédulas ni correos.
                                </p>
                            </div>
                        </div>


                        <div class="card mb-4 shadow-sm">
                            <div class="card-header"><i class="fas fa-link me-1"></i> URL para Power BI (se actualiza sola)</div>
                            <div class="card-body">
                                <p class="mb-2">
                                    En Power BI elige <strong>Texto o CSV &rarr; Vínculo al archivo</strong> y pega esta dirección
                                    (autenticación <strong>Anónima</strong>). Siempre devuelve los datos más recientes.
                                </p>
                                <div class="input-group">
                                    <input type="text" class="form-control" id="urlCompleto" readonly value="<?php echo htmlspecialchars(urlExportacion('completo')); ?>">
                                    <button type="button" class="btn btn-dark" data-copiar="urlCompleto"><i class="fas fa-copy me-1"></i> Copiar URL</button>
                                </div>
                                <p class="text-danger small mt-2 mb-0">
                                    <i class="fas fa-exclamation-triangle me-1"></i>
                                    Quien tenga este enlace puede ver estos datos. No lo publiques fuera del grupo.
                                </p>
                            </div>
                        </div>

                        <div class="card mb-4 shadow-sm">
                            <div class="card-header"><i class="fas fa-code me-1"></i> Endpoint de datos (JSON o CSV)</div>
                            <div class="card-body">
                                <p class="mb-2">
                                    Una fila por cuota mensual de pago (<strong>tipo=pagos</strong>). Cambia <code>formato=json</code> o
                                    <code>formato=csv</code> en la URL. Otros tipos: completo, cursos, profesores y usuarios.
                                </p>
                                <div class="input-group mb-2">
                                    <input type="text" class="form-control" id="urlPagosJson" readonly value="<?php echo htmlspecialchars(urlExportacion('pagos', 'json')); ?>">
                                    <button type="button" class="btn btn-dark" data-copiar="urlPagosJson"><i class="fas fa-copy me-1"></i> Copiar URL (JSON)</button>
                                </div>
                                <div class="input-group">
                                    <input type="text" class="form-control" id="urlPagosCsv" readonly value="<?php echo htmlspecialchars(urlExportacion('pagos', 'csv')); ?>">
                                    <button type="button" class="btn btn-dark" data-copiar="urlPagosCsv"><i class="fas fa-copy me-1"></i> Copiar URL (CSV)</button>
                                </div>
                                <p class="text-danger small mt-2 mb-0">
                                    <i class="fas fa-exclamation-triangle me-1"></i>
                                    Los datos no incluyen cédulas, correos ni contraseñas. No publiques la URL con el token.
                                </p>
                            </div>
                        </div>

                        <div class="card shadow-sm">
                            <div class="card-header"><i class="fas fa-table me-1"></i> O descargar tablas por separado</div>
                            <div class="card-body table-responsive">
                                <table class="table align-middle mb-0">
                                    <thead><tr><th>Tabla</th><th>Registros actuales</th><th class="text-end">Descargar / URL</th></tr></thead>
                                    <tbody>
                                        <tr><td>Pagos (cuotas mensuales)</td><td><?php echo $totales['pagos']; ?></td><td class="text-end"><a class="btn btn-sm btn-outline-secondary" href="datos.php?descargar=pagos"><i class="fas fa-download me-1"></i>CSV</a> <input type="hidden" id="url_pagos" value="<?php echo htmlspecialchars(urlExportacion('pagos', 'csv')); ?>"><button type="button" class="btn btn-sm btn-outline-dark" data-copiar="url_pagos"><i class="fas fa-copy me-1"></i>URL</button></td></tr>
                                        <tr><td>Usuarios</td><td><?php echo $totales['usuarios']; ?></td><td class="text-end"><a class="btn btn-sm btn-outline-secondary" href="datos.php?descargar=usuarios"><i class="fas fa-download me-1"></i>CSV</a> <input type="hidden" id="url_usuarios" value="<?php echo htmlspecialchars(urlExportacion('usuarios')); ?>"><button type="button" class="btn btn-sm btn-outline-dark" data-copiar="url_usuarios"><i class="fas fa-copy me-1"></i>URL</button></td></tr>
                                        <tr><td>Profesores</td><td><?php echo $totales['profesores']; ?></td><td class="text-end"><a class="btn btn-sm btn-outline-secondary" href="datos.php?descargar=profesores"><i class="fas fa-download me-1"></i>CSV</a> <input type="hidden" id="url_profesores" value="<?php echo htmlspecialchars(urlExportacion('profesores')); ?>"><button type="button" class="btn btn-sm btn-outline-dark" data-copiar="url_profesores"><i class="fas fa-copy me-1"></i>URL</button></td></tr>
                                        <tr><td>Catálogo de cursos</td><td><?php echo $totales['cursos']; ?></td><td class="text-end"><a class="btn btn-sm btn-outline-secondary" href="datos.php?descargar=cursos"><i class="fas fa-download me-1"></i>CSV</a> <input type="hidden" id="url_cursos" value="<?php echo htmlspecialchars(urlExportacion('cursos')); ?>"><button type="button" class="btn btn-sm btn-outline-dark" data-copiar="url_cursos"><i class="fas fa-copy me-1"></i>URL</button></td></tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </main>
                <footer class="py-4 bg-light mt-auto">
                    <div class="container-fluid px-4 text-muted small">Copyright &copy; PRISMA Capacitación 2026</div>
                </footer>
            </div>
        </div>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
        <script src="../js/scripts.js"></script>
        <script>
            // Copiar al portapapeles. Se usa un plan B porque navigator.clipboard
            // no funciona si el sitio se abre por http (sin candado).
            document.querySelectorAll('[data-copiar]').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    var campo = document.getElementById(btn.getAttribute('data-copiar'));
                    var texto = campo.value;
                    var listo = function () {
                        var original = btn.innerHTML;
                        btn.innerHTML = '<i class="fas fa-check me-1"></i> Copiado';
                        setTimeout(function () { btn.innerHTML = original; }, 1500);
                    };
                    if (navigator.clipboard && window.isSecureContext) {
                        navigator.clipboard.writeText(texto).then(listo);
                    } else {
                        var tmp = document.createElement('textarea');
                        tmp.value = texto;
                        document.body.appendChild(tmp);
                        tmp.select();
                        document.execCommand('copy');
                        document.body.removeChild(tmp);
                        listo();
                    }
                });
            });
        </script>
    </body>
</html>
