<?php
$estados = ['activo' => 'Activo', 'moroso' => 'Moroso', 'suspendido' => 'Suspendido', 'retirado' => 'Retirado'];
$badge = fn($s) => 'badge badge-' . match ($s) {
    'activo' => 'activo', 'moroso' => 'moroso', 'suspendido' => 'suspendido', default => 'retirado',
};
$storeUrl = app_url('clientes');
$updateUrl = app_url('clientes/update');
?>
<section class="space-y-6">
    <section class="flex flex-col sm:flex-row gap-4 justify-between">
        <input type="text" id="searchClientes" placeholder="Buscar por nombre, cédula, teléfono..." class="input-field max-w-md">
        <section class="flex gap-2 flex-wrap">
            <form method="GET" class="flex gap-2">
                <select name="estado" onchange="this.form.submit()" class="input-field w-auto">
                    <option value="">Todos los estados</option>
                    <?php foreach ($estados as $k => $v): ?>
                    <option value="<?= $k ?>" <?= ($filtros['estado'] ?? '') === $k ? 'selected' : '' ?>><?= $v ?></option>
                    <?php endforeach; ?>
                </select>
            </form>
            <button type="button" data-modal="modalCliente" class="btn-primary">+ Nuevo cliente</button>
        </section>
    </section>

    <section class="card overflow-hidden p-0">
        <table class="table-modern" id="tablaClientes">
            <thead>
                <tr><th>Cliente</th><th>Teléfono</th><th>Plan</th><th>Vencimiento</th><th>Estado</th><th>Pagos</th><th></th></tr>
            </thead>
            <tbody>
            <?php foreach ($clientes as $c):
                $foto = !empty($c['foto']) ? UPLOAD_URL . '/' . $c['foto'] : null;
            ?>
                <tr>
                    <td>
                        <section class="flex items-center gap-3">
                            <?php if ($foto): ?>
                            <img src="<?= e($foto) ?>" alt="" class="w-10 h-10 rounded-full object-cover">
                            <?php else: ?>
                            <span class="w-10 h-10 rounded-full bg-dark-700 flex items-center justify-center text-accent font-bold"><?= strtoupper(substr($c['nombre'], 0, 1)) ?></span>
                            <?php endif; ?>
                            <span>
                                <span class="block font-medium text-white"><?= e($c['nombre'] . ' ' . $c['apellido']) ?></span>
                                <span class="block text-xs text-gray-500"><?= e($c['cedula']) ?></span>
                            </span>
                        </section>
                    </td>
                    <td><?= e($c['telefono'] ?? '-') ?></td>
                    <td class="capitalize"><?= e($c['tipo_plan']) ?></td>
                    <td><?= format_date($c['fecha_vencimiento']) ?></td>
                    <td><span class="<?= $badge($c['estado']) ?>"><?= e($estados[$c['estado']] ?? $c['estado']) ?></span></td>
                    <td><?= (int)($c['total_pagos'] ?? 0) ?></td>
                    <td class="whitespace-nowrap">
                        <button type="button" onclick='editarCliente(<?= json_encode($c, JSON_HEX_APOS | JSON_HEX_QUOT) ?>)' class="text-accent hover:underline text-sm mr-2">Editar</button>
                        <form method="POST" action="<?= app_url('clientes/delete') ?>" class="inline" onsubmit="return confirm('¿Eliminar cliente?')">
                            <?= csrf_field() ?>
                            <input type="hidden" name="id" value="<?= (int)$c['id'] ?>">
                            <button type="submit" class="text-red-400 hover:underline text-sm">Eliminar</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </section>
</section>

<section id="modalCliente" class="modal-overlay hidden">
    <section class="modal-content max-w-lg">
        <header class="p-6 border-b border-dark-700 flex justify-between items-center">
            <h3 id="modalTitulo" class="text-lg font-semibold">Nuevo cliente</h3>
            <button type="button" data-modal-close="modalCliente" class="text-gray-500 hover:text-white text-2xl">&times;</button>
        </header>
        <form id="formCliente" method="POST" action="<?= $storeUrl ?>" enctype="multipart/form-data" class="p-6 space-y-4">
            <?= csrf_field() ?>
            <input type="hidden" name="id" id="clienteId" value="">
            <section class="grid grid-cols-2 gap-4">
                <label class="text-sm text-gray-400">Nombre<input name="nombre" id="nombre" required class="input-field mt-1 block"></label>
                <label class="text-sm text-gray-400">Apellido<input name="apellido" id="apellido" required class="input-field mt-1 block"></label>
            </section>
            <label class="text-sm text-gray-400">Cédula<input name="cedula" id="cedula" required class="input-field mt-1 block"></label>
            <section class="grid grid-cols-2 gap-4">
                <label class="text-sm text-gray-400">Teléfono<input name="telefono" id="telefono" class="input-field mt-1 block"></label>
                <label class="text-sm text-gray-400">Email<input type="email" name="email" id="email" class="input-field mt-1 block"></label>
            </section>
            <label class="text-sm text-gray-400">Dirección<input name="direccion" id="direccion" class="input-field mt-1 block"></label>
            <section class="grid grid-cols-2 gap-4">
                <label class="text-sm text-gray-400">Inscripción<input type="date" name="fecha_inscripcion" id="fecha_inscripcion" required class="input-field mt-1 block" value="<?= date('Y-m-d') ?>"></label>
                <label class="text-sm text-gray-400">Vencimiento<input type="date" name="fecha_vencimiento" id="fecha_vencimiento" class="input-field mt-1 block"></label>
            </section>
            <section class="grid grid-cols-2 gap-4">
                <label class="text-sm text-gray-400">Plan
                    <select name="tipo_plan" id="tipo_plan" class="input-field mt-1 block">
                        <option value="mensual">Mensual</option>
                        <option value="semanal">Semanal</option>
                    </select>
                </label>
                <label class="text-sm text-gray-400">Estado
                    <select name="estado" id="estado" class="input-field mt-1 block">
                        <?php foreach ($estados as $k => $v): ?>
                        <option value="<?= $k ?>"><?= $v ?></option>
                        <?php endforeach; ?>
                    </select>
                </label>
            </section>
            <label class="text-sm text-gray-400">Foto<input type="file" name="foto" accept="image/*" class="input-field mt-1 block"></label>
            <label class="text-sm text-gray-400">Observaciones<textarea name="observaciones" id="observaciones" rows="2" class="input-field mt-1 block"></textarea></label>
            <button type="submit" class="btn-primary w-full">Guardar</button>
        </form>
    </section>
</section>

<?php
$scripts = '<script>
ARM.initSearch("searchClientes","tablaClientes");
function editarCliente(c){
  document.getElementById("modalTitulo").textContent="Editar cliente";
  document.getElementById("formCliente").action="' . $updateUrl . '";
  document.getElementById("clienteId").value=c.id;
  ["nombre","apellido","cedula","telefono","email","direccion","fecha_inscripcion","fecha_vencimiento","tipo_plan","estado","observaciones"].forEach(function(f){
    var el=document.getElementById(f); if(el) el.value=c[f]||"";
  });
  document.getElementById("modalCliente").classList.remove("hidden");
}
document.querySelector("[data-modal=modalCliente]")?.addEventListener("click",function(){
  document.getElementById("modalTitulo").textContent="Nuevo cliente";
  document.getElementById("formCliente").action="' . $storeUrl . '";
  document.getElementById("formCliente").reset();
  document.getElementById("clienteId").value="";
  document.getElementById("fecha_inscripcion").value=new Date().toISOString().slice(0,10);
});
</script>';
?>
