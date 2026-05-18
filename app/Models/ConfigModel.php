<?php
declare(strict_types=1);

class ConfigModel
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    public function all(): array
    {
        $rows = $this->db->query('SELECT * FROM configuraciones ORDER BY clave')->fetchAll();
        $config = [];
        foreach ($rows as $row) {
            $config[$row['clave']] = $row['valor'];
        }
        return $config;
    }

    public function get(string $clave, string $default = ''): string
    {
        $stmt = $this->db->prepare('SELECT valor FROM configuraciones WHERE clave = ?');
        $stmt->execute([$clave]);
        $row = $stmt->fetch();
        return $row ? (string)$row['valor'] : $default;
    }

    public function set(string $clave, string $valor): void
    {
        $stmt = $this->db->prepare('UPDATE configuraciones SET valor = ? WHERE clave = ?');
        $stmt->execute([$valor, $clave]);
    }

    public function updateMany(array $data): void
    {
        $stmt = $this->db->prepare('UPDATE configuraciones SET valor = ? WHERE clave = ?');
        foreach ($data as $clave => $valor) {
            $stmt->execute([$valor, $clave]);
        }
    }
}
