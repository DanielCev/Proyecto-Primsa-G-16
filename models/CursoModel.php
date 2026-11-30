<?php
// models/CursoModel.php
// Modelo (capa de datos) para la tabla `cursos_catalogo`. CRUD completo.
// Este es el 4to modulo: el catalogo de cursos que ofrece el centro,
// administrable desde el panel de administracion.

class CursoModel
{
    // Maximo de imagenes en el carrusel de un curso
    public const MAX_GALERIA = 10;

    private PDO $db;

    public function __construct(PDO $conexion)
    {
        $this->db = $conexion;
    }

    // ---- CREATE ----
    public function crear(array $d): int
    {
        $stmt = $this->db->prepare(
            "INSERT INTO cursos_catalogo (nombre, descripcion, categoria, imagen, activo)
             VALUES (:nombre, :descripcion, :categoria, :imagen, :activo)"
        );
        $stmt->execute([
            ':nombre'      => $d['nombre'],
            ':descripcion' => $d['descripcion'] ?? '',
            ':categoria'   => $d['categoria'],
            ':imagen'      => $d['imagen'] ?? null,
            ':activo'      => !empty($d['activo']) ? 1 : 0,
        ]);
        return (int) $this->db->lastInsertId();
    }

    // ---- READ ----
    public function buscarPorId(int $id): array|false
    {
        $stmt = $this->db->prepare("SELECT * FROM cursos_catalogo WHERE id = :id");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function listarTodos(): array
    {
        $stmt = $this->db->query("SELECT * FROM cursos_catalogo ORDER BY categoria ASC, nombre ASC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function listarActivos(): array
    {
        $stmt = $this->db->query("SELECT * FROM cursos_catalogo WHERE activo = 1 ORDER BY categoria ASC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Categorías ya usadas en el catálogo (para sugerir en el formulario, sin
    // impedir que el administrador escriba una categoría totalmente nueva)
    public function categoriasExistentes(): array
    {
        $stmt = $this->db->query("SELECT DISTINCT categoria FROM cursos_catalogo ORDER BY categoria ASC");
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }

    // ---- UPDATE ----
    public function actualizar(int $id, array $d): bool
    {
        $sql = "UPDATE cursos_catalogo SET nombre = :nombre, descripcion = :descripcion,
                categoria = :categoria, activo = :activo";
        $params = [
            ':nombre'      => $d['nombre'],
            ':descripcion' => $d['descripcion'] ?? '',
            ':categoria'   => $d['categoria'],
            ':activo'      => !empty($d['activo']) ? 1 : 0,
            ':id'          => $id,
        ];

        // La imagen solo se actualiza si se subió una nueva (si no, se conserva la actual)
        if (!empty($d['imagen'])) {
            $sql .= ", imagen = :imagen";
            $params[':imagen'] = $d['imagen'];
        }

        $sql .= " WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($params);
    }

    // ---- IMAGEN DE PORTADA ----
    // Pone (o quita, con null) la imagen de portada del curso
    public function actualizarPortada(int $id, ?string $imagen): bool
    {
        $stmt = $this->db->prepare("UPDATE cursos_catalogo SET imagen = :imagen WHERE id = :id");
        return $stmt->execute([':imagen' => $imagen, ':id' => $id]);
    }

    // ---- GALERIA (carrusel de imagenes de la pagina del curso) ----
    // Crea la tabla la primera vez si no existe (cursos_galeria.sql hace lo mismo a mano).
    public function asegurarTablaGaleria(): void
    {
        $this->db->exec(
            "CREATE TABLE IF NOT EXISTS cursos_galeria (
                id INT NOT NULL AUTO_INCREMENT,
                curso_id INT NOT NULL,
                imagen VARCHAR(255) NOT NULL,
                fecha_creacion TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
                PRIMARY KEY (id),
                KEY idx_galeria_curso (curso_id),
                CONSTRAINT fk_galeria_curso FOREIGN KEY (curso_id) REFERENCES cursos_catalogo (id) ON DELETE CASCADE
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4"
        );
    }

    // Si la tabla aun no existe devuelve [] en vez de romper la pagina
    public function listarGaleria(int $cursoId): array
    {
        try {
            $stmt = $this->db->prepare("SELECT * FROM cursos_galeria WHERE curso_id = :id ORDER BY id ASC");
            $stmt->execute([':id' => $cursoId]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            return [];
        }
    }

    public function contarGaleria(int $cursoId): int
    {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM cursos_galeria WHERE curso_id = :id");
        $stmt->execute([':id' => $cursoId]);
        return (int) $stmt->fetchColumn();
    }

    public function buscarImagenGaleria(int $imagenId): array|false
    {
        $stmt = $this->db->prepare("SELECT * FROM cursos_galeria WHERE id = :id");
        $stmt->execute([':id' => $imagenId]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function agregarImagenGaleria(int $cursoId, string $imagen): int
    {
        $stmt = $this->db->prepare("INSERT INTO cursos_galeria (curso_id, imagen) VALUES (:curso, :imagen)");
        $stmt->execute([':curso' => $cursoId, ':imagen' => $imagen]);
        return (int) $this->db->lastInsertId();
    }

    public function eliminarImagenGaleria(int $imagenId): bool
    {
        $stmt = $this->db->prepare("DELETE FROM cursos_galeria WHERE id = :id");
        return $stmt->execute([':id' => $imagenId]);
    }

    // ---- DELETE ----
    public function eliminar(int $id): bool
    {
        $stmt = $this->db->prepare("DELETE FROM cursos_catalogo WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }
}
