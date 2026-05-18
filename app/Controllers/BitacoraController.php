<?php
declare(strict_types=1);

class BitacoraController extends Controller
{
    public function index(): void
    {
        Auth::requireAdmin();
        $filtros = [
            'q' => $_GET['q'] ?? '',
            'modulo' => $_GET['modulo'] ?? '',
            'desde' => $_GET['desde'] ?? '',
            'hasta' => $_GET['hasta'] ?? '',
        ];
        view('bitacora.index', [
            'title' => 'Bitácora del sistema',
            'registros' => $this->bitacora->listar($filtros, 100),
            'filtros' => $filtros,
        ]);
    }

    public function export(): void
    {
        Auth::requireAdmin();
        $registros = $this->bitacora->listar([], 5000);
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename=bitacora_' . date('Y-m-d') . '.csv');
        $out = fopen('php://output', 'w');
        fprintf($out, chr(0xEF) . chr(0xBB) . chr(0xBF));
        fputcsv($out, ['ID', 'Fecha', 'Usuario', 'Acción', 'Módulo', 'Descripción', 'IP']);
        foreach ($registros as $r) {
            fputcsv($out, [$r['id'], $r['fecha'], $r['usuario_nombre'] ?? 'Sistema', $r['accion'], $r['modulo'], $r['descripcion'], $r['ip']]);
        }
        fclose($out);
        $this->bitacora->registrar('exportar', 'bitacora', 'Exportación CSV de bitácora');
        exit;
    }
}
