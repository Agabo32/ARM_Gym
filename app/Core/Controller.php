<?php
declare(strict_types=1);

abstract class Controller
{
    protected PDO $db;
    protected BitacoraService $bitacora;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
        $this->bitacora = new BitacoraService();
    }

    protected function validateCsrf(): bool
    {
        $token = $_POST['csrf_token'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
        if (!Session::validateCsrf($token)) {
            set_flash('error', 'Token de seguridad inválido. Recarga la página.');
            return false;
        }
        return true;
    }

    protected function json(array $data, int $code = 200): void
    {
        Response::json($data, $code);
    }
}
