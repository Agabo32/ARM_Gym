<section class="space-y-6">
    <section class="flex flex-col sm:flex-row justify-between gap-4">
        <form method="GET" class="flex flex-wrap gap-3 items-end">
            <input type="text" name="q" value="<?= e($filtros['q'] ?? '') ?>" placeholder="Buscar..." class="input-field">
            <select name="modulo" class="input-field">
                <option value="">Todos los módulos</option>
                <?php foreach (['auth', 'clientes', 'pagos', 'usuarios', 'configuracion', 'bitacora'] as $m): ?>
                <option value="<?= $m ?>" <?= ($filtros['modulo'] ?? '') === $m ? 'selected' : '' ?>><?= ucfirst($m) ?></option>
                <?php endforeach; ?>
            </select>
            <input type="date" name="desde" value="<?= e($filtros['desde'] ?? '') ?>" class="input-field">
            <input type="date" name="hasta" value="<?= e($filtros['hasta'] ?? '') ?>" class="input-field">
            <button type="submit" class="btn-secondary">Filtrar</button>
        </form>
        <a href="<?= app_url('bitacora/export') ?>" class="btn-primary inline-flex items-center">Exportar CSV</a>
    </section>

    <section class="card border-accent/20 overflow-hidden p-0">
        <h3 class="p-4 font-semibold text-accent border-b border-dark-700">Bitácora del sistema</h3>
        <table class="table-modern">
            <thead>
                <tr><th>Fecha</th><th>Usuario</th><th>Acción</th><th>Módulo</th><th>Descripción</th><th>IP</th></tr>
            </thead>
            <tbody>
            <?php foreach ($registros as $r): ?>
                <tr>
                    <td class="text-gray-500 whitespace-nowrap"><?= format_date($r['fecha'], 'd/m/Y H:i') ?></td>
                    <td><?= e($r['usuario_nombre'] ?? 'Sistema') ?></td>
                    <td><span class="badge badge-pendiente"><?= e($r['accion']) ?></span></td>
                    <td class="text-accent"><?= e($r['modulo']) ?></td>
                    <td><?= e($r['descripcion']) ?></td>
                    <td class="text-xs text-gray-500"><?= e($r['ip'] ?? '-') ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </section>
</section>
