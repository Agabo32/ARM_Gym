<?php
declare(strict_types=1);

class PagoController extends Controller
{
    private PagoModel $model;
    private ClienteModel $clientes;

    public function __construct()
    {
        parent::__construct();
        $this->model = new PagoModel();
        $this->clientes = new ClienteModel();
    }

    public function index(): void
    {
        Auth::requireAuth();
        view('pagos.index', [
            'title' => 'Registrar pago',
            'clientes' => $this->clientes->all(),
            'tipos_pago' => $this->model->tiposPago(),
        ]);
    }

    public function store(): void
    {
        Auth::requireAuth();
        if (!$this->validateCsrf()) redirect(app_url('pagos'));

        $tipoId = (int)($_POST['tipo_pago_id'] ?? 0);
        $tipo = null;
        foreach ($this->model->tiposPago() as $t) {
            if ((int)$t['id'] === $tipoId) { $tipo = $t; break; }
        }

        $fechaPago = $_POST['fecha_pago'] ?? date('Y-m-d H:i:s');
        $fechaVenc = $_POST['fecha_vencimiento'] ?? null;
        if (!$fechaVenc && $tipo) {
            $fechaVenc = date('Y-m-d', strtotime($fechaPago . ' + ' . $tipo['dias_vigencia'] . ' days'));
        }

        $data = [
            'cliente_id' => (int)($_POST['cliente_id'] ?? 0),
            'tipo_pago_id' => $tipoId,
            'monto' => (float)($_POST['monto'] ?? 0),
            'fecha_pago' => $fechaPago,
            'fecha_vencimiento' => $fechaVenc,
            'metodo_pago' => $_POST['metodo_pago'] ?? 'efectivo',
            'estado' => 'pagado',
            'referencia' => trim($_POST['referencia'] ?? '') ?: 'REF-' . strtoupper(bin2hex(random_bytes(4))),
            'observaciones' => trim($_POST['observaciones'] ?? ''),
            'usuario_id' => Auth::id(),
        ];

        if ($data['cliente_id'] <= 0 || $data['monto'] <= 0) {
            set_flash('error', 'Datos de pago inválidos.');
            redirect(app_url('pagos'));
        }

        if (!empty($_FILES['comprobante']['name'])) {
            $data['comprobante'] = $this->uploadComprobante();
        }

        $pagoId = $this->model->create($data);
        $this->model->registrarHistorial($pagoId, Auth::id(), 'crear', null, $data);
        $this->bitacora->registrar('crear', 'pagos', "Pago registrado #{$pagoId} - " . format_money($data['monto']), $pagoId, null, $data);
        set_flash('success', 'Pago registrado correctamente.');
        redirect(app_url('mensualidades'));
    }

    public function mensualidades(): void
    {
        Auth::requireAuth();
        view('pagos.mensualidades', [
            'title' => 'Historial de mensualidades',
            'pagos' => $this->model->all([
                'cliente_id' => $_GET['cliente_id'] ?? '',
                'estado' => $_GET['estado'] ?? '',
                'desde' => $_GET['desde'] ?? '',
                'hasta' => $_GET['hasta'] ?? '',
            ]),
            'clientes' => $this->clientes->all(),
            'filtros' => $_GET,
        ]);
    }

    public function renovar(): void
    {
        Auth::requireAuth();
        if (!$this->validateCsrf()) redirect(app_url('mensualidades'));

        $clienteId = (int)($_POST['cliente_id'] ?? 0);
        $cliente = $this->clientes->find($clienteId);
        if (!$cliente) {
            set_flash('error', 'Cliente no encontrado.');
            redirect(app_url('mensualidades'));
        }

        $tipoSlug = $cliente['tipo_plan'];
        $tipos = $this->model->tiposPago();
        $tipo = array_values(array_filter($tipos, fn($t) => $t['slug'] === $tipoSlug))[0] ?? $tipos[0];

        $_POST['cliente_id'] = (string)$clienteId;
        $_POST['tipo_pago_id'] = (string)$tipo['id'];
        $_POST['monto'] = (string)($tipo['monto_sugerido'] ?? 50);
        $_POST['fecha_pago'] = date('Y-m-d H:i:s');
        $_POST['metodo_pago'] = $_POST['metodo_pago'] ?? 'efectivo';
        unset($_POST['fecha_vencimiento']);

        $this->store();
    }

    private function uploadComprobante(): ?string
    {
        if (empty($_FILES['comprobante']['name'])) return null;
        if (!is_dir(UPLOAD_PATH . '/comprobantes')) mkdir(UPLOAD_PATH . '/comprobantes', 0755, true);
        $ext = strtolower(pathinfo($_FILES['comprobante']['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, ['jpg', 'jpeg', 'png', 'pdf'], true)) return null;
        $filename = 'comp_' . time() . '.' . $ext;
        $dest = UPLOAD_PATH . '/comprobantes/' . $filename;
        if (move_uploaded_file($_FILES['comprobante']['tmp_name'], $dest)) {
            return 'comprobantes/' . $filename;
        }
        return null;
    }
}
