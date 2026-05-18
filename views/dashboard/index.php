<?php
$badge = fn($s) => match($s) {
    'activo','pagado' => 'badge-activo',
    'moroso','vencido' => 'badge-moroso',
    'pendiente','suspendido' => 'badge-pendiente',
    default => 'badge-retirado',
};
?>
<section class="space-y-6">
    <?php if ($es_admin): ?>
    <section class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
        <article class="stat-card"><p class="text-gray-500 text-sm">Ingresos hoy</p><p class="text-2xl font-bold text-white mt-1"><?= format_money($ingresos_dia) ?></p></article>
        <article class="stat-card"><p class="text-gray-500 text-sm">Ingresos semana</p><p class="text-2xl font-bold text-accent mt-1"><?= format_money($ingresos_semana) ?></p></article>
        <article class="stat-card"><p class="text-gray-500 text-sm">Ingresos mes</p><p class="text-2xl font-bold text-white mt-1"><?= format_money($ingresos_mes) ?></p></article>
        <article class="stat-card"><p class="text-gray-500 text-sm">Total año</p><p class="text-2xl font-bold text-white mt-1"><?= format_money($ingresos_anio) ?></p></article>
    </section>
    <?php else: ?>
    <article class="card border-accent/20"><p class="text-gray-400">Bienvenido, <strong class="text-white"><?= e(Auth::user()['nombre']) ?></strong>. Usa el menú para registrar clientes y pagos.</p></article>
    <?php endif; ?>

    <section class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <article class="stat-card"><p class="text-gray-500 text-sm">Clientes activos</p><p class="text-3xl font-bold text-accent"><?= $stats_clientes['activos'] ?></p></article>
        <article class="stat-card"><p class="text-gray-500 text-sm">Morosos</p><p class="text-3xl font-bold text-red-400"><?= $stats_clientes['morosos'] ?></p></article>
        <article class="stat-card"><p class="text-gray-500 text-sm">Nuevos este mes</p><p class="text-3xl font-bold text-white"><?= $stats_clientes['nuevos_mes'] ?></p></article>
    </section>

    <?php if ($es_admin && !empty($chart_mensual)): ?>
    <section class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <article class="card">
            <h3 class="font-semibold mb-4">Ingresos mensuales</h3>
            <div class="chart-wrap"><canvas id="chartMensual"></canvas></div>
        </article>
        <article class="card">
            <h3 class="font-semibold mb-4">Ingresos semanales</h3>
            <div class="chart-wrap"><canvas id="chartSemanal"></canvas></div>
        </article>
        <article class="card">
            <h3 class="font-semibold mb-4">Activos vs morosos</h3>
            <div class="chart-wrap"><canvas id="chartClientes"></canvas></div>
        </article>
        <article class="card">
            <h3 class="font-semibold mb-4">Métodos de pago</h3>
            <div class="chart-wrap"><canvas id="chartMetodos"></canvas></div>
        </article>
    </section>
    <?php endif; ?>

    <section class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <article class="card">
            <h3 class="font-semibold mb-4">Pagos recientes</h3>
            <table class="table-modern">
                <thead><tr><th>Cliente</th><th>Monto</th><th>Fecha</th></tr></thead>
                <tbody>
                <?php foreach ($pagos_recientes as $p): ?>
                <tr>
                    <td><?= e($p['cliente_nombre']) ?></td>
                    <td class="text-accent"><?= format_money((float)$p['monto']) ?></td>
                    <td class="text-gray-500"><?= format_date($p['fecha_pago'], 'd/m H:i') ?></td>
                </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </article>
        <article class="card">
            <h3 class="font-semibold mb-4">Próximos a vencer</h3>
            <?php if (empty($proximos_vencer)): ?>
            <p class="text-gray-500 text-sm">No hay vencimientos próximos.</p>
            <?php else: foreach ($proximos_vencer as $c): ?>
            <p class="flex justify-between py-2 border-b border-dark-700">
                <span><?= e($c['nombre'].' '.$c['apellido']) ?></span>
                <span class="text-amber-400 text-sm"><?= format_date($c['fecha_vencimiento']) ?></span>
            </p>
            <?php endforeach; endif; ?>
        </article>
    </section>

    <?php if ($es_admin && !empty($actividad)): ?>
    <article class="card">
        <header class="flex justify-between mb-4">
            <h3 class="font-semibold">Actividad reciente (Bitácora)</h3>
            <a href="<?= app_url('bitacora') ?>" class="text-accent text-sm hover:underline">Ver todo</a>
        </header>
        <ul class="space-y-2 text-sm">
            <?php foreach ($actividad as $a): ?>
            <li class="py-2 border-b border-dark-700/50">
                <span class="text-gray-500"><?= format_date($a['fecha'], 'd/m H:i') ?></span>
                — <strong class="text-accent"><?= e($a['modulo']) ?></strong>: <?= e($a['descripcion']) ?>
            </li>
            <?php endforeach; ?>
        </ul>
    </article>
    <?php endif; ?>
</section>

<?php if ($es_admin && !empty($chart_mensual)):
$labelsMensual = json_encode(array_column($chart_mensual, 'periodo'));
$dataMensual = json_encode(array_map('floatval', array_column($chart_mensual, 'total')));
$labelsSemanal = json_encode(array_column($chart_semanal ?? [], 'dia'));
$dataSemanal = json_encode(array_map('floatval', array_column($chart_semanal ?? [], 'total')));
$metodos = json_encode($chart_metodos ?? []);
$activos = (int)$stats_clientes['activos'];
$morosos = (int)$stats_clientes['morosos'];

$scripts = <<<JS
<script>
document.addEventListener('DOMContentLoaded', function () {
    var accent = '#00d4aa';
    ARM.createChart('chartMensual', {
        type: 'line',
        data: {
            labels: {$labelsMensual},
            datasets: [{ label: 'Ingresos', data: {$dataMensual}, borderColor: accent, backgroundColor: accent + '33', fill: true, tension: 0.4 }]
        }
    });
    ARM.createChart('chartSemanal', {
        type: 'bar',
        data: {
            labels: {$labelsSemanal},
            datasets: [{ label: 'Ingresos', data: {$dataSemanal}, backgroundColor: accent }]
        }
    });
    ARM.createChart('chartClientes', {
        type: 'doughnut',
        data: {
            labels: ['Activos', 'Morosos'],
            datasets: [{ data: [{$activos}, {$morosos}], backgroundColor: [accent, '#f87171'] }]
        }
    });
    var metodos = {$metodos};
    ARM.createChart('chartMetodos', {
        type: 'pie',
        data: {
            labels: metodos.map(function (m) { return m.metodo_pago; }),
            datasets: [{ data: metodos.map(function (m) { return parseFloat(m.total); }), backgroundColor: [accent, '#4facfe', '#fa709a', '#43e97b'] }]
        }
    });
});
</script>
JS;
endif; ?>
