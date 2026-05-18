<?php
declare(strict_types=1);

class Database
{
    private static ?Database $instance = null;
    private ?PDO $conn = null;

    private function __construct()
    {
        $this->conn = $this->connect();
    }

    private function connect(): PDO
    {
        $hosts = array_unique([DB_HOST, '127.0.0.1', 'localhost']);
        $port = defined('DB_PORT') ? (int) DB_PORT : 3306;
        $lastError = null;

        foreach ($hosts as $host) {
            try {
                $dsn = sprintf(
                    'mysql:host=%s;port=%d;dbname=%s;charset=%s',
                    $host,
                    $port,
                    DB_NAME,
                    DB_CHARSET
                );

                $pdo = new PDO($dsn, DB_USER, DB_PASS, [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES => false,
                    PDO::MYSQL_ATTR_INIT_COMMAND => 'SET NAMES ' . DB_CHARSET,
                ]);

                return $pdo;
            } catch (PDOException $e) {
                $lastError = $e;
                // Si la BD no existe, intentar solo conectar al servidor
                if ($e->getCode() == 1049 || str_contains($e->getMessage(), 'Unknown database')) {
                    throw new PDOException(
                        "La base de datos '" . DB_NAME . "' no existe o no tiene tablas. Importa database.sql en phpMyAdmin.",
                        (int) $e->getCode(),
                        $e
                    );
                }
            }
        }

        $msg = $lastError ? $lastError->getMessage() : 'No se pudo conectar a MySQL.';
        if (APP_ENV === 'development') {
            die($this->renderError($msg));
        }
        die('Error de conexión a la base de datos.');
    }

    private function renderError(string $message): string
    {
        $hint = '';
        if (str_contains($message, 'could not find driver')) {
            $hint = '<p><strong>Solución:</strong> En XAMPP, abre <code>php.ini</code> y activa las extensiones:<br>
            <code>extension=pdo_mysql</code> y <code>extension=mysqli</code>, luego reinicia Apache.</p>';
        } elseif (str_contains($message, 'Access denied')) {
            $hint = '<p><strong>Solución:</strong> Crea <code>config/database.local.php</code> con tu usuario y contraseña de MySQL.</p>';
        } elseif (str_contains($message, 'Unknown database')) {
            $hint = '<p><strong>Solución:</strong> En phpMyAdmin, selecciona la BD <code>arm_gym</code> e importa el archivo <code>database.sql</code>.</p>';
        }

        return '<!DOCTYPE html><html lang="es"><head><meta charset="UTF-8"><title>Error BD - ARM Gym</title>
        <style>body{font-family:sans-serif;background:#0a0a0b;color:#fff;padding:2rem;max-width:640px;margin:auto}
        code{background:#1a1a1e;padding:2px 6px;border-radius:4px;color:#00d4aa}</style></head><body>
        <h1>Error de conexión MySQL</h1>
        <p style="color:#f87171">' . htmlspecialchars($message) . '</p>
        <p>Config actual: host=<code>' . htmlspecialchars(DB_HOST) . '</code>, 
        puerto=<code>' . (defined('DB_PORT') ? DB_PORT : 3306) . '</code>, 
        base=<code>' . htmlspecialchars(DB_NAME) . '</code>, 
        usuario=<code>' . htmlspecialchars(DB_USER) . '</code></p>'
        . $hint .
        '<p><a href="test-db.php" style="color:#00d4aa">Probar conexión</a></p></body></html>';
    }

    public static function getInstance(): self
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    public function getConnection(): PDO
    {
        return $this->conn;
    }
}
