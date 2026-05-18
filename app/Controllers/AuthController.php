<?php
declare(strict_types=1);

class AuthController extends Controller
{
    private UsuarioModel $usuarios;

    public function __construct()
    {
        parent::__construct();
        $this->usuarios = new UsuarioModel();
    }

    public function loginForm(): void
    {
        if (Auth::check()) redirect(app_url('dashboard'));
        view('auth.login', ['title' => 'Iniciar sesión']);
    }

    public function login(): void
    {
        if (!$this->validateCsrf()) { redirect(app_url('login')); }

        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        $validator = new Validator();
        if (!$validator->validate(['email' => $email, 'password' => $password], [
            'email' => 'required|email',
            'password' => 'required|min:6',
        ])) {
            set_flash('error', $validator->firstError());
            redirect(app_url('login'));
        }

        $user = $this->usuarios->findByEmail($email);
        if (!$user) {
            set_flash('error', 'Credenciales incorrectas.');
            redirect(app_url('login'));
        }

        if ($user['bloqueado_hasta'] && strtotime($user['bloqueado_hasta']) > time()) {
            set_flash('error', 'Cuenta bloqueada temporalmente. Intenta más tarde.');
            redirect(app_url('login'));
        }

        if (!password_verify($password, $user['password'])) {
            $this->usuarios->incrementLoginAttempts((int)$user['id']);
            $this->bitacora->registrar('login_fallido', 'auth', "Intento fallido: {$email}");
            set_flash('error', 'Credenciales incorrectas.');
            redirect(app_url('login'));
        }

        Auth::login($user);
        $this->bitacora->registrar('login', 'auth', "Inicio de sesión: {$user['email']}", (int)$user['id']);
        redirect(app_url('dashboard'));
    }

    public function logout(): void
    {
        if (Auth::check()) {
            $this->bitacora->registrar('logout', 'auth', 'Cierre de sesión');
        }
        Auth::logout();
        redirect(app_url('login'));
    }

    public function forgotForm(): void
    {
        view('auth.forgot', ['title' => 'Recuperar contraseña']);
    }

    public function forgot(): void
    {
        if (!$this->validateCsrf()) redirect(app_url('forgot-password'));
        $email = trim($_POST['email'] ?? '');
        $user = $this->usuarios->findByEmail($email);
        if ($user) {
            $token = bin2hex(random_bytes(32));
            $expira = date('Y-m-d H:i:s', strtotime('+1 hour'));
            $this->usuarios->setResetToken((int)$user['id'], $token, $expira);
            $link = app_url('reset-password?token=' . $token);
            $this->bitacora->registrar('recuperar_password', 'auth', "Solicitud recuperación: {$email}");
            $_SESSION['reset_link_dev'] = $link;
        }
        set_flash('success', 'Si el correo existe, recibirás instrucciones. Revisa también el enlace de desarrollo mostrado.');
        redirect(app_url('forgot-password'));
    }

    public function resetForm(): void
    {
        $token = $_GET['token'] ?? '';
        $user = $token ? $this->usuarios->findByResetToken($token) : null;
        if (!$user) {
            set_flash('error', 'Enlace inválido o expirado.');
            redirect(app_url('login'));
        }
        view('auth.reset', ['title' => 'Nueva contraseña', 'token' => $token]);
    }

    public function reset(): void
    {
        if (!$this->validateCsrf()) redirect(app_url('login'));
        $token = $_POST['token'] ?? '';
        $password = $_POST['password'] ?? '';
        $confirm = $_POST['password_confirm'] ?? '';

        if (strlen($password) < PASSWORD_MIN_LENGTH || $password !== $confirm) {
            set_flash('error', 'Las contraseñas no coinciden o son muy cortas.');
            redirect(app_url('reset-password?token=' . urlencode($token)));
        }

        $user = $this->usuarios->findByResetToken($token);
        if (!$user) {
            set_flash('error', 'Enlace inválido o expirado.');
            redirect(app_url('login'));
        }

        $this->usuarios->update((int)$user['id'], [
            'nombre' => $user['nombre'], 'apellido' => $user['apellido'],
            'email' => $user['email'], 'rol_id' => $user['rol_id'], 'activo' => 1,
            'password' => $password,
        ]);
        $this->usuarios->clearResetToken((int)$user['id']);
        $this->bitacora->registrar('reset_password', 'auth', 'Contraseña restablecida', (int)$user['id']);
        set_flash('success', 'Contraseña actualizada. Inicia sesión.');
        redirect(app_url('login'));
    }
}
