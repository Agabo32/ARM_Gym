<?php
declare(strict_types=1);

class DashboardController extends Controller
{
  public function index(): void
    {
        Auth::requireAuth();
        $clienteModel = new ClienteModel();
        $pagoModel = new PagoModel();
        $clienteModel->actualizarEstadosMorosos();

        $statsClientes = $clienteModel->estadisticas();
        $data = [
            'title' => 'Dashboard',
            'ingresos_dia' => $pagoModel->ingresos('dia'),
            'ingresos_semana' => $pagoModel->ingresos('semana'),
            'ingresos_mes' => $pagoModel->ingresos('mes'),
            'ingresos_anio' => $pagoModel->ingresos('anio'),
            'stats_clientes' => $statsClientes,
            'pagos_recientes' => $pagoModel->recientes(8),
            'proximos_vencer' => $clienteModel->proximosAVencer(3),
            'actividad' => $this->bitacora->listar([], 10),
            'es_admin' => is_admin(),
        ];

        if (is_admin()) {
            $data['chart_mensual'] = $pagoModel->ingresosMensuales(6);
            $data['chart_semanal'] = $pagoModel->ingresosSemanales();
            $data['chart_metodos'] = $pagoModel->porMetodoPago();
        }

        view('dashboard.index', $data);
    }
}
