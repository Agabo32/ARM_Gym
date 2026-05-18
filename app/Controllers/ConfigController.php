<?php
declare(strict_types=1);

class ConfigController extends Controller
{
    private ConfigModel $model;

    public function __construct()
    {
        parent::__construct();
        $this->model = new ConfigModel();
    }

    public function index(): void
    {
        Auth::requireAdmin();
        view('config.index', [
            'title' => 'Configuración',
            'config' => $this->model->all(),
        ]);
    }

    public function update(): void
    {
        Auth::requireAdmin();
        if (!$this->validateCsrf()) redirect(app_url('configuracion'));

        $anterior = $this->model->all();
        $keys = ['gym_nombre', 'gym_telefono', 'gym_email', 'gym_direccion', 'moneda_simbolo', 'dias_alerta_vencimiento', 'tema'];
        $data = [];
        foreach ($keys as $k) {
            if (isset($_POST[$k])) $data[$k] = trim($_POST[$k]);
        }
        $this->model->updateMany($data);
        $this->bitacora->registrar('actualizar', 'configuracion', 'Configuración del gimnasio actualizada', null, $anterior, $data);
        set_flash('success', 'Configuración guardada.');
        redirect(app_url('configuracion'));
    }
}
