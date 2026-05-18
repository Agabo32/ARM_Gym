<?php
declare(strict_types=1);

class ApiController extends Controller
{
    public function __construct()
    {
        parent::__construct();
        header('Access-Control-Allow-Origin: *');
        header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
        header('Access-Control-Allow-Headers: Content-Type, X-CSRF-Token');
        if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
            http_response_code(204);
            exit;
        }
    }

    private function requireApiAuth(): void
    {
        if (!Auth::check()) {
            $this->json(['success' => false, 'message' => 'No autenticado'], 401);
        }
    }

    public function clientes(): void
    {
        $this->requireApiAuth();
        $model = new ClienteModel();
        $model->actualizarEstadosMorosos();
        $this->json(['success' => true, 'data' => $model->all(['q' => $_GET['q'] ?? ''])]);
    }

    public function cliente(int $id): void
    {
        $this->requireApiAuth();
        $model = new ClienteModel();
        $cliente = $model->find($id);
        if (!$cliente) $this->json(['success' => false, 'message' => 'No encontrado'], 404);
        $pagoModel = new PagoModel();
        $this->json([
            'success' => true,
            'data' => [
                'cliente' => $cliente,
                'pagos' => $pagoModel->all(['cliente_id' => $id]),
            ],
        ]);
    }

    public function dashboardStats(): void
    {
        $this->requireApiAuth();
        if (!is_admin()) {
            $this->json(['success' => false, 'message' => 'Sin permisos'], 403);
        }
        $pagoModel = new PagoModel();
        $clienteModel = new ClienteModel();
        $this->json([
            'success' => true,
            'data' => [
                'ingresos' => [
                    'dia' => $pagoModel->ingresos('dia'),
                    'semana' => $pagoModel->ingresos('semana'),
                    'mes' => $pagoModel->ingresos('mes'),
                    'anio' => $pagoModel->ingresos('anio'),
                ],
                'clientes' => $clienteModel->estadisticas(),
                'chart_mensual' => $pagoModel->ingresosMensuales(6),
                'chart_semanal' => $pagoModel->ingresosSemanales(),
                'chart_metodos' => $pagoModel->porMetodoPago(),
            ],
        ]);
    }

    public function bitacora(): void
    {
        $this->requireApiAuth();
        if (!is_admin()) $this->json(['success' => false, 'message' => 'Sin permisos'], 403);
        $this->json(['success' => true, 'data' => $this->bitacora->listar($_GET, 50)]);
    }

    public function buscarClientes(): void
    {
        $this->requireApiAuth();
        $q = $_GET['q'] ?? '';
        $model = new ClienteModel();
        $this->json(['success' => true, 'data' => $model->all(['q' => $q])]);
    }

    public function buscarPorCedula(): void
    {
        $this->requireApiAuth();
        $cedula = trim($_GET['cedula'] ?? $_GET['q'] ?? '');
        if (strlen($cedula) < 2) {
            $this->json(['success' => true, 'data' => []]);
            return;
        }
        $model = new ClienteModel();
        $exacto = $model->findByCedulaExacta($cedula);
        $data = $exacto ? [$exacto] : $model->buscarPorCedula($cedula);
        $this->json(['success' => true, 'data' => $data, 'exacto' => (bool)$exacto]);
    }
}
