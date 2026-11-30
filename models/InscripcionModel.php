<?php
// models/InscripcionModel.php
// Modelo (capa de datos) para la tabla `inscripciones`. CRUD completo
// (Create/Delete ya existian en el proyecto original; aqui se centralizan
// y se añade Update, que faltaba, para que el modulo quede completo).

class InscripcionModel
{
    private PDO $db;

    public function __construct(PDO $conexion)
    {
        $this->db = $conexion;
    }

    // ---- CREATE ----
    public function crear(int $usuarioId, int $profesorId, string $curso, string $horario, string $especialidad): int
    {
        $stmt = $this->db->prepare(
            "INSERT INTO inscripciones (usuario_id, profesor_id, curso, horario, especialidad)
             VALUES (:id, :profesor, :curso, :horario, :especialidad)"
        );
        $stmt->execute([
            ':id' => $usuarioId, ':profesor' => $profesorId, ':curso' => $curso,
            ':horario' => $horario, ':especialidad' => $especialidad,
        ]);
        return (int) $this->db->lastInsertId();
    }

    // ---- READ ----
    public function buscarPorId(int $id): array|false
    {
        $stmt = $this->db->prepare("SELECT * FROM inscripciones WHERE id = :id");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function porUsuario(int $usuarioId): array
    {
        $stmt = $this->db->prepare(
            "SELECT i.*, p.nombre AS profesor_nombre, p.fecha_inicio, p.fecha_fin
             FROM inscripciones i LEFT JOIN profesores p ON p.id = i.profesor_id
             WHERE i.usuario_id = :id ORDER BY i.fecha_inscripcion DESC"
        );
        $stmt->execute([':id' => $usuarioId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function existeUsuarioCurso(int $usuarioId, string $curso): bool
    {
        $stmt = $this->db->prepare("SELECT id FROM inscripciones WHERE usuario_id = :id AND curso = :curso");
        $stmt->execute([':id' => $usuarioId, ':curso' => $curso]);
        return (bool) $stmt->fetch();
    }

    public function listarTodas(): array
    {
        $stmt = $this->db->query(
            "SELECT i.*, u.nombres, u.apellidos, u.correo, p.nombre AS profesor_nombre
             FROM inscripciones i
             JOIN usuarios u ON u.id = i.usuario_id
             LEFT JOIN profesores p ON p.id = i.profesor_id
             ORDER BY i.fecha_inscripcion DESC"
        );
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function contarPorProfesor(int $profesorId): int
    {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM inscripciones WHERE profesor_id = :pid");
        $stmt->execute([':pid' => $profesorId]);
        return (int) $stmt->fetchColumn();
    }

    // ---- UPDATE ---- (antes no existia: permite al admin reasignar horario/profesor)
    public function actualizar(int $id, string $horario, string $especialidad, ?int $profesorId): bool
    {
        $stmt = $this->db->prepare(
            "UPDATE inscripciones SET horario = :horario, especialidad = :especialidad, profesor_id = :profesor
             WHERE id = :id"
        );
        return $stmt->execute([
            ':horario' => $horario, ':especialidad' => $especialidad, ':profesor' => $profesorId, ':id' => $id
        ]);
    }

    // ---- DELETE ----
    public function eliminar(int $id): bool
    {
        $stmt = $this->db->prepare("DELETE FROM inscripciones WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }
}
