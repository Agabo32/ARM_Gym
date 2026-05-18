<?php
declare(strict_types=1);

class ClienteController extends Controller
{
    private ClienteModel $model;

    public function __construct()
    {
        parent::__construct();
        $this->model = new ClienteModel();
    }

    public function index(): void
    {
        Auth::requireAuth();
        $this->model->actualizarEstadosMorosos();
        view('clientes.index', [
            'title' => 'Clientes',
            'clientes' => $this->model->all([
                'q' => $_GET['q'] ?? '',
                'estado' => $_GET['estado'] ?? '',
                'tipo_plan' => $_GET['tipo_plan'] ?? '',
            ]),
            'filtros' => $_GET,
        ]);
    }

    public function store(): void
    {
        Auth::requireAuth();
        if (!$this->validateCsrf()) redirect(app_url('clientes'));

        $data = $this->sanitizeInput();
        if ($this->model->cedulaExiste($data['cedula'])) {
            set_flash('error', 'La cédula ya está registrada.');
            redirect(app_url('clientes'));
        }

        $data['foto'] = $this->uploadFoto();
        $id = $this->model->create($data);
        $this->bitacora->registrar('crear', 'clientes', "Cliente creado: {$data['nombre']} {$data['apellido']}", $id, null, $data);
        set_flash('success', 'Cliente registrado correctamente.');
        redirect(app_url('clientes'));
    }

    public function update(): void
    {
        Auth::requireAuth();
        if (!$this->validateCsrf()) redirect(app_url('clientes'));

        $id = (int)($_POST['id'] ?? 0);
        $anterior = $this->model->find($id);
        if (!$anterior) {
            set_flash('error', 'Cliente no encontrado.');
            redirect(app_url('clientes'));
        }

        $data = $this->sanitizeInput();
        if ($this->model->cedulaExiste($data['cedula'], $id)) {
            set_flash('error', 'La cédula ya está registrada.');
            redirect(app_url('clientes'));
        }

        if (!empty($_FILES['foto']['name'])) {
            $data['foto'] = $this->uploadFoto();
        } else {
            $data['foto'] = $anterior['foto'];
        }

        $this->model->update($id, $data);
        $this->bitacora->registrar('editar', 'clientes', "Cliente actualizado ID {$id}", $id, $anterior, $data);
        set_flash('success', 'Cliente actualizado.');
        redirect(app_url('clientes'));
    }

    public function delete(): void
    {
        Auth::requireAuth();
        if (!$this->validateCsrf()) redirect(app_url('clientes'));

        $id = (int)($_POST['id'] ?? 0);
        $anterior = $this->model->find($id);
        if ($anterior) {
            $this->model->delete($id);
            $this->bitacora->registrar('eliminar', 'clientes', "Cliente eliminado ID {$id}", $id, $anterior);
            set_flash('success', 'Cliente eliminado.');
        }
        redirect(app_url('clientes'));
    }

    private function sanitizeInput(): array
    {
        return [
            'nombre' => trim($_POST['nombre'] ?? ''),
            'apellido' => trim($_POST['apellido'] ?? ''),
            'cedula' => trim($_POST['cedula'] ?? ''),
            'telefono' => trim($_POST['telefono'] ?? ''),
            'email' => trim($_POST['email'] ?? ''),
            'direccion' => trim($_POST['direccion'] ?? ''),
            'fecha_inscripcion' => $_POST['fecha_inscripcion'] ?? date('Y-m-d'),
            'tipo_plan' => $_POST['tipo_plan'] ?? 'mensual',
            'observaciones' => trim($_POST['observaciones'] ?? ''),
            'estado' => $_POST['estado'] ?? 'activo',
            'fecha_vencimiento' => $_POST['fecha_vencimiento'] ?: null,
        ];
    }

    private function uploadFoto(): ?string
    {
        if (empty($_FILES['foto']['name'])) return null;
        if (!is_dir(UPLOAD_PATH)) mkdir(UPLOAD_PATH, 0755, true);
        if (!is_dir(UPLOAD_PATH . '/clientes')) mkdir(UPLOAD_PATH . '/clientes', 0755, true);

        $ext = strtolower(pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, ALLOWED_IMAGE_EXT, true)) return null;
        if ($_FILES['foto']['size'] > UPLOAD_MAX_SIZE) return null;

        $filename = 'cliente_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
        $dest = UPLOAD_PATH . '/clientes/' . $filename;
        if (move_uploaded_file($_FILES['foto']['tmp_name'], $dest)) {
            return 'clientes/' . $filename;
        }
        return null;
    }
}
