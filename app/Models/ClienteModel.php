<?php
declare(strict_types=1);

class ClienteModel
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    public function all(array $filtros = []): array
    {
        $where = ['c.activo = 1'];
        $params = [];

        if (!empty($filtros['estado'])) {
            $where[] = 'c.estado = ?';
            $params[] = $filtros['estado'];
        }
        if (!empty($filtros['tipo_plan'])) {
            $where[] = 'c.tipo_plan = ?';
            $params[] = $filtros['tipo_plan'];
        }
        if (!empty($filtros['q'])) {
            $where[] = '(c.nombre LIKE ? OR c.apellido LIKE ? OR c.cedula LIKE ? OR c.telefono LIKE ? OR c.email LIKE ?)';
            $q = '%' . $filtros['q'] . '%';
            array_push($params, $q, $q, $q, $q, $q);
        }

        $sql = 'SELECT c.*, 
                (SELECT COUNT(*) FROM pagos p WHERE p.cliente_id = c.id AND p.estado = "pagado") AS total_pagos
                FROM clientes c WHERE ' . implode(' AND ', $where) . ' ORDER BY c.nombre, c.apellido';
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM clientes WHERE id = ?');
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    public function buscarPorCedula(string $cedula, int $limit = 15): array
    {
        $term = '%' . trim($cedula) . '%';
        $stmt = $this->db->prepare(
            'SELECT c.*,
                (SELECT COUNT(*) FROM pagos p WHERE p.cliente_id = c.id AND p.estado = "pagado") AS total_pagos
             FROM clientes c
             WHERE c.activo = 1 AND c.cedula LIKE ?
             ORDER BY c.cedula
             LIMIT ' . (int)$limit
        );
        $stmt->execute([$term]);
        return $stmt->fetchAll();
    }

    public function findByCedulaExacta(string $cedula): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT c.*,
                (SELECT COUNT(*) FROM pagos p WHERE p.cliente_id = c.id AND p.estado = "pagado") AS total_pagos
             FROM clientes c WHERE c.activo = 1 AND c.cedula = ? LIMIT 1'
        );
        $stmt->execute([trim($cedula)]);
        return $stmt->fetch() ?: null;
    }

    public function create(array $data): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO clientes (foto, nombre, apellido, cedula, telefono, email, direccion, fecha_inscripcion, tipo_plan, observaciones, estado, fecha_vencimiento)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
        );
        $stmt->execute([
            $data['foto'] ?? null, $data['nombre'], $data['apellido'], $data['cedula'],
            $data['telefono'] ?? null, $data['email'] ?? null, $data['direccion'] ?? null,
            $data['fecha_inscripcion'], $data['tipo_plan'], $data['observaciones'] ?? null,
            $data['estado'] ?? 'activo', $data['fecha_vencimiento'] ?? null,
        ]);
        return (int)$this->db->lastInsertId();
    }

    public function update(int $id, array $data): bool
    {
        $stmt = $this->db->prepare(
            'UPDATE clientes SET foto=?, nombre=?, apellido=?, cedula=?, telefono=?, email=?, direccion=?,
             fecha_inscripcion=?, tipo_plan=?, observaciones=?, estado=?, fecha_vencimiento=? WHERE id=?'
        );
        return $stmt->execute([
            $data['foto'] ?? null, $data['nombre'], $data['apellido'], $data['cedula'],
            $data['telefono'] ?? null, $data['email'] ?? null, $data['direccion'] ?? null,
            $data['fecha_inscripcion'], $data['tipo_plan'], $data['observaciones'] ?? null,
            $data['estado'], $data['fecha_vencimiento'] ?? null, $id,
        ]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('UPDATE clientes SET activo = 0, estado = "retirado" WHERE id = ?');
        return $stmt->execute([$id]);
    }

    public function actualizarEstadosMorosos(): int
    {
        $stmt = $this->db->prepare(
            'UPDATE clientes SET estado = "moroso" WHERE activo = 1 AND fecha_vencimiento < CURDATE() AND estado IN ("activo", "moroso")'
        );
        $stmt->execute();
        return $stmt->rowCount();
    }

    public function proximosAVencer(int $dias = 3): array
    {
        $stmt = $this->db->prepare(
            'SELECT * FROM clientes WHERE activo = 1 AND estado IN ("activo","moroso")
             AND fecha_vencimiento BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL ? DAY)
             ORDER BY fecha_vencimiento ASC LIMIT 10'
        );
        $stmt->execute([$dias]);
        return $stmt->fetchAll();
    }

    public function estadisticas(): array
    {
        return [
            'activos' => (int)$this->db->query("SELECT COUNT(*) FROM clientes WHERE activo=1 AND estado='activo'")->fetchColumn(),
            'morosos' => (int)$this->db->query("SELECT COUNT(*) FROM clientes WHERE activo=1 AND estado='moroso'")->fetchColumn(),
            'suspendidos' => (int)$this->db->query("SELECT COUNT(*) FROM clientes WHERE activo=1 AND estado='suspendido'")->fetchColumn(),
            'nuevos_mes' => (int)$this->db->query('SELECT COUNT(*) FROM clientes WHERE activo=1 AND MONTH(fecha_inscripcion)=MONTH(CURDATE()) AND YEAR(fecha_inscripcion)=YEAR(CURDATE())')->fetchColumn(),
            'total' => (int)$this->db->query('SELECT COUNT(*) FROM clientes WHERE activo=1')->fetchColumn(),
        ];
    }

    public function cedulaExiste(string $cedula, ?int $excludeId = null): bool
    {
        $sql = 'SELECT COUNT(*) FROM clientes WHERE cedula = ? AND activo = 1';
        $params = [$cedula];
        if ($excludeId) { $sql .= ' AND id != ?'; $params[] = $excludeId; }
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return (int)$stmt->fetchColumn() > 0;
    }
}
