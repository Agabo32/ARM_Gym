<?php
declare(strict_types=1);

class PagoModel
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    public function all(array $filtros = []): array
    {
        $where = ['1=1'];
        $params = [];

        if (!empty($filtros['cliente_id'])) {
            $where[] = 'p.cliente_id = ?';
            $params[] = $filtros['cliente_id'];
        }
        if (!empty($filtros['estado'])) {
            $where[] = 'p.estado = ?';
            $params[] = $filtros['estado'];
        }
        if (!empty($filtros['desde'])) {
            $where[] = 'DATE(p.fecha_pago) >= ?';
            $params[] = $filtros['desde'];
        }
        if (!empty($filtros['hasta'])) {
            $where[] = 'DATE(p.fecha_pago) <= ?';
            $params[] = $filtros['hasta'];
        }

        $sql = 'SELECT p.*, CONCAT(c.nombre," ",c.apellido) AS cliente_nombre, c.cedula,
                tp.nombre AS tipo_pago_nombre, CONCAT(u.nombre," ",u.apellido) AS usuario_nombre
                FROM pagos p
                JOIN clientes c ON c.id = p.cliente_id
                JOIN tipos_pago tp ON tp.id = p.tipo_pago_id
                JOIN usuarios u ON u.id = p.usuario_id
                WHERE ' . implode(' AND ', $where) . ' ORDER BY p.fecha_pago DESC LIMIT 200';
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM pagos WHERE id = ?');
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    public function create(array $data): int
    {
        $this->db->beginTransaction();
        try {
            $mensualidadId = $this->crearMensualidad($data);

            $stmt = $this->db->prepare(
                'INSERT INTO pagos (cliente_id, mensualidad_id, tipo_pago_id, monto, fecha_pago, fecha_vencimiento, metodo_pago, estado, referencia, comprobante, observaciones, usuario_id)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
            );
            $stmt->execute([
                $data['cliente_id'], $mensualidadId, $data['tipo_pago_id'], $data['monto'],
                $data['fecha_pago'], $data['fecha_vencimiento'], $data['metodo_pago'],
                $data['estado'] ?? 'pagado', $data['referencia'] ?? null,
                $data['comprobante'] ?? null, $data['observaciones'] ?? null, $data['usuario_id'],
            ]);
            $pagoId = (int)$this->db->lastInsertId();

            $stmt = $this->db->prepare(
                'UPDATE clientes SET fecha_vencimiento = ?, estado = "activo" WHERE id = ?'
            );
            $stmt->execute([$data['fecha_vencimiento'], $data['cliente_id']]);

            $this->db->commit();
            return $pagoId;
        } catch (Throwable $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    private function crearMensualidad(array $data): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO mensualidades (cliente_id, tipo_pago_id, monto, fecha_inicio, fecha_vencimiento, estado)
             VALUES (?, ?, ?, DATE(?), ?, ?)'
        );
        $estado = ($data['estado'] ?? 'pagado') === 'pagado' ? 'pagado' : 'pendiente';
        $stmt->execute([
            $data['cliente_id'], $data['tipo_pago_id'], $data['monto'],
            $data['fecha_pago'], $data['fecha_vencimiento'], $estado,
        ]);
        return (int)$this->db->lastInsertId();
    }

    public function registrarHistorial(int $pagoId, int $usuarioId, string $accion, ?array $anterior, ?array $nuevo): void
    {
        $stmt = $this->db->prepare(
            'INSERT INTO historial_pagos (pago_id, usuario_id, accion, datos_anteriores, datos_nuevos) VALUES (?, ?, ?, ?, ?)'
        );
        $stmt->execute([
            $pagoId, $usuarioId, $accion,
            $anterior ? json_encode($anterior) : null,
            $nuevo ? json_encode($nuevo) : null,
        ]);
    }

    public function recientes(int $limit = 8): array
    {
        $stmt = $this->db->prepare(
            'SELECT p.*, CONCAT(c.nombre," ",c.apellido) AS cliente_nombre
             FROM pagos p JOIN clientes c ON c.id = p.cliente_id
             ORDER BY p.fecha_pago DESC LIMIT ?'
        );
        $stmt->bindValue(1, $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function tiposPago(): array
    {
        return $this->db->query('SELECT * FROM tipos_pago WHERE activo = 1')->fetchAll();
    }

    public function ingresos(string $periodo): float
    {
        $where = match ($periodo) {
            'dia' => 'DATE(fecha_pago) = CURDATE()',
            'semana' => 'YEARWEEK(fecha_pago, 1) = YEARWEEK(CURDATE(), 1)',
            'mes' => 'MONTH(fecha_pago) = MONTH(CURDATE()) AND YEAR(fecha_pago) = YEAR(CURDATE())',
            'anio' => 'YEAR(fecha_pago) = YEAR(CURDATE())',
            default => '1=1',
        };
        return (float)$this->db->query("SELECT COALESCE(SUM(monto),0) FROM pagos WHERE estado='pagado' AND {$where}")->fetchColumn();
    }

    public function ingresosMensuales(int $meses = 6): array
    {
        $stmt = $this->db->prepare(
            "SELECT DATE_FORMAT(fecha_pago, '%Y-%m') AS periodo, SUM(monto) AS total
             FROM pagos WHERE estado='pagado' AND fecha_pago >= DATE_SUB(CURDATE(), INTERVAL ? MONTH)
             GROUP BY periodo ORDER BY periodo"
        );
        $stmt->execute([$meses]);
        return $stmt->fetchAll();
    }

    public function ingresosSemanales(): array
    {
        return $this->db->query(
            "SELECT DAYNAME(fecha_pago) AS dia, DAYOFWEEK(fecha_pago) AS num, SUM(monto) AS total
             FROM pagos WHERE estado='pagado' AND YEARWEEK(fecha_pago,1) = YEARWEEK(CURDATE(),1)
             GROUP BY num, dia ORDER BY num"
        )->fetchAll();
    }

    public function porMetodoPago(): array
    {
        return $this->db->query(
            "SELECT metodo_pago, COUNT(*) AS cantidad, SUM(monto) AS total
             FROM pagos WHERE estado='pagado' AND MONTH(fecha_pago)=MONTH(CURDATE())
             GROUP BY metodo_pago"
        )->fetchAll();
    }
}
