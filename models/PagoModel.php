<?php
// models/PagoModel.php
// Capa de datos de la tabla `pagos`: una fila por cuota mensual de cada inscripción.

class PagoModel
{
    private PDO $db;

    public function __construct(PDO $conexion)
    {
        $this->db = $conexion;
    }

    // Totales para las tarjetas del panel (si la tabla aún no existe, devuelve ceros)
    public function resumen(): array
    {
        $vacio = ['recaudado' => 0.0, 'pagados' => 0, 'pendientes' => 0, 'por_cobrar' => 0.0];
        try {
            $f = $this->db->query(
                "SELECT COALESCE(SUM(CASE WHEN estado = 'pagado' THEN monto END), 0) AS recaudado,
                        SUM(estado = 'pagado') AS pagados,
                        SUM(estado = 'pendiente') AS pendientes,
                        COALESCE(SUM(CASE WHEN estado = 'pendiente' THEN monto END), 0) AS por_cobrar
                 FROM pagos"
            )->fetch(PDO::FETCH_ASSOC);
            return [
                'recaudado'  => (float) $f['recaudado'],
                'pagados'    => (int) $f['pagados'],
                'pendientes' => (int) $f['pendientes'],
                'por_cobrar' => (float) $f['por_cobrar'],
            ];
        } catch (PDOException $e) {
            return $vacio;
        }
    }

    // Lista de pagos con estudiante, curso y profesor ($estado: 'pagado' | 'pendiente' | null)
    public function listar(?string $estado = null): array
    {
        $sql = "SELECT pg.*, u.nombres, u.apellidos, i.curso, pr.nombre AS profesor_nombre
                FROM pagos pg
                JOIN inscripciones i ON i.id = pg.inscripcion_id
                JOIN usuarios u ON u.id = i.usuario_id
                LEFT JOIN profesores pr ON pr.id = i.profesor_id";
        $params = [];
        if ($estado !== null) {
            $sql .= " WHERE pg.estado = :estado";
            $params[':estado'] = $estado;
        }
        $sql .= " ORDER BY pg.id DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Inscripciones para el selector del formulario, con cuotas pagadas y cuotas totales
    public function inscripcionesParaPago(): array
    {
        $stmt = $this->db->query(
            "SELECT i.id, i.curso, u.nombres, u.apellidos, pr.fecha_inicio, pr.fecha_fin,
                    (SELECT COUNT(*) FROM pagos pg WHERE pg.inscripcion_id = i.id AND pg.estado = 'pagado') AS pagadas
             FROM inscripciones i
             JOIN usuarios u ON u.id = i.usuario_id
             LEFT JOIN profesores pr ON pr.id = i.profesor_id
             ORDER BY u.apellidos, u.nombres, i.curso"
        );
        $filas = $stmt->fetchAll(PDO::FETCH_ASSOC);
        foreach ($filas as &$f) {
            $f['total_cuotas'] = cuotasDelCurso($f['fecha_inicio'], $f['fecha_fin']);
        }
        return $filas;
    }

    // Próxima cuota por pagar de una inscripción (la pendiente más antigua o la siguiente)
    // Devuelve ['numero', 'vencimiento', 'pago_id'] o null si ya pagó todas.
    public function cuotaSiguiente(int $inscripcionId): ?array
    {
        $stmt = $this->db->prepare(
            "SELECT i.id, pr.fecha_inicio, pr.fecha_fin FROM inscripciones i
             LEFT JOIN profesores pr ON pr.id = i.profesor_id WHERE i.id = :id"
        );
        $stmt->execute([':id' => $inscripcionId]);
        $insc = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$insc) {
            return null;
        }
        $total = cuotasDelCurso($insc['fecha_inicio'], $insc['fecha_fin']);

        // 1) ¿hay una cuota pendiente ya generada?
        $stmt = $this->db->prepare(
            "SELECT id, numero_cuota, fecha_vencimiento FROM pagos
             WHERE inscripcion_id = :id AND estado = 'pendiente' ORDER BY numero_cuota ASC LIMIT 1"
        );
        $stmt->execute([':id' => $inscripcionId]);
        $pend = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($pend) {
            return ['numero' => (int) $pend['numero_cuota'], 'vencimiento' => $pend['fecha_vencimiento'], 'pago_id' => (int) $pend['id']];
        }

        // 2) si no, la siguiente al último número registrado
        $stmt = $this->db->prepare("SELECT COALESCE(MAX(numero_cuota), 0) FROM pagos WHERE inscripcion_id = :id");
        $stmt->execute([':id' => $inscripcionId]);
        $numero = (int) $stmt->fetchColumn() + 1;
        if ($numero > $total) {
            return null;
        }
        $base = $insc['fecha_inicio'] ?: date('Y-m-d');
        $venc = date('Y-m-d', strtotime($base . ' +' . ($numero - 1) . ' months'));
        return ['numero' => $numero, 'vencimiento' => $venc, 'pago_id' => null];
    }

    // Registra el pago de la próxima cuota. Devuelve un texto de error o '' si salió bien.
    public function registrar(int $inscripcionId, string $metodo, string $fechaPago): string
    {
        if (!in_array($metodo, ['efectivo', 'transferencia', 'tarjeta'], true)) {
            return 'Elige un método de pago válido.';
        }
        $cuota = $this->cuotaSiguiente($inscripcionId);
        if ($cuota === null) {
            return 'Esta inscripción no existe o ya tiene todas sus cuotas pagadas.';
        }
        $momento = date('Y-m-d H:i:s', strtotime($fechaPago . ' ' . date('H:i:s')));

        if ($cuota['pago_id'] !== null) { // la cuota estaba pendiente: se marca como pagada
            $stmt = $this->db->prepare(
                "UPDATE pagos SET estado = 'pagado', metodo_pago = :m, fecha_pago = :f WHERE id = :id"
            );
            $stmt->execute([':m' => $metodo, ':f' => $momento, ':id' => $cuota['pago_id']]);
        } else {                          // cuota nueva
            $stmt = $this->db->prepare(
                "INSERT INTO pagos (inscripcion_id, numero_cuota, monto, metodo_pago, estado, fecha_vencimiento, fecha_pago)
                 VALUES (:i, :n, :monto, :m, 'pagado', :v, :f)"
            );
            $stmt->execute([
                ':i' => $inscripcionId, ':n' => $cuota['numero'], ':monto' => PRECIO_MENSUAL,
                ':m' => $metodo, ':v' => $cuota['vencimiento'], ':f' => $momento,
            ]);
        }
        return '';
    }

    public function eliminar(int $id): bool
    {
        $stmt = $this->db->prepare("DELETE FROM pagos WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }
}
