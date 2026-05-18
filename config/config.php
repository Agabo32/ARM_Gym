<?php
declare(strict_types=1);

define('APP_NAME', 'ARM Gym');
define('APP_VERSION', '2.0.0');
define('APP_URL', 'http://localhost/ARM_Gym');
define('APP_ENV', 'development');

require_once __DIR__ . '/database.php';

define('SESSION_TIMEOUT', 3600);
define('PASSWORD_MIN_LENGTH', 6);
define('MAX_LOGIN_ATTEMPTS', 5);
define('LOGIN_LOCKOUT_TIME', 900);
define('RECORDS_PER_PAGE', 15);
define('UPLOAD_PATH', ROOT_PATH . '/uploads');
define('UPLOAD_URL', APP_URL . '/uploads');
define('UPLOAD_MAX_SIZE', 5242880);
define('ALLOWED_IMAGE_EXT', ['jpg', 'jpeg', 'png', 'webp']);

date_default_timezone_set('America/Mexico_City');

if (APP_ENV === 'development') {
    error_reporting(E_ALL);
    ini_set('display_errors', '1');
} else {
    error_reporting(0);
    ini_set('display_errors', '0');
}

function app_url(string $path = ''): string
{
    return rtrim(APP_URL, '/') . '/' . ltrim($path, '/');
}

function asset_url(string $path): string
{
    return app_url('assets/' . ltrim($path, '/'));
}

function format_money(float $amount): string
{
  $symbol = '$';
    try {
        $db = Database::getInstance()->getConnection();
        $row = $db->query("SELECT valor FROM configuraciones WHERE clave = 'moneda_simbolo'")->fetch();
        if ($row) $symbol = $row['valor'];
    } catch (Throwable) {}
    return $symbol . number_format($amount, 2);
}

function format_date(?string $date, string $format = 'd/m/Y'): string
{
    if (!$date) return '-';
    return date($format, strtotime($date));
}

function csrf_token(): string
{
    return Session::csrfToken();
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . htmlspecialchars(csrf_token()) . '">';
}

function e(?string $value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function old(string $key, string $default = ''): string
{
    return e($_SESSION['old_input'][$key] ?? $default);
}

function flash_messages(): array
{
    $messages = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);
    return $messages;
}

function set_flash(string $type, string $message): void
{
    $_SESSION['flash'][] = ['type' => $type, 'message' => $message];
}

function redirect(string $url): void
{
    header('Location: ' . $url);
    exit;
}

function is_admin(): bool
{
    return Auth::hasRole('administrador');
}

function is_trabajador(): bool
{
    return Auth::hasRole('trabajador');
}

function view(string $name, array $data = [], ?string $layout = null): void
{
    extract($data);
    $viewFile = ROOT_PATH . '/views/' . str_replace('.', '/', $name) . '.php';
    if (!file_exists($viewFile)) {
        http_response_code(500);
        echo "Vista no encontrada: {$name}";
        return;
    }
    if ($layout === null) {
        $layout = str_starts_with($name, 'auth.') ? null : 'layouts.app';
    }
    if ($layout) {
        ob_start();
        require $viewFile;
        $content = ob_get_clean();
        require ROOT_PATH . '/views/' . str_replace('.', '/', $layout) . '.php';
    } else {
        require $viewFile;
    }
}

function partial(string $name, array $data = []): void
{
    extract($data);
    require ROOT_PATH . '/views/partials/' . $name . '.php';
}
