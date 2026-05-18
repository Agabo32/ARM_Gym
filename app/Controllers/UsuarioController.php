<?php
declare(strict_types=1);

class UsuarioController extends Controller
{
    private UsuarioModel $model;

    public function __construct()
    {
        parent::__construct();
        $this->model = new UsuarioModel();
    }

    public function index(): void
    {
        Auth::requireAdmin();
        view('usuarios.index', [
            'title' => 'Gestión de usuarios',
            'usuarios' => $this->model->all(),
            'roles' => $this->model->roles(),
        ]);
    }

    public function store(): void
    {
        Auth::requireAdmin();
        if (!$this->validateCsrf()) redirect(app_url('usuarios'));

        $data = [
            'nombre' => trim($_POST['nombre'] ?? ''),
            'apellido' => trim($_POST['apellido'] ?? ''),
            'email' => trim($_POST['email'] ?? ''),
            'password' => $_POST['password'] ?? '',
            'rol_id' => (int)($_POST['rol_id'] ?? 2),
        ];

        if (strlen($data['password']) < PASSWORD_MIN_LENGTH) {
            set_flash('error', 'La contraseña debe tener al menos 6 caracteres.');
            redirect(app_url('usuarios'));
        }

        $id = $this->model->create($data);
        $this->bitacora->registrar('crear', 'usuarios', "Usuario creado: {$data['email']}", $id, null, ['email' => $data['email'], 'rol_id' => $data['rol_id']]);
        set_flash('success', 'Usuario creado correctamente.');
        redirect(app_url('usuarios'));
    }

    public function update(): void
    {
        Auth::requireAdmin();
        if (!$this->validateCsrf()) redirect(app_url('usuarios'));

        $id = (int)($_POST['id'] ?? 0);
        $anterior = $this->model->findById($id);
        $data = [
            'nombre' => trim($_POST['nombre'] ?? ''),
            'apellido' => trim($_POST['apellido'] ?? ''),
            'email' => trim($_POST['email'] ?? ''),
            'rol_id' => (int)($_POST['rol_id'] ?? 2),
            'activo' => isset($_POST['activo']) ? 1 : 0,
            'password' => $_POST['password'] ?? '',
        ];

        $this->model->update($id, $data);
        $this->bitacora->registrar('editar', 'usuarios', "Usuario actualizado ID {$id}", $id, $anterior, $data);
        set_flash('success', 'Usuario actualizado.');
        redirect(app_url('usuarios'));
    }
}
