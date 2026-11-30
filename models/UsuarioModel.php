<?php
// models/UsuarioModel.php
// Modelo (capa de datos) para la tabla `usuarios`.
// Toda consulta SQL relacionada a usuarios vive aqui; controladores y vistas
// no deben escribir SQL directamente, solo llamar a estos metodos.

class UsuarioModel
{
    private PDO $db;

    public function __construct(PDO $conexion)
    {
        $this->db = $conexion;
    }

    // ---- CREATE ----
    public function crear(array $datos): int
    {
        $stmt = $this->db->prepare(
            "INSERT INTO usuarios (nombres, apellidos, cedula, correo, contrasena, rol)
             VALUES (:nombres, :apellidos, :cedula, :correo, :contrasena, :rol)"
        );
        $stmt->execute([
            ':nombres'    => $datos['nombres'],
            ':apellidos'  => $datos['apellidos'],
            ':cedula'     => $datos['cedula'],
            ':correo'     => $datos['correo'],
            ':contrasena' => $datos['contrasena'], // ya debe venir con password_hash()
            ':rol'        => $datos['rol'] ?? 'estudiante',
        ]);
        return (int) $this->db->lastInsertId();
    }

    // ---- READ ----
    public function buscarPorId(int $id): array|false
    {
        $stmt = $this->db->prepare("SELECT * FROM usuarios WHERE id = :id");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function buscarPorCorreo(string $correo): array|false
    {
        $stmt = $this->db->prepare("SELECT * FROM usuarios WHERE correo = :correo");
        $stmt->execute([':correo' => $correo]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function existeCorreoOCedula(string $correo, string $cedula): bool
    {
        $stmt = $this->db->prepare("SELECT id FROM usuarios WHERE correo = :correo OR cedula = :cedula");
        $stmt->execute([':correo' => $correo, ':cedula' => $cedula]);
        return (bool) $stmt->fetch();
    }

    public function listarTodos(): array
    {
        $stmt = $this->db->query(
            "SELECT id, nombres, apellidos, cedula, correo, rol, fecha_registro
             FROM usuarios ORDER BY fecha_registro DESC"
        );
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // ---- UPDATE ----
    public function actualizarDatos(int $id, string $nombres, string $apellidos, string $cedula): bool
    {
        $stmt = $this->db->prepare(
            "UPDATE usuarios SET nombres = :nombres, apellidos = :apellidos, cedula = :cedula WHERE id = :id"
        );
        return $stmt->execute([
            ':nombres' => $nombres, ':apellidos' => $apellidos, ':cedula' => $cedula, ':id' => $id
        ]);
    }

    public function actualizarFoto(int $id, string $nombreFoto): bool
    {
        $stmt = $this->db->prepare("UPDATE usuarios SET foto_perfil = :foto WHERE id = :id");
        return $stmt->execute([':foto' => $nombreFoto, ':id' => $id]);
    }

    public function actualizarPassword(int $id, string $passwordHash): bool
    {
        $stmt = $this->db->prepare("UPDATE usuarios SET contrasena = :pass WHERE id = :id");
        return $stmt->execute([':pass' => $passwordHash, ':id' => $id]);
    }

    public function actualizarRol(int $id, string $rol): bool
    {
        $rol = in_array($rol, ['estudiante', 'admin'], true) ? $rol : 'estudiante';
        $stmt = $this->db->prepare("UPDATE usuarios SET rol = :rol WHERE id = :id");
        return $stmt->execute([':rol' => $rol, ':id' => $id]);
    }

    // ---- DELETE ----
    public function eliminar(int $id): bool
    {
        $stmt = $this->db->prepare("DELETE FROM usuarios WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }

    public function contarAdmins(): int
    {
        $stmt = $this->db->query("SELECT COUNT(*) FROM usuarios WHERE rol = 'admin'");
        return (int) $stmt->fetchColumn();
    }
}
