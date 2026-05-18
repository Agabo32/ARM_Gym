<?php
/**
 * Script de instalación - ejecutar una vez después de importar database.sql
 * http://localhost/ARM_Gym/install.php
 */
require_once __DIR__ . '/bootstrap.php';

$password = 'Admin123!';
$hash = password_hash($password, PASSWORD_DEFAULT);

$db = Database::getInstance()->getConnection();
$stmt = $db->prepare("UPDATE usuarios SET password = ? WHERE email IN ('admin@gym.com', 'trabajadora@gym.com')");
$stmt->execute([$hash]);

echo '<!DOCTYPE html><html><head><meta charset="UTF-8"><title>Instalación ARM Gym</title></head><body style="font-family:sans-serif;padding:2rem;background:#0f0f0f;color:#fff;">';
echo '<h1>✓ Instalación completada</h1>';
echo '<p>Contraseñas actualizadas para admin y trabajadora.</p>';
echo '<ul><li><strong>Admin:</strong> admin@gym.com / Admin123!</li>';
echo '<li><strong>Trabajador:</strong> trabajadora@gym.com / Admin123!</li></ul>';
echo '<p><a href="' . APP_URL . '/login" style="color:#00d4aa;">Ir al login</a></p>';
echo '<p style="color:#f66;">Elimina install.php después de usarlo.</p></body></html>';
