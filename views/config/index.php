<section class="max-w-2xl">
    <form method="POST" action="<?= app_url('configuracion') ?>" class="card space-y-5">
        <?= csrf_field() ?>
        <h3 class="font-semibold text-lg">Configuración del gimnasio</h3>
        <label class="block text-sm text-gray-400">Nombre<input name="gym_nombre" value="<?= e($config['gym_nombre'] ?? '') ?>" class="input-field mt-1 block"></label>
        <label class="block text-sm text-gray-400">Teléfono<input name="gym_telefono" value="<?= e($config['gym_telefono'] ?? '') ?>" class="input-field mt-1 block"></label>
        <label class="block text-sm text-gray-400">Email<input type="email" name="gym_email" value="<?= e($config['gym_email'] ?? '') ?>" class="input-field mt-1 block"></label>
        <label class="block text-sm text-gray-400">Dirección<input name="gym_direccion" value="<?= e($config['gym_direccion'] ?? '') ?>" class="input-field mt-1 block"></label>
        <label class="block text-sm text-gray-400">Símbolo moneda<input name="moneda_simbolo" value="<?= e($config['moneda_simbolo'] ?? '$') ?>" class="input-field mt-1 w-24 block"></label>
        <label class="block text-sm text-gray-400">Días alerta vencimiento<input type="number" name="dias_alerta_vencimiento" value="<?= e($config['dias_alerta_vencimiento'] ?? '3') ?>" class="input-field mt-1 w-24 block"></label>
        <button type="submit" class="btn-primary">Guardar configuración</button>
    </form>
</section>
