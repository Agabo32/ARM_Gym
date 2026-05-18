<?php
declare(strict_types=1);

class UsuarioModel
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    public function findByEmail(string $email): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT u.*, r.slug AS rol_slug, r.nombre AS rol_nombre
             FROM usuarios u JOIN roles r ON r.id = u.rol_id
             WHERE u.email = ? AND u.activo = 1'
        );
        $stmt->execute([$email]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT u.*, r.slug AS rol_slug, r.nombre AS rol_nombre FROM usuarios u JOIN roles r ON r.id = u.rol_id WHERE u.id = ?'
        );
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    public function findByResetToken(string $token): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM usuarios WHERE token_reset = ? AND token_expira > NOW() AND activo = 1');
        $stmt->execute([$token]);
        return $stmt->fetch() ?: null;
    }

    public function all(): array
    {
        return $this->db->query(
            'SELECT u.id, u.nombre, u.apellido, u.email, u.activo, u.ultimo_acceso, u.fecha_registro, r.nombre AS rol_nombre, r.slug AS rol_slug
             FROM usuarios u JOIN roles r ON r.id = u.rol_id ORDER BY u.nombre'
        )->fetchAll();
    }

    public function create(array $data): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO usuarios (nombre, apellido, email, password, rol_id) VALUES (?, ?, ?, ?, ?)'
        );
        $stmt->execute([
            $data['nombre'], $data['apellido'], $data['email'],
            password_hash($data['password'], PASSWORD_DEFAULT),
            $data['rol_id'],
        ]);
        return (int)$this->db->lastInsertId();
    }

    public function update(int $id, array $data): bool
    {
        $fields = ['nombre = ?', 'apellido = ?', 'email = ?', 'rol_id = ?', 'activo = ?'];
        $params = [$data['nombre'], $data['apellido'], $data['email'], $data['rol_id'], $data['activo'] ?? 1];
        if (!empty($data['password'])) {
            $fields[] = 'password = ?';
            $params[] = password_hash($data['password'], PASSWORD_DEFAULT);
        }
        $params[] = $id;
        $stmt = $this->db->prepare('UPDATE usuarios SET ' . implode(', ', $fields) . ' WHERE id = ?');
        return $stmt->execute($params);
    }

    public function setResetToken(int $id, string $token, string $expira): void
    {
        $stmt = $this->db->prepare('UPDATE usuarios SET token_reset = ?, token_expira = ? WHERE id = ?');
        $stmt->execute([$token, $expira, $id]);
    }

    public function clearResetToken(int $id): void
    {
        $stmt = $this->db->prepare('UPDATE usuarios SET token_reset = NULL, token_expira = NULL WHERE id = ?');
        $stmt->execute([$id]);
    }

    public function incrementLoginAttempts(int $id): void
    {
        $stmt = $this->db->prepare(
            'UPDATE usuarios SET intentos_login = intentos_login + 1,
             bloqueado_hasta = IF(intentos_login + 1 >= ?, DATE_ADD(NOW(), INTERVAL ? SECOND), bloqueado_hasta)
             WHERE id = ?'
        );
        $stmt->execute([MAX_LOGIN_ATTEMPTS, LOGIN_LOCKOUT_TIME, $id]);
    }

    public function roles(): array
    {
        return $this->db->query('SELECT * FROM roles ORDER BY id')->fetchAll();
    }
}
