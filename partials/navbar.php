<?php
// partials/navbar.php
// Barra superior UNICA compartida por todas las paginas internas.
// La pagina que incluye este archivo debe definir antes:
//   $rutaBase -> '' si esta en la raiz, '../' si esta dentro de vistas/
$rutaBase = $rutaBase ?? '';
?>
<nav class="sb-topnav navbar navbar-expand navbar-dark bg-dark">
    <a class="navbar-brand ps-3" href="<?php echo $rutaBase; ?>index.php">
        <i class="fas fa-user-graduate me-1"></i> <strong>PRISMA</strong> <span class="text-gold">Capacitación</span>
    </a>
    <button class="btn btn-link btn-sm order-1 order-lg-0 me-4 me-lg-0 ms-4" id="sidebarToggle" href="#!"><i class="fas fa-bars"></i></button>
    <ul class="navbar-nav ms-auto me-3">
        <li class="nav-item">
            <button class="nav-link text-white btn btn-link" id="btnModoOscuro" type="button" title="Cambiar tema">
                <i class="fas fa-moon" id="iconoModoOscuro"></i>
            </button>
        </li>
        <li class="nav-item">
            <?php if (isset($_SESSION['usuario_id'])): ?>
            <a class="nav-link text-white" href="<?php echo $rutaBase; ?>php/logout.php" title="Cerrar sesión">
                <i class="fas fa-sign-out-alt me-1"></i> Salir
            </a>
            <?php else: ?>
            <a class="nav-link text-white" href="<?php echo $rutaBase; ?>login.php" title="Iniciar sesión">
                <i class="fas fa-sign-in-alt me-1"></i> Ingresar
            </a>
            <?php endif; ?>
        </li>
    </ul>
</nav>
