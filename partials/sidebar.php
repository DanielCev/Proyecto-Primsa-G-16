<?php
// partials/sidebar.php
// Barra lateral UNICA compartida por todas las paginas (index, perfil, mis-cursos,
// panaderia, belleza, farmacia) para que "Mis Cursos" nunca desaparezca al navegar.
//
// La pagina que incluye este archivo debe haber hecho ya session_start()
// y tener $conexion (PDO) creado. Ademas debe definir ANTES del require:
//   $rutaBase -> ''   si el archivo que incluye esta en la raiz del proyecto
//                '../' si el archivo que incluye esta dentro de vistas/
//   $activo   -> 'inicio' | 'panaderia' | 'belleza' | 'farmacia' | 'perfil' | 'miscursos'
//                o 'curso:<Categoria>' para cursos nuevos (vistas/curso.php)
//
// "Cursos Disponibles" y "Mis Cursos" se arman desde el Catalogo de Cursos
// (tabla cursos_catalogo), asi cualquier curso nuevo aparece solo.

require_once __DIR__ . '/../php/helpers.php';

$rutaBase = $rutaBase ?? '';
$activo   = $activo ?? '';

$sidebarSesionActiva = isset($_SESSION['usuario_id']);
$sidebarNombre = '';
$sidebarMisCursos = [];

if ($sidebarSesionActiva && isset($conexion)) {
    $stmtSideUser = $conexion->prepare("SELECT nombres, apellidos FROM usuarios WHERE id = :id");
    $stmtSideUser->execute([':id' => $_SESSION['usuario_id']]);
    $u = $stmtSideUser->fetch(PDO::FETCH_ASSOC);
    if ($u) {
        $sidebarNombre = trim($u['nombres'] . ' ' . $u['apellidos']);
    }

    $stmtSideCursos = $conexion->prepare("SELECT curso FROM inscripciones WHERE usuario_id = :id ORDER BY fecha_inscripcion DESC");
    $stmtSideCursos->execute([':id' => $_SESSION['usuario_id']]);
    $sidebarMisCursos = $stmtSideCursos->fetchAll(PDO::FETCH_COLUMN);
}

// Cursos activos del catalogo + si la pagina actual es uno de ellos (para dejar el menu abierto)
$sidebarCatalogo = isset($conexion) ? cursosActivosCatalogo($conexion) : [];
$sidebarEnCursos = false;
foreach ($sidebarCatalogo as $cc) {
    if ($activo === claveActivoCurso($cc['categoria'])) {
        $sidebarEnCursos = true;
        break;
    }
}
?>
<nav class="sb-sidenav accordion sb-sidenav-dark" id="sidenavAccordion">
    <div class="sb-sidenav-menu">
        <div class="nav">
            <div class="sb-sidenav-menu-heading">Inicio</div>
            <a class="nav-link <?php echo $activo === 'inicio' ? 'active' : ''; ?>" href="<?php echo $rutaBase; ?>index.php">
                <div class="sb-nav-link-icon"><i class="fas fa-tachometer-alt"></i></div>
                Panel Principal
            </a>

            <div class="sb-sidenav-menu-heading">Capacitación</div>
            <a class="nav-link collapsed text-gold" href="#" data-bs-toggle="collapse" data-bs-target="#collapseCursos" aria-expanded="<?php echo $sidebarEnCursos ? 'true' : 'false'; ?>" aria-controls="collapseCursos">
                <div class="sb-nav-link-icon"><i class="fas fa-graduation-cap text-gold"></i></div>
                <span class="text-gold">Cursos Disponibles</span>
                <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down text-gold"></i></div>
            </a>
            <div class="collapse <?php echo $sidebarEnCursos ? 'show' : ''; ?>" id="collapseCursos" data-bs-parent="#sidenavAccordion">
                <nav class="sb-sidenav-menu-nested nav">
                    <?php if (empty($sidebarCatalogo)): ?>
                        <span class="nav-link text-muted small ps-4"><em>Sin cursos disponibles</em></span>
                    <?php else: ?>
                        <?php foreach ($sidebarCatalogo as $cc): $cat = $cc['categoria']; ?>
                        <a class="nav-link <?php echo $activo === claveActivoCurso($cat) ? 'active' : ''; ?>" href="<?php echo htmlspecialchars(urlPaginaCurso($cat, $rutaBase)); ?>"><i class="fas <?php echo htmlspecialchars(iconoParaCurso($cat)); ?> me-2" style="color:<?php echo htmlspecialchars(colorParaCurso($cat)); ?>;"></i> <?php echo htmlspecialchars($cat); ?></a>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </nav>
            </div>

            <?php if ($sidebarSesionActiva): ?>
            <a class="nav-link collapsed text-gold" href="#" data-bs-toggle="collapse" data-bs-target="#collapseMisCursos" aria-expanded="<?php echo $activo === 'miscursos' ? 'true' : 'false'; ?>" aria-controls="collapseMisCursos">
                <div class="sb-nav-link-icon"><i class="fas fa-bookmark text-gold"></i></div>
                <span class="text-gold">Mis Cursos</span>
                <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down text-gold"></i></div>
            </a>
            <div class="collapse <?php echo $activo === 'miscursos' ? 'show' : ''; ?>" id="collapseMisCursos" data-bs-parent="#sidenavAccordion">
                <nav class="sb-sidenav-menu-nested nav">
                    <?php if (empty($sidebarMisCursos)): ?>
                        <span class="nav-link text-muted small ps-4"><em>Ninguno inscrito</em></span>
                    <?php else: ?>
                        <a class="nav-link fw-bold text-gold mb-1 <?php echo $activo === 'miscursos' ? 'active' : ''; ?>" href="<?php echo $rutaBase; ?>vistas/mis-cursos.php">
                            <i class="fas fa-list-ul me-2 text-gold"></i>Ver todos (<?php echo count($sidebarMisCursos); ?>)
                        </a>
                        <?php foreach ($sidebarMisCursos as $cursoSide): ?>
                            <a class="nav-link ps-4 text-gold" href="<?php echo htmlspecialchars($rutaBase . 'vistas/mis-cursos.php?curso=' . urlencode($cursoSide)); ?>">
                                <i class="fas <?php echo htmlspecialchars(iconoParaCurso($cursoSide)); ?> me-2" style="color:<?php echo htmlspecialchars(colorParaCurso($cursoSide)); ?>;"></i> <?php echo htmlspecialchars($cursoSide); ?>
                            </a>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </nav>
            </div>
            <?php endif; ?>

            <?php if ($sidebarSesionActiva): ?>
            <a class="nav-link text-gold <?php echo $activo === 'carrito' ? 'active' : ''; ?>" href="<?php echo $rutaBase; ?>vistas/carrito.php">
                <div class="sb-nav-link-icon"><i class="fas fa-shopping-cart text-gold"></i></div>
                <span class="text-gold">Mi Carrito</span>
                <?php if (contarCarrito() > 0): ?><span class="badge bg-warning text-dark ms-2"><?php echo contarCarrito(); ?></span><?php endif; ?>
            </a>
            <?php endif; ?>

            <div class="sb-sidenav-menu-heading">Configuración</div>
            <a class="nav-link text-gold <?php echo $activo === 'perfil' ? 'active' : ''; ?>" href="<?php echo $rutaBase; ?>vistas/perfil.php">
                <div class="sb-nav-link-icon"><i class="fas fa-user-circle text-gold"></i></div>
                <span class="text-gold">Mi Perfil</span>
            </a>

            <?php if ($sidebarSesionActiva && (($_SESSION['usuario_rol'] ?? '') === 'admin')): ?>
            <div class="sb-sidenav-menu-heading">Administración</div>
            <a class="nav-link text-admin <?php echo $activo === 'admin_dashboard' ? 'active' : ''; ?>" href="<?php echo $rutaBase; ?>admin/index.php">
                <div class="sb-nav-link-icon"><i class="fas fa-shield-alt text-admin"></i></div>
                <span class="text-admin">Panel de Administración</span>
            </a>
            <a class="nav-link text-admin <?php echo $activo === 'admin_usuarios' ? 'active' : ''; ?>" href="<?php echo $rutaBase; ?>admin/usuarios.php">
                <div class="sb-nav-link-icon"><i class="fas fa-users-cog text-admin"></i></div>
                <span class="text-admin">Usuarios</span>
            </a>
            <a class="nav-link text-admin <?php echo $activo === 'admin_profesores' ? 'active' : ''; ?>" href="<?php echo $rutaBase; ?>admin/profesores.php">
                <div class="sb-nav-link-icon"><i class="fas fa-chalkboard-teacher text-admin"></i></div>
                <span class="text-admin">Profesores</span>
            </a>
            <a class="nav-link text-admin <?php echo $activo === 'admin_cursos' ? 'active' : ''; ?>" href="<?php echo $rutaBase; ?>admin/cursos.php">
                <div class="sb-nav-link-icon"><i class="fas fa-book-open text-admin"></i></div>
                <span class="text-admin">Catálogo de Cursos</span>
            </a>
            <a class="nav-link text-admin <?php echo $activo === 'admin_inscripciones' ? 'active' : ''; ?>" href="<?php echo $rutaBase; ?>admin/inscripciones.php">
                <div class="sb-nav-link-icon"><i class="fas fa-clipboard-list text-admin"></i></div>
                <span class="text-admin">Inscripciones</span>
            </a>
            <a class="nav-link text-admin <?php echo $activo === 'admin_pagos' ? 'active' : ''; ?>" href="<?php echo $rutaBase; ?>admin/pagos.php">
                <div class="sb-nav-link-icon"><i class="fas fa-money-bill-wave text-admin"></i></div>
                <span class="text-admin">Pagos</span>
            </a>
            <a class="nav-link text-admin <?php echo $activo === 'admin_datos' ? 'active' : ''; ?>" href="<?php echo $rutaBase; ?>admin/datos.php">
                <div class="sb-nav-link-icon"><i class="fas fa-file-csv text-admin"></i></div>
                <span class="text-admin">Exportar datos (CSV)</span>
            </a>
            <?php endif; ?>
        </div>
    </div>
    <div class="sb-sidenav-footer">
        <div class="small">Bienvenido:</div>
        <span class="text-gold"><?php echo htmlspecialchars($sidebarNombre !== '' ? $sidebarNombre : 'Invitado'); ?></span>
    </div>
</nav>
