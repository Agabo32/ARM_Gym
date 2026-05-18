<?php
$storeUrl = app_url('usuarios');
$updateUrl = app_url('usuarios/update');
?>
<section class="space-y-6">
    <p class="text-right"><button type="button" data-modal="modalUsuario" class="btn-primary">+ Nuevo usuario</button></p>

    <section class="card overflow-hidden p-0">
        <table class="table-modern">
            <thead><tr><th>Nombre</th><th>Email</th><th>Rol</th><th>Estado</th><th>Último acceso</th><th></th></tr></thead>
            <tbody>
            <?php foreach ($usuarios as $u): ?>
                <tr>
                    <td><?= e($u['nombre'] . ' ' . $u['apellido']) ?></td>
                    <td><?= e($u['email']) ?></td>
                    <td><span class="badge badge-activo"><?= e($u['rol_nombre']) ?></span></td>
                    <td><?= $u['activo'] ? '<span class="text-accent">Activo</span>' : '<span class="text-red-400">Inactivo</span>' ?></td>
                    <td class="text-gray-500"><?= $u['ultimo_acceso'] ? format_date($u['ultimo_acceso'], 'd/m/Y H:i') : '-' ?></td>
                    <td><button type="button" onclick='editarUsuario(<?= json_encode($u, JSON_HEX_APOS | JSON_HEX_QUOT) ?>)' class="text-accent text-sm">Editar</button></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </section>
</section>

<section id="modalUsuario" class="modal-overlay hidden">
    <section class="modal-content">
        <header class="p-6 border-b border-dark-700 flex justify-between items-center">
            <h3 id="tituloUsuario" class="font-semibold">Nuevo usuario</h3>
            <button type="button" data-modal-close="modalUsuario" class="text-2xl text-gray-500">&times;</button>
        </header>
        <form id="formUsuario" method="POST" action="<?= $storeUrl ?>" class="p-6 space-y-4">
            <?= csrf_field() ?>
            <input type="hidden" name="id" id="usuarioId" value="">
            <section class="grid grid-cols-2 gap-4">
                <label class="text-sm text-gray-400">Nombre<input name="nombre" id="u_nombre" required class="input-field mt-1 block"></label>
                <label class="text-sm text-gray-400">Apellido<input name="apellido" id="u_apellido" class="input-field mt-1 block"></label>
            </section>
            <label class="text-sm text-gray-400">Email<input type="email" name="email" id="u_email" required class="input-field mt-1 block"></label>
            <label class="text-sm text-gray-400">Contraseña<input type="password" name="password" id="u_password" class="input-field mt-1 block"></label>
            <label class="text-sm text-gray-400">Rol
                <select name="rol_id" id="u_rol" class="input-field mt-1 block">
                    <?php foreach ($roles as $r): ?>
                    <option value="<?= $r['id'] ?>"><?= e($r['nombre']) ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
            <label id="activoLabel" class="hidden items-center gap-2 text-sm flex"><input type="checkbox" name="activo" id="u_activo" checked> Usuario activo</label>
            <button type="submit" class="btn-primary w-full">Guardar</button>
        </form>
    </section>
</section>

<?php
$scripts = '<script>
function editarUsuario(u){
  document.getElementById("tituloUsuario").textContent="Editar usuario";
  document.getElementById("formUsuario").action="' . $updateUrl . '";
  document.getElementById("usuarioId").value=u.id;
  document.getElementById("u_nombre").value=u.nombre;
  document.getElementById("u_apellido").value=u.apellido||"";
  document.getElementById("u_email").value=u.email;
  document.getElementById("u_rol").value=u.rol_id;
  document.getElementById("activoLabel").classList.remove("hidden");
  document.getElementById("u_activo").checked=u.activo==1;
  document.getElementById("u_password").required=false;
  document.getElementById("modalUsuario").classList.remove("hidden");
}
document.querySelector("[data-modal=modalUsuario]")?.addEventListener("click",function(){
  document.getElementById("formUsuario").action="' . $storeUrl . '";
  document.getElementById("formUsuario").reset();
  document.getElementById("usuarioId").value="";
  document.getElementById("activoLabel").classList.add("hidden");
  document.getElementById("u_password").required=true;
});
</script>';
?>
