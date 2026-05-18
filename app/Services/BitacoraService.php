<?php
declare(strict_types=1);

class BitacoraService
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    public function registrar(
        string $accion,
        string $modulo,
        string $descripcion,
        ?int $registroId = null,
        ?array $anterior = null,
        ?array $nuevo = null
    ): void {
        $stmt = $this->db->prepare(
            'INSERT INTO bitacora (usuario_id, accion, modulo, descripcion, registro_id, datos_anteriores, datos_nuevos, ip, user_agent)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)'
        );
        $stmt->execute([
            Auth::id(),
            $accion,
            $modulo,
            $descripcion,
            $registroId,
            $anterior ? json_encode($anterior, JSON_UNESCAPED_UNICODE) : null,
            $nuevo ? json_encode($nuevo, JSON_UNESCAPED_UNICODE) : null,
            $_SERVER['REMOTE_ADDR'] ?? null,
            substr($_SERVER['HTTP_USER_AGENT'] ?? '', 0, 255),
        ]);
    }

    public function listar(array $filtros = [], int $limit = 50, int $offset = 0): array
    {
        $where = ['1=1'];
        $params = [];

        if (!empty($filtros['modulo'])) {
            $where[] = 'b.modulo = ?';
            $params[] = $filtros['modulo'];
        }
        if (!empty($filtros['usuario_id'])) {
            $where[] = 'b.usuario_id = ?';
            $params[] = $filtros['usuario_id'];
        }
        if (!empty($filtros['desde'])) {
            $where[] = 'DATE(b.fecha) >= ?';
            $params[] = $filtros['desde'];
        }
        if (!empty($filtros['hasta'])) {
            $where[] = 'DATE(b.fecha) <= ?';
            $params[] = $filtros['hasta'];
        }
        if (!empty($filtros['q'])) {
            $where[] = '(b.descripcion LIKE ? OR b.accion LIKE ?)';
            $params[] = '%' . $filtros['q'] . '%';
            $params[] = '%' . $filtros['q'] . '%';
        }

        $sql = 'SELECT b.*, CONCAT(u.nombre, " ", u.apellido) AS usuario_nombre, u.email AS usuario_email
                FROM bitacora b
                LEFT JOIN usuarios u ON u.id = b.usuario_id
                WHERE ' . implode(' AND ', $where) .
               ' ORDER BY b.fecha DESC LIMIT ' . (int)$limit . ' OFFSET ' . (int)$offset;

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function contar(array $filtros = []): int
    {
        $where = ['1=1'];
        $params = [];
        if (!empty($filtros['modulo'])) { $where[] = 'modulo = ?'; $params[] = $filtros['modulo']; }
        $stmt = $this->db->prepare('SELECT COUNT(*) FROM bitacora WHERE ' . implode(' AND ', $where));
        $stmt->execute($params);
        return (int)$stmt->fetchColumn();
    }
}
