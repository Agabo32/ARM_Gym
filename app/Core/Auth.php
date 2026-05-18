<?php
declare(strict_types=1);

class Auth
{
    public static function user(): ?array
    {
        return $_SESSION['user'] ?? null;
    }

    public static function id(): ?int
    {
        return $_SESSION['user']['id'] ?? null;
    }

    public static function check(): bool
    {
        return isset($_SESSION['user']['id']);
    }

    public static function login(array $user): void
    {
        session_regenerate_id(true);
        $_SESSION['user'] = [
            'id' => (int)$user['id'],
            'nombre' => $user['nombre'],
            'apellido' => $user['apellido'] ?? '',
            'email' => $user['email'],
            'rol_id' => (int)$user['rol_id'],
            'rol_slug' => $user['rol_slug'] ?? $user['slug'] ?? '',
            'rol_nombre' => $user['rol_nombre'] ?? '',
        ];
        $_SESSION['last_activity'] = time();

        $db = Database::getInstance()->getConnection();
        $stmt = $db->prepare('UPDATE usuarios SET ultimo_acceso = NOW(), intentos_login = 0, bloqueado_hasta = NULL WHERE id = ?');
        $stmt->execute([$user['id']]);
    }

    public static function logout(): void
    {
        Session::destroy();
    }

    public static function hasRole(string $slug): bool
    {
        return self::check() && ($_SESSION['user']['rol_slug'] ?? '') === $slug;
    }

    public static function requireAuth(): void
    {
        if (!self::check()) {
            redirect(app_url('login'));
        }
    }

    public static function requireAdmin(): void
    {
        self::requireAuth();
        if (!self::hasRole('administrador')) {
            set_flash('error', 'No tienes permisos para acceder a esta sección.');
            redirect(app_url('dashboard'));
        }
    }
}
