<?php $badge = fn($s) => 'badge badge-' . match ($s) { 'pagado' => 'pagado', 'pendiente' => 'pendiente', default => 'vencido' }; ?>
<section class="space-y-6">
    <form method="GET" class="card flex flex-wrap gap-4 items-end">
        <label class="text-sm text-gray-400">Cliente
            <select name="cliente_id" class="input-field mt-1 block">
                <option value="">Todos</option>
                <?php foreach ($clientes as $c): ?>
                <option value="<?= $c['id'] ?>" <?= ($filtros['cliente_id'] ?? '') == $c['id'] ? 'selected' : '' ?>><?= e($c['nombre'] . ' ' . $c['apellido']) ?></option>
                <?php endforeach; ?>
            </select>
        </label>
        <label class="text-sm text-gray-400">Estado
            <select name="estado" class="input-field mt-1 block">
                <option value="">Todos</option>
                <option value="pagado" <?= ($filtros['estado'] ?? '') === 'pagado' ? 'selected' : '' ?>>Pagado</option>
                <option value="pendiente" <?= ($filtros['estado'] ?? '') === 'pendiente' ? 'selected' : '' ?>>Pendiente</option>
                <option value="vencido" <?= ($filtros['estado'] ?? '') === 'vencido' ? 'selected' : '' ?>>Vencido</option>
            </select>
        </label>
        <label class="text-sm text-gray-400">Desde<input type="date" name="desde" value="<?= e($filtros['desde'] ?? '') ?>" class="input-field mt-1 block"></label>
        <label class="text-sm text-gray-400">Hasta<input type="date" name="hasta" value="<?= e($filtros['hasta'] ?? '') ?>" class="input-field mt-1 block"></label>
        <button type="submit" class="btn-secondary">Filtrar</button>
    </form>

    <section class="card overflow-hidden p-0">
        <table class="table-modern">
            <thead>
                <tr><th>Cliente</th><th>Tipo</th><th>Monto</th><th>Pago</th><th>Vence</th><th>Método</th><th>Estado</th><th>Ref.</th><th></th></tr>
            </thead>
            <tbody>
            <?php foreach ($pagos as $p): ?>
                <tr>
                    <td><?= e($p['cliente_nombre']) ?></td>
                    <td><?= e($p['tipo_pago_nombre']) ?></td>
                    <td class="text-accent"><?= format_money((float)$p['monto']) ?></td>
                    <td><?= format_date($p['fecha_pago']) ?></td>
                    <td><?= format_date($p['fecha_vencimiento']) ?></td>
                    <td class="capitalize"><?= str_replace('_', ' ', $p['metodo_pago']) ?></td>
                    <td><span class="<?= $badge($p['estado']) ?>"><?= ucfirst($p['estado']) ?></span></td>
                    <td class="text-xs text-gray-500"><?= e($p['referencia'] ?? '-') ?></td>
                    <td>
                        <?php if ($p['estado'] !== 'pagado'): ?>
                        <form method="POST" action="<?= app_url('mensualidades/renovar') ?>" class="inline">
                            <?= csrf_field() ?>
                            <input type="hidden" name="cliente_id" value="<?= $p['cliente_id'] ?>">
                            <button type="submit" class="text-accent text-sm">Renovar</button>
                        </form>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </section>
</section>
