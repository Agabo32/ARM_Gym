<?php
declare(strict_types=1);

/**
 * Conexión MySQL — XAMPP
 * Si tu MySQL tiene contraseña o otro puerto, edita database.local.php
 */

define('DB_HOST', '127.0.0.1');
define('DB_PORT', 3306);
define('DB_NAME', 'arm_gym');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

// Sobrescribir credenciales sin tocar este archivo (opcional)
$localFile = __DIR__ . '/database.local.php';
if (is_file($localFile)) {
    require $localFile;
}
