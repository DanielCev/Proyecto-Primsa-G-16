<?php
// models/ProfesorModel.php
// Modelo (capa de datos) para la tabla `profesores`. CRUD completo.

class ProfesorModel
{
    private PDO $db;

    public function __construct(PDO $conexion)
    {
        $this->db = $conexion;
    }

    // ---- CREATE ----
    public function crear(array $d): int
    {
        $stmt = $this->db->prepare(
            "INSERT INTO profesores (nombre, curso, foto, cupo_maximo, fecha_inicio, fecha_fin)
             VALUES (:nombre, :curso, :foto, :cupo, :inicio, :fin)"
        );
        $stmt->execute([
            ':nombre' => $d['nombre'],
            ':curso'  => $d['curso'],
            ':foto'   => $d['foto'] ?? null,
            ':cupo'   => $d['cupo_maximo'] ?? 25,
            ':inicio' => $d['fecha_inicio'] ?: null,
            ':fin'    => $d['fecha_fin'] ?: null,
        ]);
        return (int) $this->db->lastInsertId();
    }

    // ---- READ ----
    public function buscarPorId(int $id): array|false
    {
        $stmt = $this->db->prepare("SELECT * FROM profesores WHERE id = :id");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function listarTodos(): array
    {
        $stmt = $this->db->query(
            "SELECT p.*,
                (SELECT COUNT(*) FROM inscripciones i WHERE i.profesor_id = p.id) AS ocupados
             FROM profesores p ORDER BY p.curso ASC, p.nombre ASC"
        );
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function listarPorCurso(string $curso): array
    {
        $stmt = $this->db->prepare("SELECT * FROM profesores WHERE curso = :curso ORDER BY id ASC");
        $stmt->execute([':curso' => $curso]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // ---- UPDATE ----
    public function actualizar(int $id, array $d): bool
    {
        $stmt = $this->db->prepare(
            "UPDATE profesores SET nombre = :nombre, curso = :curso, cupo_maximo = :cupo,
                fecha_inicio = :inicio, fecha_fin = :fin WHERE id = :id"
        );
        return $stmt->execute([
            ':nombre' => $d['nombre'],
            ':curso'  => $d['curso'],
            ':cupo'   => $d['cupo_maximo'] ?? 25,
            ':inicio' => $d['fecha_inicio'] ?: null,
            ':fin'    => $d['fecha_fin'] ?: null,
            ':id'     => $id,
        ]);
    }

    public function actualizarFoto(int $id, string $foto): bool
    {
        $stmt = $this->db->prepare("UPDATE profesores SET foto = :foto WHERE id = :id");
        return $stmt->execute([':foto' => $foto, ':id' => $id]);
    }

    // ---- DELETE ----
    public function eliminar(int $id): bool
    {
        $stmt = $this->db->prepare("DELETE FROM profesores WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }

    // Designa a un profesor existente para un curso (categoría del catálogo).
    // Las fechas son opcionales: si vienen vacías se conservan las actuales.
    public function asignarACurso(int $id, string $curso, ?string $inicio = null, ?string $fin = null): bool
    {
        $sql = "UPDATE profesores SET curso = :curso";
        $params = [':curso' => $curso, ':id' => $id];
        if (!empty($inicio)) {
            $sql .= ", fecha_inicio = :inicio";
            $params[':inicio'] = $inicio;
        }
        if (!empty($fin)) {
            $sql .= ", fecha_fin = :fin";
            $params[':fin'] = $fin;
        }
        $sql .= " WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($params);
    }

    public function contarEstudiantes(int $id): int
    {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM inscripciones WHERE profesor_id = :id");
        $stmt->execute([':id' => $id]);
        return (int) $stmt->fetchColumn();
    }

    public function tieneEstudiantesAsignados(int $id): bool
    {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM inscripciones WHERE profesor_id = :id");
        $stmt->execute([':id' => $id]);
        return ((int) $stmt->fetchColumn()) > 0;
    }
}
