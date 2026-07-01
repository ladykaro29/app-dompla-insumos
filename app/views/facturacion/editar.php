<?php
$pageTitle    = 'Editar Venta';
$pageSubtitle = 'Modificar factura ' . htmlspecialchars($factura['numero_factura']);
$extraCSS = '<style>
.invoice-grid { display: grid; grid-template-columns: 1fr 360px; gap: 24px; align-items: start; }
.form-card { background: var(--surface-elevated); border-radius: var(--radius-default); padding: 24px 28px; }
.form-label { display: block; font-size: 13px; font-weight: 600; color: var(--primary-deep); margin-bottom: 6px; }
.form-input { width: 100%; padding: 10px 14px; border: 1.5px solid var(--surface-variant); border-radius: var(--radius-default); font-size: 14px; font-family: var(--font-body); background: var(--bg-base); color: var(--text-on-surface); }
.form-input:focus { outline: none; border-color: var(--primary-deep); background: white; }
.form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 16px; }
.section-title { font-size: 13px; font-weight: 700; color: var(--text-on-surface-variant); text-transform: uppercase; letter-spacing: 0.5px; margin: 20px 0 14px; padding-bottom: 8px; border-bottom: 1px solid var(--surface-variant); }
.section-title:first-child { margin-top: 0; }
/* Items table */
.items-table { width: 100%; border-collapse: collapse; }
.items-table th { font-size: 11px; font-weight: 700; color: var(--text-on-surface-variant); text-transform: uppercase; padding: 8px 10px; text-align: left; background: var(--bg-base); }
.items-table td { padding: 8px 10px; vertical-align: middle; }
.items-table tr:not(:last-child) td { border-bottom: 1px solid var(--surface-variant); }
.item-remove { background: none; border: none; color: var(--error); cursor: pointer; padding: 4px; }
/* Autocomplete */
.autocomplete-wrap { position: relative; }
.autocomplete-list { position: absolute; z-index: 200; background: white; border: 1px solid var(--surface-variant); border-top: none; border-radius: 0 0 8px 8px; width: 100%; max-height: 200px; overflow-y: auto; box-shadow: 0 8px 20px rgba(0,0,0,0.1); }
.autocomplete-item { padding: 10px 14px; cursor: pointer; font-size: 13px; border-bottom: 1px solid var(--surface-variant); }
.autocomplete-item:hover { background: var(--bg-base); }
.autocomplete-item .name { font-weight: 600; }
.autocomplete-item .sub { font-size: 11px; color: var(--text-on-surface-variant); }
/* Summary */
.summary-row { display: flex; justify-content: space-between; padding: 8px 0; font-size: 14px; }
.summary-row.total { font-size: 18px; font-weight: 800; color: var(--primary-deep); border-top: 2px solid var(--surface-variant); margin-top: 4px; padding-top: 12px; }
</style>';
include APP_PATH . '/views/layout/sidebar.php';
?>

<div style="margin-bottom:16px;">
    <a href="/facturacion/<?php echo $factura['id']; ?>" style="font-size:13px;color:var(--text-on-surface-variant);text-decoration:none;display:inline-flex;align-items:center;gap:6px;">
        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="15 18 9 12 15 6"/></svg>
        Volver a Factura
    </a>
</div>

<form method="POST" action="/facturacion/<?php echo $factura['id']; ?>/editar" id="invoice-form">
<input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrf_token); ?>">

<div class="invoice-grid">

    <!-- Panel izquierdo: datos + items -->
    <div>
        <div class="form-card shadow-ambient" style="margin-bottom:20px;">
            <div class="section-title">Información del Documento</div>
            
            <div class="form-row">
                <div>
                    <label class="form-label">Tipo de Documento</label>
                    <select name="tipo_documento" id="tipo_documento" class="form-input" disabled>
                        <option value="Factura" <?php echo $factura['tipo_documento'] === 'Factura' ? 'selected' : ''; ?>>Factura</option>
                        <option value="Nota de Entrega" <?php echo $factura['tipo_documento'] === 'Nota de Entrega' ? 'selected' : ''; ?>>Nota de Entrega</option>
                    </select>
                    <input type="hidden" name="tipo_documento" value="<?php echo htmlspecialchars($factura['tipo_documento']); ?>">
                </div>
                <div>
                    <label class="form-label">N° Documento</label>
                    <input type="text" name="numero_factura" id="doc_numero" class="form-input" value="<?php echo htmlspecialchars($factura['numero_factura']); ?>" readonly style="background:var(--surface-container);cursor:not-allowed;">
                </div>
            </div>

            <div class="form-row">
                <div>
                    <label class="form-label">N° Control</label>
                    <input type="text" name="numero_control" id="doc_control" class="form-input" value="<?php echo htmlspecialchars($factura['numero_control'] ?? ''); ?>" readonly style="background:var(--surface-container);cursor:not-allowed;">
                </div>
                <div>
                    <label class="form-label">Fecha *</label>
                    <input type="date" name="fecha_factura" class="form-input" value="<?php echo htmlspecialchars($factura['fecha_factura']); ?>" required>
                </div>
            </div>

            <div style="margin-bottom:16px;">
                <label class="form-label">Cliente *</label>
                <div class="autocomplete-wrap">
                    <input type="text" id="cliente-search" class="form-input" placeholder="Buscar cliente por nombre o RUC..." autocomplete="off" value="<?php echo htmlspecialchars($factura['cliente_nombre']); ?>">
                    <input type="hidden" name="cliente_id" id="cliente_id" value="<?php echo htmlspecialchars($factura['cliente_id']); ?>" required>
                    <div class="autocomplete-list" id="cliente-list" style="display:none;"></div>
                </div>
                <div id="cliente-selected" style="margin-top:6px;font-size:12px;color:var(--primary-deep);font-weight:600;display:block;">✓ <?php echo htmlspecialchars($factura['cliente_nombre']); ?></div>
            </div>

            <div class="form-row">
                <div>
                    <label class="form-label">Método de pago</label>
                    <select name="metodo_pago" class="form-input">
                        <option value="Efectivo" <?php echo $factura['metodo_pago'] === 'Efectivo' ? 'selected' : ''; ?>>Efectivo</option>
                        <option value="Transferencia" <?php echo $factura['metodo_pago'] === 'Transferencia' ? 'selected' : ''; ?>>Transferencia</option>
                        <option value="Credito" <?php echo $factura['metodo_pago'] === 'Credito' ? 'selected' : ''; ?>>Crédito</option>
                        <option value="Cheque" <?php echo $factura['metodo_pago'] === 'Cheque' ? 'selected' : ''; ?>>Cheque</option>
                    </select>
                </div>
                <div>
                    <label class="form-label">Estado</label>
                    <select name="estado" class="form-input">
                        <option value="Pendiente" <?php echo $factura['estado'] === 'Pendiente' ? 'selected' : ''; ?>>Pendiente</option>
                        <option value="Pagada" <?php echo $factura['estado'] === 'Pagada' ? 'selected' : ''; ?>>Pagada</option>
                    </select>
                </div>
            </div>

            <div style="margin-bottom:16px;">
                <label class="form-label">Observaciones</label>
                <input type="text" name="observaciones" class="form-input" placeholder="Nota adicional..." value="<?php echo htmlspecialchars($factura['observaciones'] ?? ''); ?>">
            </div>
        </div>

        <!-- Items -->
        <div class="form-card shadow-ambient">
            <div class="section-title" style="margin-top:0;">Productos</div>

            <div style="margin-bottom:14px;">
                <label class="form-label">Buscar producto</label>
                <div class="autocomplete-wrap">
                    <input type="text" id="producto-search" class="form-input" placeholder="Nombre o código de barras..." autocomplete="off">
                    <div class="autocomplete-list" id="producto-list" style="display:none;"></div>
                </div>
            </div>

            <div style="overflow-x:auto;">
                <table class="items-table" id="items-table">
                    <thead>
                        <tr>
                            <th style="min-width:180px;">Producto</th>
                            <th style="width:70px;">Cant.</th>
                            <th style="width:100px;">Precio Unit.</th>
                            <th style="width:80px;">Alic. %</th>
                            <th style="width:100px;">Valor</th>
                            <th style="width:36px;"></th>
                        </tr>
                    </thead>
                    <tbody id="items-body">
                        <?php 
                        $i = 0;
                        foreach ($items as $item): 
                            $initialIva = (float)$item['porcentaje_iva'];
                            $isChecked = ($initialIva === 0.0) ? "checked" : "";
                            $itemSubtotal = $item['cantidad'] * $item['precio_unitario'];
                        ?>
                        <tr id="item-<?php echo $i; ?>">
                            <td><span style="font-size:13px;font-weight:500;"><?php echo htmlspecialchars($item['producto_nombre']); ?></span>
                                <input type="hidden" name="producto_id[]" value="<?php echo $item['producto_id']; ?>">
                                <input type="hidden" name="pct_iva[]" value="<?php echo $initialIva; ?>" class="pct-iva-<?php echo $i; ?>">
                            </td>
                            <td><input type="number" name="cantidad[]" value="<?php echo $item['cantidad']; ?>" min="1" class="form-input" style="width:65px;padding:6px;text-align:center;" oninput="recalc(<?php echo $i; ?>)"></td>
                            <td><input type="number" name="precio_unitario[]" value="<?php echo number_format($item['precio_unitario'], 2, '.', ''); ?>" min="0" step="0.01" class="form-input" style="width:90px;padding:6px;" oninput="recalc(<?php echo $i; ?>)"></td>
                            <td>
                                <div style="display:flex;align-items:center;gap:4px;">
                                    <input type="number" id="iva-input-<?php echo $i; ?>" value="<?php echo $initialIva; ?>" min="0" max="100" step="0.01" class="form-input" style="width:60px;padding:6px;" oninput="updateIva(<?php echo $i; ?>, this.value); recalc(<?php echo $i; ?>)">
                                    <label style="font-size:10px;color:var(--text-on-surface-variant);display:flex;align-items:center;gap:2px;cursor:pointer;">
                                        <input type="checkbox" onchange="toggleExento(<?php echo $i; ?>, this.checked)" <?php echo $isChecked; ?>> Exento
                                    </label>
                                </div>
                            </td>
                            <td id="subtotal-<?php echo $i; ?>" style="font-weight:600;text-align:right;">$<?php echo number_format($itemSubtotal, 2, '.', ''); ?></td>
                            <td><button type="button" class="item-remove" onclick="removeItem(<?php echo $i; ?>)">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                            </button></td>
                        </tr>
                        <?php 
                            $i++;
                        endforeach; 
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Panel derecho: resumen -->
    <div>
        <div class="form-card shadow-ambient" style="position:sticky;top:80px;">
            <div class="section-title" style="margin-top:0;">Resumen</div>

            <div class="summary-row">
                <span style="color:var(--text-on-surface-variant);">SUB-TOTAL</span>
                <span id="summary-subtotal">$0.00</span>
            </div>
            <div class="summary-row">
                <span style="color:var(--text-on-surface-variant);">TOTAL EXENTO</span>
                <span id="summary-exento">$0.00</span>
            </div>
            <div class="summary-row">
                <span style="color:var(--text-on-surface-variant);">BASE IMPONIBLE</span>
                <span id="summary-base">$0.00</span>
            </div>
            <div class="summary-row">
                <span style="color:var(--text-on-surface-variant);">IVA</span>
                <span id="summary-iva">$0.00</span>
            </div>
            <div style="border-top:1px solid var(--surface-variant);margin:8px 0;padding-top:8px;">
                <div class="summary-row">
                    <span style="color:var(--text-on-surface-variant);">RECARGO (+)</span>
                    <input type="number" name="recargo" id="input-recargo" value="<?php echo number_format($factura['recargo'], 2, '.', ''); ?>" step="0.01" class="form-input" style="width:80px;padding:4px;text-align:right;" oninput="updateTotals()">
                </div>
                <div class="summary-row">
                    <span style="color:var(--text-on-surface-variant);">DESCUENTO (-)</span>
                    <input type="number" name="descuento" id="input-descuento" value="<?php echo number_format($factura['descuento'], 2, '.', ''); ?>" step="0.01" class="form-input" style="width:80px;padding:4px;text-align:right;" oninput="updateTotals()">
                </div>
            </div>
            <div class="summary-row total">
                <span>VALOR TOTAL</span>
                <span id="summary-total">$0.00</span>
            </div>

            <button type="submit" class="btn-primary" style="width:100%;margin-top:20px;padding:12px;font-size:15px;background:var(--primary-deep);">
                Guardar Cambios
            </button>
            <a href="/facturacion/<?php echo $factura['id']; ?>" style="display:block;text-align:center;margin-top:12px;font-size:13px;color:var(--text-on-surface-variant);text-decoration:none;">Cancelar</a>
        </div>
    </div>

</div>
</form>

<?php $extraJS = '<script>
let itemCount = ' . $i . ';

// ── Cliente autocomplete ────────────────────────────────────────────────────
let clienteTimeout;
const clienteInput  = document.getElementById("cliente-search");
const clienteHidden = document.getElementById("cliente_id");
const clienteList   = document.getElementById("cliente-list");
const clienteSelected = document.getElementById("cliente-selected");

clienteInput.addEventListener("input", function() {
    clearTimeout(clienteTimeout);
    const q = this.value.trim();
    if (q.length < 2) { clienteList.style.display="none"; return; }
    clienteTimeout = setTimeout(() => {
        fetch("/api/clientes/buscar?q=" + encodeURIComponent(q))
        .then(r => r.json())
        .then(data => {
            clienteList.innerHTML = "";
            if (!data.length) { clienteList.style.display="none"; return; }
            data.forEach(c => {
                const el = document.createElement("div");
                el.className = "autocomplete-item";
                el.innerHTML = `<div class="name">${c.nombre_completo}</div><div class="sub">${c.ruc_nit||""} ${c.telefono||""}</div>`;
                el.addEventListener("click", () => {
                    clienteHidden.value = c.id;
                    clienteInput.value  = c.nombre_completo;
                    clienteList.style.display = "none";
                    clienteSelected.textContent = "✓ " + c.nombre_completo;
                    clienteSelected.style.display = "block";
                });
                clienteList.appendChild(el);
            });
            clienteList.style.display = "block";
        });
    }, 300);
});

// ── Producto autocomplete ──────────────────────────────────────────────────
let productoTimeout;
const productoSearch = document.getElementById("producto-search");
const productoList   = document.getElementById("producto-list");

productoSearch.addEventListener("input", function() {
    clearTimeout(productoTimeout);
    const q = this.value.trim();
    if (q.length < 2) { productoList.style.display="none"; return; }
    productoTimeout = setTimeout(() => {
        fetch("/api/productos/buscar?q=" + encodeURIComponent(q))
        .then(r => r.json())
        .then(data => {
            productoList.innerHTML = "";
            if (!data.length) { productoList.style.display="none"; return; }
            data.forEach(p => {
                const el = document.createElement("div");
                el.className = "autocomplete-item";
                el.innerHTML = `<div class="name">${p.nombre}</div><div class="sub">$${parseFloat(p.precio_venta).toFixed(2)} | Stock: ${p.stock_actual} ${p.unidad_medida||""}</div>`;
                el.addEventListener("click", () => {
                    addItem(p);
                    productoSearch.value = "";
                    productoList.style.display = "none";
                });
                productoList.appendChild(el);
            });
            productoList.style.display = "block";
        });
    }, 300);
});

function addItem(p) {
    const emptyRow = document.getElementById("empty-row");
    if (emptyRow) emptyRow.remove();

    const idx = itemCount++;
    const tr = document.createElement("tr");
    tr.id = "item-" + idx;
    const initialIva = parseFloat(p.porcentaje_iva) || 0;
    const isChecked = (initialIva === 0) ? "checked" : "";
    
    tr.innerHTML = `
        <td><span style="font-size:13px;font-weight:500;">${p.nombre}</span>
            <input type="hidden" name="producto_id[]" value="${p.id}">
            <input type="hidden" name="pct_iva[]" value="${initialIva}" class="pct-iva-${idx}">
        </td>
        <td><input type="number" name="cantidad[]" value="1" min="1" class="form-input" style="width:65px;padding:6px;text-align:center;" oninput="recalc(${idx})"></td>
        <td><input type="number" name="precio_unitario[]" value="${parseFloat(p.precio_venta).toFixed(2)}" min="0" step="0.01" class="form-input" style="width:90px;padding:6px;" oninput="recalc(${idx})"></td>
        <td>
            <div style="display:flex;align-items:center;gap:4px;">
                <input type="number" id="iva-input-${idx}" value="${initialIva}" min="0" max="100" step="0.01" class="form-input" style="width:60px;padding:6px;" oninput="updateIva(${idx}, this.value); recalc(${idx})">
                <label style="font-size:10px;color:var(--text-on-surface-variant);display:flex;align-items:center;gap:2px;cursor:pointer;">
                    <input type="checkbox" onchange="toggleExento(${idx}, this.checked)" ${isChecked}> Exento
                </label>
            </div>
        </td>
        <td id="subtotal-${idx}" style="font-weight:600;text-align:right;">$${parseFloat(p.precio_venta).toFixed(2)}</td>
        <td><button type="button" class="item-remove" onclick="removeItem(${idx})">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
        </button></td>
    `;
    document.getElementById("items-body").appendChild(tr);
    updateTotals();
}

function toggleExento(idx, isExento) {
    const ivaInput = document.getElementById("iva-input-" + idx);
    if (isExento) {
        ivaInput.value = 0;
        ivaInput.readOnly = true;
        ivaInput.style.opacity = "0.5";
    } else {
        ivaInput.readOnly = false;
        ivaInput.style.opacity = "1";
        ivaInput.value = 16;
    }
    updateIva(idx, ivaInput.value);
    recalc(idx);
}

function updateIva(idx, val) {
    document.querySelector(".pct-iva-" + idx).value = val;
}

function recalc(idx) {
    const row   = document.getElementById("item-" + idx);
    if (!row) return;
    const cant  = parseFloat(row.querySelector("input[name=\'cantidad[]\']").value) || 0;
    const precio = parseFloat(row.querySelector("input[name=\'precio_unitario[]\']").value) || 0;
    const subtotal = cant * precio;
    document.getElementById("subtotal-" + idx).textContent = "$" + subtotal.toFixed(2);
    updateTotals();
}

function removeItem(idx) {
    const row = document.getElementById("item-" + idx);
    if (row) row.remove();
    if (!document.querySelectorAll("#items-body tr").length) {
        const tr = document.createElement("tr");
        tr.id = "empty-row";
        tr.innerHTML = `<td colspan="6" style="text-align:center;color:var(--text-on-surface-variant);font-size:13px;padding:20px;">Busca y agrega productos arriba</td>`;
        document.getElementById("items-body").appendChild(tr);
    }
    updateTotals();
}

function updateTotals() {
    let subtotal = 0, iva = 0, exento = 0, base = 0;
    document.querySelectorAll("#items-body tr[id^=item-]").forEach(row => {
        const cant   = parseFloat(row.querySelector("input[name=\'cantidad[]\']").value) || 0;
        const precio = parseFloat(row.querySelector("input[name=\'precio_unitario[]\']").value) || 0;
        const pctIva = parseFloat(row.querySelector("input[min=\'0\'][max=\'100\']").value) || 0;
        
        const grossLine = cant * precio;
        const lineSinIva = grossLine / (1 + pctIva / 100);
        const lineIva = grossLine - lineSinIva;

        if (pctIva === 0) {
            exento += grossLine;
        } else {
            base += lineSinIva;
        }

        subtotal += lineSinIva;
        iva += lineIva;
    });

    const recargo   = parseFloat(document.getElementById("input-recargo").value) || 0;
    const descuento = parseFloat(document.getElementById("input-descuento").value) || 0;
    const total     = (subtotal + iva) + recargo - descuento;

    document.getElementById("summary-subtotal").textContent = "$" + subtotal.toFixed(2);
    document.getElementById("summary-exento").textContent   = "$" + exento.toFixed(2);
    document.getElementById("summary-base").textContent     = "$" + base.toFixed(2);
    document.getElementById("summary-iva").textContent      = "$" + iva.toFixed(2);
    document.getElementById("summary-total").textContent    = "$" + total.toFixed(2);
}

// Inicializar totales
updateTotals();

// Cerrar listas al click fuera
document.addEventListener("click", e => {
    if (!e.target.closest(".autocomplete-wrap")) {
        clienteList.style.display = "none";
        productoList.style.display = "none";
    }
});
</script>';
include APP_PATH . '/views/layout/footer.php'; ?>
