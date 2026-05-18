<?php
$apiCedula = app_url('api/clientes/cedula');
?>
<section class="max-w-2xl mx-auto card space-y-5">
    <h3 class="text-lg font-semibold">Registrar nuevo pago</h3>
    <form method="POST" action="<?= app_url('pagos') ?>" enctype="multipart/form-data" class="space-y-5" id="formPago">
        <?= csrf_field() ?>

        <section class="space-y-3 p-4 rounded-xl border border-dark-600 bg-dark-800/50">
            <p class="text-sm font-medium text-white">Buscar cliente por cédula</p>
            <div class="cliente-search-wrap">
                <label class="block text-sm text-gray-400 mb-1">Cédula de identidad</label>
                <input
                    type="text"
                    id="buscarCedula"
                    class="input-field font-mono tracking-wide"
                    placeholder="Escribe o escanea la cédula..."
                    autocomplete="off"
                    inputmode="numeric"
                >
                <div id="resultadosCedula" class="cliente-search-results hidden" role="listbox"></div>
            </div>
            <div id="clientePreview" class="cliente-preview hidden">
                <p class="text-xs text-gray-500 mb-1">Cliente seleccionado</p>
                <p class="font-semibold text-white" id="previewNombre">—</p>
                <p class="text-sm mt-1"><span class="text-gray-500">Cédula:</span> <span id="previewCedula" class="text-accent font-mono"></span></p>
                <p class="text-sm"><span class="text-gray-500">Plan:</span> <span id="previewPlan" class="capitalize"></span>
                · <span class="text-gray-500">Vence:</span> <span id="previewVence"></span>
                · <span class="text-gray-500">Estado:</span> <span id="previewEstado"></span></p>
            </div>
            <label class="block text-sm text-gray-400">Cliente
                <select name="cliente_id" id="cliente_id" required class="input-field mt-1">
                    <option value="">Seleccionar cliente...</option>
                    <?php foreach ($clientes as $c): ?>
                    <option
                        value="<?= (int)$c['id'] ?>"
                        data-cedula="<?= e($c['cedula']) ?>"
                        data-nombre="<?= e($c['nombre'] . ' ' . $c['apellido']) ?>"
                        data-plan="<?= e($c['tipo_plan']) ?>"
                        data-vence="<?= e($c['fecha_vencimiento'] ?? '') ?>"
                        data-estado="<?= e($c['estado']) ?>"
                    ><?= e($c['cedula'] . ' — ' . $c['nombre'] . ' ' . $c['apellido']) ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
        </section>

        <section class="grid grid-cols-2 gap-4">
            <label class="block text-sm text-gray-400">Tipo
                <select name="tipo_pago_id" id="tipo_pago_id" required class="input-field mt-1">
                    <?php foreach ($tipos_pago as $t): ?>
                    <option value="<?= (int)$t['id'] ?>" data-dias="<?= (int)$t['dias_vigencia'] ?>" data-monto="<?= e($t['monto_sugerido']) ?>"><?= e($t['nombre']) ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
            <label class="block text-sm text-gray-400">Monto
                <input type="number" name="monto" id="monto" step="0.01" min="0" required class="input-field mt-1">
            </label>
        </section>
        <section class="grid grid-cols-2 gap-4">
            <label class="block text-sm text-gray-400">Fecha pago
                <input type="datetime-local" name="fecha_pago" id="fecha_pago" value="<?= date('Y-m-d\TH:i') ?>" required class="input-field mt-1">
            </label>
            <label class="block text-sm text-gray-400">Vencimiento
                <input type="date" name="fecha_vencimiento" id="fecha_vencimiento" class="input-field mt-1">
            </label>
        </section>
        <label class="block text-sm text-gray-400">Método
            <select name="metodo_pago" class="input-field mt-1">
                <option value="efectivo">Efectivo</option>
                <option value="transferencia">Transferencia</option>
                <option value="pago_movil">Pago móvil</option>
                <option value="tarjeta">Tarjeta</option>
            </select>
        </label>
        <label class="block text-sm text-gray-400">Referencia
            <input type="text" name="referencia" class="input-field mt-1" placeholder="Opcional">
        </label>
        <label class="block text-sm text-gray-400">Comprobante
            <input type="file" name="comprobante" accept="image/*,.pdf" class="input-field mt-1">
        </label>
        <button type="submit" class="btn-primary w-full">Registrar pago</button>
    </form>
</section>

<?php
$scripts = <<<JS
<script>
(function () {
    const apiUrl = '{$apiCedula}';
    const inputCedula = document.getElementById('buscarCedula');
    const selectCliente = document.getElementById('cliente_id');
    const resultados = document.getElementById('resultadosCedula');
    const preview = document.getElementById('clientePreview');
    let debounceTimer = null;
    let resultadosActuales = [];

    function normalizarCedula(v) {
        return (v || '').replace(/[\s\-\.]/g, '').toLowerCase();
    }

    function mostrarPreview(opt) {
        if (!opt || !opt.value) {
            preview.classList.add('hidden');
            return;
        }
        document.getElementById('previewNombre').textContent = opt.dataset.nombre || '';
        document.getElementById('previewCedula').textContent = opt.dataset.cedula || '';
        document.getElementById('previewPlan').textContent = opt.dataset.plan || '';
        document.getElementById('previewVence').textContent = opt.dataset.vence || '—';
        document.getElementById('previewEstado').textContent = opt.dataset.estado || '';
        preview.classList.remove('hidden');
    }

    function seleccionarCliente(cliente) {
        const id = String(cliente.id);
        let opt = selectCliente.querySelector('option[value="' + id + '"]');
        if (!opt) {
            opt = document.createElement('option');
            opt.value = id;
            opt.dataset.cedula = cliente.cedula;
            opt.dataset.nombre = (cliente.nombre || '') + ' ' + (cliente.apellido || '');
            opt.dataset.plan = cliente.tipo_plan || '';
            opt.dataset.vence = cliente.fecha_vencimiento || '';
            opt.dataset.estado = cliente.estado || '';
            opt.textContent = cliente.cedula + ' — ' + opt.dataset.nombre.trim();
            selectCliente.appendChild(opt);
        }
        selectCliente.value = id;
        inputCedula.value = cliente.cedula;
        mostrarPreview(opt);
        resultados.classList.add('hidden');
        selectCliente.dispatchEvent(new Event('change'));
    }

    function filtrarSelectLocal(q) {
        const nq = normalizarCedula(q);
        if (!nq) {
            Array.from(selectCliente.options).forEach(function (o, i) {
                if (i === 0) return;
                o.hidden = false;
            });
            return [];
        }
        const matches = [];
        Array.from(selectCliente.options).forEach(function (o, i) {
            if (i === 0) return;
            const ced = normalizarCedula(o.dataset.cedula);
            const match = ced.includes(nq) || (o.dataset.nombre || '').toLowerCase().includes(nq);
            o.hidden = !match;
            if (match) matches.push(o);
        });
        return matches;
    }

    function renderResultados(lista) {
        resultados.innerHTML = '';
        resultadosActuales = lista;
        if (!lista.length) {
            resultados.innerHTML = '<p class="p-3 text-sm text-gray-500">No se encontró cliente con esa cédula</p>';
            resultados.classList.remove('hidden');
            return;
        }
        lista.forEach(function (c, idx) {
            const btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'cliente-search-item' + (idx === 0 ? ' active' : '');
            btn.setAttribute('role', 'option');
            btn.innerHTML = '<span class="cedula">' + (c.cedula || '') + '</span> — ' +
                (c.nombre || '') + ' ' + (c.apellido || '') +
                '<br><span class="text-xs text-gray-500">' + (c.tipo_plan || '') + ' · ' + (c.estado || '') + '</span>';
            btn.addEventListener('click', function () { seleccionarCliente(c); });
            resultados.appendChild(btn);
        });
        resultados.classList.remove('hidden');
    }

    async function buscarAjax(cedula) {
        try {
            const res = await fetch(apiUrl + '?cedula=' + encodeURIComponent(cedula), {
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            });
            const json = await res.json();
            if (json.success && json.data && json.data.length) {
                renderResultados(json.data);
                if (json.exacto || json.data.length === 1) {
                    seleccionarCliente(json.data[0]);
                }
                return;
            }
        } catch (e) {}
        const local = filtrarSelectLocal(cedula).map(function (o) {
            return {
                id: o.value,
                cedula: o.dataset.cedula,
                nombre: (o.dataset.nombre || '').split(' ')[0],
                apellido: (o.dataset.nombre || '').split(' ').slice(1).join(' '),
                tipo_plan: o.dataset.plan,
                fecha_vencimiento: o.dataset.vence,
                estado: o.dataset.estado
            };
        });
        renderResultados(local);
        if (local.length === 1) seleccionarCliente(local[0]);
    }

    inputCedula.addEventListener('input', function () {
        const q = inputCedula.value.trim();
        clearTimeout(debounceTimer);
        if (q.length < 2) {
            resultados.classList.add('hidden');
            filtrarSelectLocal('');
            return;
        }
        filtrarSelectLocal(q);
        debounceTimer = setTimeout(function () { buscarAjax(q); }, 280);
    });

    inputCedula.addEventListener('keydown', function (e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            if (resultadosActuales.length) {
                seleccionarCliente(resultadosActuales[0]);
            } else {
                buscarAjax(inputCedula.value.trim());
            }
        }
        if (e.key === 'Escape') resultados.classList.add('hidden');
    });

    selectCliente.addEventListener('change', function () {
        const opt = selectCliente.selectedOptions[0];
        if (opt && opt.value) {
            inputCedula.value = opt.dataset.cedula || '';
            mostrarPreview(opt);
        }
    });

    document.addEventListener('click', function (e) {
        if (!e.target.closest('.cliente-search-wrap')) {
            resultados.classList.add('hidden');
        }
    });

    inputCedula.focus();
})();

function calcVenc() {
    var s = document.getElementById('tipo_pago_id');
    var d = parseInt(s.selectedOptions[0]?.dataset.dias || 30, 10);
    var m = s.selectedOptions[0]?.dataset.monto;
    if (m) document.getElementById('monto').value = m;
    var fp = document.getElementById('fecha_pago').value;
    if (!fp) return;
    var dt = new Date(fp);
    dt.setDate(dt.getDate() + d);
    document.getElementById('fecha_vencimiento').value = dt.toISOString().slice(0, 10);
}
document.getElementById('tipo_pago_id').addEventListener('change', calcVenc);
document.getElementById('fecha_pago').addEventListener('change', calcVenc);
calcVenc();
</script>
JS;
?>
