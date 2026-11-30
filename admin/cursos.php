<?php
session_start();
require_once '../php/conexion.php';
require_once '../php/auth.php';
require_once '../php/helpers.php';
require_once '../models/CursoModel.php';

requireAdmin('../');

$cursoModel = new CursoModel($conexion);
$categoriasExistentes = $cursoModel->categoriasExistentes();

$mensaje = '';
$tipoAlerta = 'success';
$dirSubida = '../uploads/';

// La tabla del carrusel se crea sola la primera vez (si el usuario MySQL tiene permiso).
// Si no se pudo, se avisa en pantalla y el resto del catalogo sigue funcionando igual.
$galeriaDisponible = true;
try {
    $cursoModel->asegurarTablaGaleria();
} catch (PDOException $e) {
    $galeriaDisponible = false;
}

// ---- Utilidades de subida de imagenes ----

// Valida y guarda UNA imagen subida. Devuelve el nombre del archivo, o null (y deja el motivo en $error).
function procesarImagenSubida(array $f, string $prefijo, string $dir, ?string &$error = null): ?string
{
    if (($f['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        return null;
    }
    $nombreOriginal = $f['name'] ?? 'imagen';
    if ($f['error'] !== UPLOAD_ERR_OK) {
        $error = ($f['error'] === UPLOAD_ERR_INI_SIZE || $f['error'] === UPLOAD_ERR_FORM_SIZE)
            ? '"' . $nombreOriginal . '" supera el tamaño que permite el servidor.'
            : 'No se pudo subir "' . $nombreOriginal . '".';
        return null;
    }
    $extension = strtolower(pathinfo($nombreOriginal, PATHINFO_EXTENSION));
    $permitidas = ['jpg', 'jpeg', 'jfif', 'png', 'gif', 'webp'];
    // Ademas de la extension se comprueba que el archivo realmente sea una imagen
    if (!in_array($extension, $permitidas, true) || $f['size'] > 5 * 1024 * 1024 || @getimagesize($f['tmp_name']) === false) {
        $error = '"' . $nombreOriginal . '" no es válida: usa JPG/PNG/GIF/WEBP de máximo 5 MB.';
        return null;
    }
    if (!file_exists($dir)) {
        mkdir($dir, 0755, true);
    }
    $nombre = $prefijo . '_' . time() . '_' . bin2hex(random_bytes(3)) . '.' . $extension;
    if (!move_uploaded_file($f['tmp_name'], $dir . $nombre)) {
        $error = 'No se pudo guardar "' . $nombreOriginal . '". Verifica permisos de la carpeta uploads/.';
        return null;
    }
    @chmod($dir . $nombre, 0644);
    return $nombre;
}

// $_FILES['campo'][]: lo convierte en una lista simple de archivos
function archivosMultiples(string $campo): array
{
    $lista = [];
    if (empty($_FILES[$campo]) || !is_array($_FILES[$campo]['name'])) {
        return $lista;
    }
    foreach ($_FILES[$campo]['name'] as $i => $nombre) {
        $lista[] = [
            'name'     => $nombre,
            'tmp_name' => $_FILES[$campo]['tmp_name'][$i],
            'error'    => $_FILES[$campo]['error'][$i],
            'size'     => $_FILES[$campo]['size'][$i],
        ];
    }
    return $lista;
}

// Borra del disco una imagen de curso. Solo toca archivos "curso_*" de uploads/
// (nunca avatares ni fotos de profesores).
function borrarArchivoCurso(?string $nombre, string $dir): void
{
    if (empty($nombre) || $nombre !== basename($nombre) || strpos($nombre, 'curso_') !== 0) {
        return;
    }
    if (is_file($dir . $nombre)) {
        @unlink($dir . $nombre);
    }
}

// Si el total de imagenes supera post_max_size, PHP descarta TODO el formulario sin avisar
if ($_SERVER['REQUEST_METHOD'] === 'POST' && empty($_POST) && empty($_FILES) && (int) ($_SERVER['CONTENT_LENGTH'] ?? 0) > 0) {
    $mensaje = 'Las imágenes pesan demasiado para el servidor (límite total: ' . ini_get('post_max_size') . '). No se guardó nada: sube menos imágenes a la vez o más livianas.';
    $tipoAlerta = 'danger';
}

// ---- CONTROLADOR: Crear / Actualizar ----
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['accion'] ?? '') === 'guardar') {
    $id = (int) ($_POST['id'] ?? 0);
    $datos = [
        'nombre'      => trim($_POST['nombre'] ?? ''),
        'descripcion' => trim($_POST['descripcion'] ?? ''),
        'categoria'   => trim($_POST['categoria'] ?? ''),
        'activo'      => isset($_POST['activo']),
    ];

    if ($datos['nombre'] === '' || $datos['categoria'] === '') {
        $mensaje = 'Nombre y categoría son obligatorios.';
        $tipoAlerta = 'danger';
    } else {
        $avisos = [];
        try {
            $actual = $id > 0 ? $cursoModel->buscarPorId($id) : false;

            if ($id > 0) {
                $cursoModel->actualizar($id, $datos);
                $msg = 'Curso actualizado correctamente.';
            } else {
                $id = $cursoModel->crear($datos);
                $msg = 'Curso creado correctamente.';
            }

            // ---- Imagen de portada: reemplazar o quitar ----
            $errPortada = null;
            $nuevaPortada = procesarImagenSubida($_FILES['imagen'] ?? [], 'curso_portada_' . $id, $dirSubida, $errPortada);
            if ($errPortada) {
                $avisos[] = $errPortada;
            }
            if ($nuevaPortada) {
                $cursoModel->actualizarPortada($id, $nuevaPortada);
                if ($actual && !empty($actual['imagen'])) {
                    borrarArchivoCurso($actual['imagen'], $dirSubida);
                }
            } elseif (!empty($_POST['quitar_portada']) && $actual && !empty($actual['imagen'])) {
                $cursoModel->actualizarPortada($id, null);
                borrarArchivoCurso($actual['imagen'], $dirSubida);
            }

            // ---- Galeria (carrusel): eliminar las marcadas y agregar las nuevas ----
            $archivosGaleria = array_filter(archivosMultiples('galeria'), fn($f) => $f['error'] !== UPLOAD_ERR_NO_FILE);
            if ($galeriaDisponible) {
                foreach ((array) ($_POST['eliminar_galeria'] ?? []) as $imagenId) {
                    $img = $cursoModel->buscarImagenGaleria((int) $imagenId);
                    if ($img && (int) $img['curso_id'] === $id) { // solo imagenes de ESTE curso
                        $cursoModel->eliminarImagenGaleria((int) $imagenId);
                        borrarArchivoCurso($img['imagen'], $dirSubida);
                    }
                }

                $espacios = CursoModel::MAX_GALERIA - $cursoModel->contarGaleria($id);
                foreach ($archivosGaleria as $f) {
                    if ($espacios <= 0) {
                        $avisos[] = 'La galería admite máximo ' . CursoModel::MAX_GALERIA . ' imágenes; las que sobraban no se subieron.';
                        break;
                    }
                    $errImg = null;
                    $nombreImg = procesarImagenSubida($f, 'curso_gal_' . $id, $dirSubida, $errImg);
                    if ($errImg) {
                        $avisos[] = $errImg;
                    } elseif ($nombreImg) {
                        $cursoModel->agregarImagenGaleria($id, $nombreImg);
                        $espacios--;
                    }
                }
            } elseif (!empty($archivosGaleria)) {
                $avisos[] = 'No se pudo crear la tabla de la galería, por eso no se subieron las imágenes del carrusel (ver aviso arriba).';
            }

            $estado = empty($avisos) ? 'ok' : 'warning';
            if (!empty($avisos)) {
                $msg .= ' Pero: ' . implode(' ', $avisos);
            }
            header("Location: cursos.php?status=" . $estado . "&msg=" . urlencode($msg));
            exit();
        } catch (PDOException $e) {
            $mensaje = 'Error al guardar: ' . $e->getMessage();
            $tipoAlerta = 'danger';
        }
    }
}

// ---- CONTROLADOR: Eliminar ----
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['accion'] ?? '') === 'eliminar') {
    $id = (int) ($_POST['id'] ?? 0);
    $cursoBorrar = $cursoModel->buscarPorId($id);
    if ($cursoBorrar) {
        $imagenesBorrar = $cursoModel->listarGaleria($id);
        $cursoModel->eliminar($id); // las filas de la galeria se borran solas (ON DELETE CASCADE)
        // ...y tambien se limpian los archivos para no dejar basura en uploads/
        foreach ($imagenesBorrar as $im) {
            borrarArchivoCurso($im['imagen'], $dirSubida);
        }
        borrarArchivoCurso($cursoBorrar['imagen'] ?? null, $dirSubida);
    }
    header("Location: cursos.php?status=ok&msg=" . urlencode('Curso eliminado correctamente.'));
    exit();
}

if (($_GET['status'] ?? '') === 'ok') { $mensaje = $_GET['msg'] ?? 'Operación exitosa.'; $tipoAlerta = 'success'; }
if (($_GET['status'] ?? '') === 'warning') { $mensaje = $_GET['msg'] ?? 'Operación realizada con avisos.'; $tipoAlerta = 'warning'; }

$cursoEditar = isset($_GET['editar']) ? $cursoModel->buscarPorId((int) $_GET['editar']) : null;
$galeriaEditar = $cursoEditar ? $cursoModel->listarGaleria((int) $cursoEditar['id']) : [];
$cursos = $cursoModel->listarTodos();
?>
<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <title>Catálogo de Cursos - Sistema Prisma</title>
        <link rel="icon" type="image/x-icon" href="../img/Logo.ico" />
        <link href="../css/styles.css?v=5" rel="stylesheet" />
        <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
    </head>
    <body class="sb-nav-fixed">
        <?php $rutaBase = '../'; require '../partials/navbar.php'; ?>
        <div id="layoutSidenav">
            <div id="layoutSidenav_nav">
                <?php $rutaBase = '../'; $activo = 'admin_cursos'; require '../partials/sidebar.php'; ?>
            </div>
            <div id="layoutSidenav_content">
                <main>
                    <div class="container-fluid px-4">
                        <h1 class="mt-4">Catálogo de Cursos</h1>
                        <ol class="breadcrumb mb-4">
                            <li class="breadcrumb-item"><a href="index.php">Administración</a></li>
                            <li class="breadcrumb-item active">Catálogo de Cursos</li>
                        </ol>

                        <?php if ($mensaje): ?>
                        <div class="alert alert-<?php echo $tipoAlerta; ?> alert-dismissible fade show" role="alert">
                            <?php echo htmlspecialchars($mensaje); ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                        <?php endif; ?>

                        <?php if (!$galeriaDisponible): ?>
                        <div class="alert alert-warning">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            No se pudo crear la tabla del carrusel (<code>cursos_galeria</code>). Ejecuta el archivo <strong>cursos_galeria.sql</strong> en phpMyAdmin (pestaña SQL) para activar las galerías.
                        </div>
                        <?php endif; ?>

                        <div class="card mb-4 shadow-sm">
                            <div class="card-header">
                                <i class="fas fa-<?php echo $cursoEditar ? 'edit' : 'plus'; ?> me-1"></i>
                                <?php echo $cursoEditar ? 'Editar Curso' : 'Nuevo Curso'; ?>
                            </div>
                            <div class="card-body">
                                <form method="POST" action="cursos.php" enctype="multipart/form-data" class="row g-3">
                                    <input type="hidden" name="accion" value="guardar">
                                    <input type="hidden" name="id" value="<?php echo $cursoEditar['id'] ?? 0; ?>">
                                    <div class="col-md-4">
                                        <label class="form-label">Nombre del curso</label>
                                        <input type="text" name="nombre" class="form-control" required
                                            value="<?php echo htmlspecialchars($cursoEditar['nombre'] ?? ''); ?>">
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label">Categoría</label>
                                        <input type="text" name="categoria" class="form-control" list="listaCategorias" required
                                            placeholder="Ej: Panadería, Mantenimiento de Aires..."
                                            value="<?php echo htmlspecialchars($cursoEditar['categoria'] ?? ''); ?>">
                                        <datalist id="listaCategorias">
                                            <?php foreach ($categoriasExistentes as $cat): ?>
                                            <option value="<?php echo htmlspecialchars($cat); ?>">
                                            <?php endforeach; ?>
                                        </datalist>
                                        <div class="form-text">Puedes elegir una existente o escribir una categoría nueva.</div>
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label">Descripción</label>
                                        <input type="text" name="descripcion" class="form-control"
                                            value="<?php echo htmlspecialchars($cursoEditar['descripcion'] ?? ''); ?>">
                                    </div>
                                    <div class="col-md-2 d-flex align-items-end">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="activo" id="activoCheck"
                                                <?php echo (!isset($cursoEditar) || !empty($cursoEditar['activo'])) ? 'checked' : ''; ?>>
                                            <label class="form-check-label" for="activoCheck">Activo</label>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label">Imagen de portada</label>
                                        <input type="file" name="imagen" class="form-control" accept="image/*">
                                        <div class="form-text">Es la miniatura del curso (lista de cursos y Mis Cursos) y la primera imagen del carrusel. Opcional.</div>
                                        <?php if (!empty($cursoEditar['imagen'])): ?>
                                        <div class="d-flex align-items-center gap-3 mt-2">
                                            <img src="../uploads/<?php echo htmlspecialchars($cursoEditar['imagen']); ?>" style="height:60px;border-radius:6px;" alt="Portada actual">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" name="quitar_portada" id="quitarPortada" value="1">
                                                <label class="form-check-label text-danger" for="quitarPortada"><i class="fas fa-trash-alt me-1"></i> Quitar imagen de portada</label>
                                            </div>
                                        </div>
                                        <div class="form-text">Sube una nueva solo si quieres reemplazarla.</div>
                                        <?php endif; ?>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Identidad visual (automática)</label>
                                        <div id="previaIdentidad" class="border rounded p-2 d-flex align-items-center">
                                            <i class="fas fa-book me-2" id="previaIcono" style="font-size:1.3rem;"></i>
                                            <span id="previaTexto" class="small text-muted">Se asigna sola según el nombre/categoría</span>
                                        </div>
                                    </div>

                                    <div class="col-12">
                                        <label class="form-label"><i class="fas fa-images me-1"></i> Galería del carrusel</label>
                                        <input type="file" name="galeria[]" class="form-control" accept="image/*" multiple>
                                        <div class="form-text">
                                            Son las imágenes que van rotando en la página del curso. Puedes elegir varias a la vez · máximo 5 MB cada una · hasta <?php echo CursoModel::MAX_GALERIA; ?> por curso.
                                        </div>
                                        <?php if ($cursoEditar): ?>
                                            <?php if (!empty($galeriaEditar)): ?>
                                            <div class="row g-2 mt-1">
                                                <?php foreach ($galeriaEditar as $gi): ?>
                                                <div class="col-6 col-md-3 col-xl-2">
                                                    <div class="border rounded p-1 text-center galeria-item">
                                                        <img src="../uploads/<?php echo htmlspecialchars($gi['imagen']); ?>" style="width:100%;height:90px;object-fit:cover;border-radius:4px;" alt="Imagen de la galería">
                                                        <div class="form-check d-inline-block mt-1">
                                                            <input class="form-check-input chk-eliminar" type="checkbox" name="eliminar_galeria[]" value="<?php echo (int) $gi['id']; ?>" id="elimGal<?php echo (int) $gi['id']; ?>">
                                                            <label class="form-check-label text-danger small" for="elimGal<?php echo (int) $gi['id']; ?>">Eliminar</label>
                                                        </div>
                                                    </div>
                                                </div>
                                                <?php endforeach; ?>
                                            </div>
                                            <div class="form-text">Marca «Eliminar» en las que quieras quitar y pulsa <strong>Actualizar</strong>.</div>
                                            <?php else: ?>
                                            <div class="form-text">Este curso aún no tiene imágenes en la galería.</div>
                                            <?php endif; ?>
                                        <?php endif; ?>
                                    </div>

                                    <div class="col-12">
                                        <button type="submit" class="btn btn-dark"><i class="fas fa-save me-1"></i> <?php echo $cursoEditar ? 'Actualizar' : 'Crear'; ?></button>
                                        <?php if ($cursoEditar): ?>
                                        <a href="cursos.php" class="btn btn-outline-secondary">Cancelar edición</a>
                                        <?php endif; ?>
                                    </div>
                                </form>
                            </div>
                        </div>

                        <div class="card shadow-sm">
                            <div class="card-header"><i class="fas fa-table me-1"></i> Lista de Cursos</div>
                            <div class="card-body table-responsive">
                                <table class="table table-hover align-middle">
                                    <thead><tr><th>Imagen</th><th>Nombre</th><th>Categoría</th><th>Descripción</th><th>Estado</th><th class="text-end">Acciones</th></tr></thead>
                                    <tbody>
                                    <?php foreach ($cursos as $c): $color = colorParaCurso($c['categoria']); $icono = iconoParaCurso($c['categoria']); ?>
                                        <tr>
                                            <td>
                                                <?php if (!empty($c['imagen'])): ?>
                                                    <img src="../uploads/<?php echo htmlspecialchars($c['imagen']); ?>" style="width:50px;height:50px;object-fit:cover;border-radius:6px;">
                                                <?php else: ?>
                                                    <div style="width:50px;height:50px;border-radius:6px;background:<?php echo $color; ?>;display:flex;align-items:center;justify-content:center;">
                                                        <i class="fas <?php echo $icono; ?> text-white"></i>
                                                    </div>
                                                <?php endif; ?>
                                            </td>
                                            <td><?php echo htmlspecialchars($c['nombre']); ?></td>
                                            <td><span class="badge" style="background:<?php echo $color; ?>;"><i class="fas <?php echo $icono; ?> me-1"></i><?php echo htmlspecialchars($c['categoria']); ?></span></td>
                                            <td class="text-muted small"><?php echo htmlspecialchars($c['descripcion']); ?></td>
                                            <td><?php echo $c['activo'] ? '<span class="badge bg-success">Activo</span>' : '<span class="badge bg-secondary">Inactivo</span>'; ?></td>
                                            <td class="text-end">
                                                <a href="cursos.php?editar=<?php echo $c['id']; ?>" class="btn btn-sm btn-outline-primary"><i class="fas fa-edit"></i></a>
                                                <form action="cursos.php" method="POST" class="d-inline" onsubmit="return confirm('¿Eliminar este curso del catálogo?');">
                                                    <input type="hidden" name="accion" value="eliminar">
                                                    <input type="hidden" name="id" value="<?php echo $c['id']; ?>">
                                                    <button type="submit" class="btn btn-sm btn-outline-danger"><i class="fas fa-trash-alt"></i></button>
                                                </form>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                    <?php if (empty($cursos)): ?>
                                        <tr><td colspan="6" class="text-center text-muted py-4">No hay cursos en el catálogo.</td></tr>
                                    <?php endif; ?>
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
            // Vista previa de la identidad visual automatica (solo informativa;
            // el color/icono real se calcula en el servidor con la misma logica)
            const mapaIconos = [
                [/pan|reposter|pastel/, 'fa-bread-slice'],
                [/bell|estil|peluq|cosmet/, 'fa-cut'],
                [/farmac|salud|medic/, 'fa-pills'],
                [/aire|climat|refriger/, 'fa-wind'],
                [/mantenim|repar|tecnic|mecan/, 'fa-tools'],
                [/sistem|program|software|comput/, 'fa-laptop-code'],
                [/cocina|gastro|culinari/, 'fa-utensils'],
                [/pintur|decorac/, 'fa-paint-roller'],
                [/construc|alba|carpint/, 'fa-hammer'],
                [/electric|electron/, 'fa-bolt'],
            ];
            const paletaColores = ['#845ef7', '#ff6b6b', '#22b8cf', '#f76707', '#20c997', '#e64980', '#748ffc'];
            const coloresFijos = { 'panadería': '#4dabf7', 'panaderia': '#4dabf7', 'belleza': '#e0b04c', 'farmacia': '#51cf66' };

            function hashTexto(str) {
                let hash = 0;
                for (let i = 0; i < str.length; i++) { hash = (hash * 31 + str.charCodeAt(i)) >>> 0; }
                return hash;
            }
            function actualizarPrevia() {
                const categoria = (document.querySelector('[name="categoria"]').value || '').trim().toLowerCase();
                if (!categoria) {
                    document.getElementById('previaTexto').textContent = 'Se asigna sola según el nombre/categoría';
                    return;
                }
                let icono = 'fa-book';
                for (const [regex, ic] of mapaIconos) { if (regex.test(categoria)) { icono = ic; break; } }
                let color = coloresFijos[categoria] || paletaColores[hashTexto(categoria) % paletaColores.length];
                document.getElementById('previaIcono').className = 'fas ' + icono + ' me-2';
                document.getElementById('previaIcono').style.color = color;
                document.getElementById('previaTexto').textContent = 'Icono y color asignados automáticamente para "' + categoria + '"';
            }
            // Atenua las imagenes de la galeria marcadas para eliminar (se aplican al pulsar Actualizar)
            document.querySelectorAll('.chk-eliminar').forEach(chk => {
                chk.addEventListener('change', () => {
                    const caja = chk.closest('.galeria-item');
                    caja.style.opacity = chk.checked ? '0.35' : '1';
                    caja.classList.toggle('border-danger', chk.checked);
                });
            });
            document.querySelector('[name="categoria"]').addEventListener('input', actualizarPrevia);
            actualizarPrevia();
        </script>
    </body>
</html>
