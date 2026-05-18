<?php
declare(strict_types=1);

class ReporteController extends Controller
{
    public function exportPagos(): void
    {
        Auth::requireAdmin();
        $model = new PagoModel();
        $pagos = $model->all($_GET);
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename=pagos_' . date('Y-m-d') . '.csv');
        $out = fopen('php://output', 'w');
        fprintf($out, chr(0xEF) . chr(0xBB) . chr(0xBF));
        fputcsv($out, ['ID', 'Cliente', 'Monto', 'Fecha', 'Vencimiento', 'Método', 'Estado', 'Referencia']);
        foreach ($pagos as $p) {
            fputcsv($out, [$p['id'], $p['cliente_nombre'], $p['monto'], $p['fecha_pago'], $p['fecha_vencimiento'], $p['metodo_pago'], $p['estado'], $p['referencia']]);
        }
        fclose($out);
        $this->bitacora->registrar('exportar', 'reportes', 'Exportación CSV de pagos');
        exit;
    }
}
