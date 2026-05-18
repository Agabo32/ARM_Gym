<?php
/**
 * Prueba de conexión — eliminar en producción
 * http://localhost/ARM_Gym/test-db.php
 */
require_once __DIR__ . '/bootstrap.php';

header('Content-Type: text/html; charset=utf-8');
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Test conexión - ARM Gym</title>
    <style>
        body { font-family: sans-serif; background: #0a0a0b; color: #fff; padding: 2rem; max-width: 700px; margin: auto; }
        .ok { color: #00d4aa; } .fail { color: #f87171; }
        code { background: #1a1a1e; padding: 2px 8px; border-radius: 4px; }
        table { width: 100%; border-collapse: collapse; margin-top: 1rem; }
        td, th { border: 1px solid #333; padding: 8px; text-align: left; }
    </style>
</head>
<body>
    <h1>Prueba de conexión MySQL</h1>
    <table>
        <tr><th>Parámetro</th><th>Valor</th></tr>
        <tr><td>Host</td><td><code><?= htmlspecialchars(DB_HOST) ?></code></td></tr>
        <tr><td>Puerto</td><td><code><?= defined('DB_PORT') ? DB_PORT : 3306 ?></code></td></tr>
        <tr><td>Base de datos</td><td><code><?= htmlspecialchars(DB_NAME) ?></code></td></tr>
        <tr><td>Usuario</td><td><code><?= htmlspecialchars(DB_USER) ?></code></td></tr>
        <tr><td>PDO MySQL</td><td><?= extension_loaded('pdo_mysql') ? '<span class="ok">✓ Activado</span>' : '<span class="fail">✗ Desactivado en php.ini</span>' ?></td></tr>
    </table>

<?php
try {
    $db = Database::getInstance()->getConnection();
    echo '<p class="ok"><strong>✓ Conexión exitosa a arm_gym</strong></p>';

    $tables = $db->query('SHOW TABLES')->fetchAll(PDO::FETCH_COLUMN);
    if (empty($tables)) {
        echo '<p class="fail">La base existe pero no tiene tablas. Importa <code>database.sql</code> en phpMyAdmin.</p>';
    } else {
        echo '<p>Tablas encontradas (' . count($tables) . '): <code>' . implode('</code>, <code>', $tables) . '</code></p>';
        if (!in_array('usuarios', $tables, true)) {
            echo '<p class="fail">Falta la tabla usuarios. Importa database.sql completo.</p>';
        } else {
            $count = (int) $db->query('SELECT COUNT(*) FROM usuarios')->fetchColumn();
            echo '<p>Usuarios en sistema: <strong>' . $count . '</strong>';
            if ($count === 0) {
                echo ' — Ejecuta <a href="install.php" style="color:#00d4aa">install.php</a>';
            }
            echo '</p>';
        }
    }
} catch (Throwable $e) {
    echo '<p class="fail"><strong>✗ Error:</strong> ' . htmlspecialchars($e->getMessage()) . '</p>';
}
?>
    <p style="margin-top:2rem"><a href="login" style="color:#00d4aa">Ir al login</a></p>
</body>
</html>
