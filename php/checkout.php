<?php
// php/checkout.php
// Confirma el pedido: crea el pedido, las inscripciones y la 1.a cuota (pago simulado).
// Si algun curso falla (ya inscrito, choque de horario o sin cupo) se cancela todo.

session_start();
require_once 'conexion.php';
require_once 'helpers.php';

if (!isset($_SESSION['usuario_id'])) {
    header("Location: ../login.php");
    exit();
}
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ../vistas/carrito.php");
    exit();
}

$idUsuario = (int) $_SESSION['usuario_id'];
$carrito   = $_SESSION['carrito'] ?? [];
$metodo    = $_POST['metodo_pago'] ?? '';

// Validaciones basicas del pedido
if (empty($carrito)) {
    header("Location: ../vistas/carrito.php?status=vacio");
    exit();
}
if (!in_array($metodo, ['tarjeta', 'transferencia'], true)) {
    header("Location: ../vistas/carrito.php?status=sin_metodo");
    exit();
}

try {
    $conexion->beginTransaction();

    // Franjas de horario que el estudiante ya tiene ocupadas
    $franjas = [];
    $stmt = $conexion->prepare("SELECT curso, horario FROM inscripciones WHERE usuario_id = :id");
    $stmt->execute([':id' => $idUsuario]);
    foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $fila) {
        $franjas[slotHorario($fila['horario'])] = $fila['curso'];
    }

    // 1) Registrar el pedido (total = 1.a cuota de cada curso)
    $total = PRECIO_MENSUAL * count($carrito);
    $conexion->prepare("INSERT INTO pedidos (usuario_id, total, metodo_pago, estado) VALUES (:u, :t, :m, 'pagado')")
             ->execute([':u' => $idUsuario, ':t' => $total, ':m' => $metodo]);
    $pedidoId = (int) $conexion->lastInsertId();

    foreach ($carrito as $item) {
        $curso = $item['curso'];
        $slot  = slotHorario($item['horario']);

        // 2) Revalidar: mismo curso, choque de horario y cupo
        $ya = $conexion->prepare("SELECT id FROM inscripciones WHERE usuario_id = :id AND curso = :c");
        $ya->execute([':id' => $idUsuario, ':c' => $curso]);
        if ($ya->fetch()) {
            throw new RuntimeException("Ya estás inscrito en $curso.");
        }
        if (isset($franjas[$slot])) {
            throw new RuntimeException("El horario de $curso choca con {$franjas[$slot]}.");
        }
        $profesorId = profesorConCupo($conexion, $curso);
        if ($profesorId === null) {
            throw new RuntimeException("$curso ya no tiene cupos disponibles.");
        }

        // 3) Crear la inscripcion (descuenta un cupo del profesor)
        $conexion->prepare(
            "INSERT INTO inscripciones (usuario_id, profesor_id, curso, horario, especialidad, pedido_id)
             VALUES (:u, :p, :c, :h, :e, :ped)"
        )->execute([
            ':u' => $idUsuario, ':p' => $profesorId, ':c' => $curso,
            ':h' => $item['horario'], ':e' => $item['especialidad'], ':ped' => $pedidoId,
        ]);
        $inscripcionId = (int) $conexion->lastInsertId();

        // 4) Registrar la 1.a cuota como pagada (pago simulado)
        $stmtProf = $conexion->prepare("SELECT fecha_inicio FROM profesores WHERE id = :p");
        $stmtProf->execute([':p' => $profesorId]);
        $vence = $stmtProf->fetchColumn() ?: date('Y-m-d');
        $conexion->prepare(
            "INSERT INTO pagos (inscripcion_id, numero_cuota, monto, metodo_pago, estado, fecha_vencimiento, fecha_pago)
             VALUES (:i, 1, :m, :met, 'pagado', :v, NOW())"
        )->execute([':i' => $inscripcionId, ':m' => PRECIO_MENSUAL, ':met' => $metodo, ':v' => $vence]);

        $franjas[$slot] = $curso; // esa franja ya queda ocupada
    }

    $conexion->commit();
    unset($_SESSION['carrito']);
    header("Location: ../vistas/pedido.php?id=$pedidoId");
    exit();

} catch (RuntimeException $e) {
    // Fallo de una regla de negocio: se deshace todo el pedido
    if ($conexion->inTransaction()) { $conexion->rollBack(); }
    $_SESSION['carrito_error'] = $e->getMessage();
    header("Location: ../vistas/carrito.php?status=error");
    exit();
} catch (PDOException $e) {
    if ($conexion->inTransaction()) { $conexion->rollBack(); }
    $_SESSION['carrito_error'] = 'No se pudo registrar el pedido. Intenta de nuevo.';
    header("Location: ../vistas/carrito.php?status=error");
    exit();
}
