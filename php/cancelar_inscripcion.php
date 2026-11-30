<?php
// php/cancelar_inscripcion.php
// Permite que el estudiante cancele su cupo en un curso (libera el cupo automaticamente,
// ya que el "cupo disponible" se calcula contando filas reales en inscripciones)

session_start();
require_once 'conexion.php';

if (!isset($_SESSION['usuario_id'])) {
    header("Location: ../login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ../vistas/mis-cursos.php");
    exit();
}

$curso = $_POST['curso'] ?? '';
$idUsuario = $_SESSION['usuario_id'];

try {
    // Por seguridad, solo se puede cancelar un curso que AUN no haya terminado
    $stmt = $conexion->prepare(
        "SELECT i.id, p.fecha_fin
         FROM inscripciones i
         LEFT JOIN profesores p ON p.id = i.profesor_id
         WHERE i.usuario_id = :id AND i.curso = :curso"
    );
    $stmt->execute([':id' => $idUsuario, ':curso' => $curso]);
    $insc = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$insc) {
        header("Location: ../vistas/mis-cursos.php?status=no_encontrado");
        exit();
    }

    if (!empty($insc['fecha_fin']) && strtotime($insc['fecha_fin']) < strtotime(date('Y-m-d'))) {
        header("Location: ../vistas/mis-cursos.php?status=curso_finalizado");
        exit();
    }

    $delete = $conexion->prepare("DELETE FROM inscripciones WHERE id = :id");
    $delete->execute([':id' => $insc['id']]);

    header("Location: ../vistas/mis-cursos.php?status=cancelado");
    exit();

} catch (PDOException $e) {
    header("Location: ../vistas/mis-cursos.php?status=error");
    exit();
}
