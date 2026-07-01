<?php
$pageTitle    = 'Editar Producto';
$pageSubtitle = htmlspecialchars($producto['nombre']);
$extraCSS = '<style>
.form-card { background: var(--surface-elevated); border-radius: var(--radius-default); padding: 28px 32px; max-width: 800px; }
.form-section-title { font-size: 13px; font-weight: 700; color: var(--text-on-surface-variant); text-transform: uppercase; letter-spacing: 0.5px; margin: 24px 0 16px; padding-bottom: 8px; border-bottom: 1px solid var(--surface-variant); }
.form-section-title:first-child { margin-top: 0; }
.form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 16px; }
.form-row-3 { display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 20px; margin-bottom: 16px; }
.form-row-full { margin-bottom: 16px; }
.form-label { display: block; font-size: 13px; font-weight: 600; color: var(--primary-deep); margin-bottom: 6px; }
.form-label span { color: var(--text-on-surface-variant); font-weight: 400; }
.form-input { width: 100%; padding: 10px 14px; border: 1.5px solid var(--surface-variant); border-radius: var(--radius-default); font-size: 14px; font-family: var(--font-body); background: var(--bg-base); color: var(--text-on-surface); }
.form-input:focus { outline: none; border-color: var(--primary-deep); background: white; }
.form-actions { display: flex; gap: 12px; margin-top: 28px; padding-top: 20px; border-top: 1px solid var(--surface-variant); }
</style>';
include APP_PATH . '/views/layout/sidebar.php';
$v = array_merge($producto, $_POST);
?>

<div style="margin-bottom:16px;">
    <a href="/inventario" style="font-size:13px;color:var(--text-on-surface-variant);text-decoration:none;display:inline-flex;align-items:center;gap:6px;">
        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="15 18 9 12 15 6"/></svg>
        Volver a Inventario
    </a>
</div>

<div class="form-card shadow-ambient">
    <form method="POST" action="/inventario/<?php echo $producto['id']; ?>/editar" enctype="multipart/form-data">
        <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrf_token); ?>">

        <div class="form-section-title">Información del Producto</div>

        <div class="form-row">
            <div>
                <label class="form-label">Nombre del insumo *</label>
                <input type="text" name="nombre" class="form-input" required value="<?php echo htmlspecialchars($v['nombre']); ?>">
            </div>
            <div>
                <label class="form-label">Código / Barras</label>
                <input type="text" name="codigo_barras" class="form-input" value="<?php echo htmlspecialchars($v['codigo_barras'] ?? ''); ?>">
            </div>
        </div>

        <div class="form-row">
            <div>
                <label class="form-label">Categoría</label>
                <select name="categoria_id" class="form-input">
                    <option value="">Sin categoría</option>
                    <?php foreach ($categorias as $cat): ?>
                    <option value="<?php echo $cat['id']; ?>" <?php echo $v['categoria_id'] == $cat['id'] ? 'selected' : ''; ?>><?php echo htmlspecialchars($cat['nombre']); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label class="form-label">Proveedor <a href="/inventario/proveedores" style="float:right;color:var(--primary-deep);font-weight:600;font-size:11px;text-decoration:none;">+ Nuevo</a></label>
                <select name="proveedor_id" class="form-input">
                    <option value="">Sin proveedor</option>
                    <?php foreach ($proveedores as $prov): ?>
                    <option value="<?php echo $prov['id']; ?>" <?php echo $v['proveedor_id'] == $prov['id'] ? 'selected' : ''; ?>><?php echo htmlspecialchars($prov['nombre']); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <div class="form-row-full">
            <label class="form-label">Descripción</label>
            <textarea name="descripcion" class="form-input" rows="2"><?php echo htmlspecialchars($v['descripcion'] ?? ''); ?></textarea>
        </div>

        <div class="form-row-full">
            <label class="form-label">Imagen del producto <span>(opcional)</span></label>
            <?php if (!empty($v['imagen'])): ?>
            <div style="margin-bottom:12px;">
                <img src="<?php echo htmlspecialchars($v['imagen']); ?>" alt="<?php echo htmlspecialchars($v['nombre']); ?>" style="max-width:200px;max-height:150px;border-radius:var(--radius-default);">
            </div>
            <?php endif; ?>
            <input type="file" name="imagen" class="form-input" accept="image/jpeg,image/png,image/webp" placeholder="Seleccionar imagen">
            <span style="font-size:12px;color:var(--text-on-surface-variant);margin-top:6px;display:block;">Formatos permitidos: JPG, PNG, WebP. Máximo 5MB</span>
        </div>

        <div class="form-section-title">Precios</div>

        <div class="form-row-3">
            <div>
                <label class="form-label">Costo de compra ($)</label>
                <input type="number" name="costo_compra" class="form-input" min="0" step="0.01" value="<?php echo htmlspecialchars($v['costo_compra'] ?? ''); ?>" id="costo_compra" oninput="calcPrecio()">
            </div>
            <div>
                <label class="form-label">% IVA</label>
                <div style="display:flex;align-items:center;gap:10px;">
                    <input type="number" name="porcentaje_iva" class="form-input" min="0" step="0.01" value="<?php echo htmlspecialchars($v['porcentaje_iva'] ?? '0'); ?>" id="pct_iva" oninput="calcPrecio()">
                    <label style="font-size:12px;color:var(--text-on-surface-variant);display:flex;align-items:center;gap:4px;cursor:pointer;white-space:nowrap;">
                        <input type="checkbox" id="exento_check" onchange="toggleExento(this.checked)" <?php echo ($v['porcentaje_iva'] == 0) ? 'checked' : ''; ?>> Exento
                    </label>
                </div>
            </div>
            <div>
                <label class="form-label">% Margen</label>
                <input type="number" name="margen_ganancia" class="form-input" min="0" step="0.01" value="<?php echo htmlspecialchars($v['margen_ganancia'] ?? ''); ?>" id="margen" oninput="calcPrecio()">
            </div>
        </div>

        <div class="form-row">
            <div>
                <label class="form-label">Precio base ($)</label>
                <input type="number" name="precio_base" class="form-input" min="0" step="0.01" value="<?php echo htmlspecialchars($v['precio_base'] ?? '0'); ?>" id="precio_base" oninput="calcVenta()">
            </div>
            <div>
                <label class="form-label">Precio de venta ($) *</label>
                <input type="number" name="precio_venta" class="form-input" min="0" step="0.01" required value="<?php echo htmlspecialchars($v['precio_venta']); ?>" id="precio_venta">
            </div>
        </div>

        <div class="form-section-title">Stock</div>

        <div class="form-row">
            <div>
                <label class="form-label">Ubicación del Stock</label>
                <select name="tipo_ubicacion_stock" class="form-input">
                    <option value="oficina" <?php echo ($v['tipo_ubicacion_stock'] ?? 'oficina') == 'oficina' ? 'selected' : ''; ?>>📍 Oficina</option>
                    <option value="proveedor" <?php echo ($v['tipo_ubicacion_stock'] ?? '') == 'proveedor' ? 'selected' : ''; ?>>🏭 Inventario del Proveedor</option>
                </select>
            </div>
            <div></div>
        </div>

        <div class="form-row-3">
            <div>
                <label class="form-label">Stock actual</label>
                <input type="number" name="stock_actual" class="form-input" min="0" value="<?php echo htmlspecialchars($v['stock_actual']); ?>">
            </div>
            <div>
                <label class="form-label">Stock mínimo</label>
                <input type="number" name="stock_minimo" class="form-input" min="0" value="<?php echo htmlspecialchars($v['stock_minimo']); ?>">
            </div>
            <div>
                <label class="form-label">Stock máximo</label>
                <input type="number" name="stock_maximo" class="form-input" min="0" value="<?php echo htmlspecialchars($v['stock_maximo']); ?>">
            </div>
        </div>

        <div class="form-row">
            <div>
                <label class="form-label">Unidad de medida</label>
                <input type="text" name="unidad_medida" class="form-input" value="<?php echo htmlspecialchars($v['unidad_medida'] ?? ''); ?>">
            </div>
            <div>
                <label class="form-label">Ubicación en bodega</label>
                <input type="text" name="ubicacion" class="form-input" value="<?php echo htmlspecialchars($v['ubicacion'] ?? ''); ?>">
            </div>
        </div>

        <div class="form-section-title">Información de Lote</div>
        <div class="form-row">
            <div>
                <label class="form-label">Número de Lote</label>
                <input type="text" name="numero_lote" class="form-input" value="<?php echo htmlspecialchars($v['numero_lote'] ?? ''); ?>">
            </div>
            <div>
                <label class="form-label">Fecha de Vencimiento</label>
                <input type="date" name="fecha_vencimiento" class="form-input" value="<?php echo htmlspecialchars($v['fecha_vencimiento'] ?? ''); ?>">
            </div>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn-primary" style="padding:10px 24px;">Guardar Cambios</button>
            <a href="/inventario" style="padding:10px 20px;border-radius:var(--radius-default);background:var(--surface-container);color:var(--text-on-surface);font-weight:600;text-decoration:none;font-size:14px;">Cancelar</a>
        </div>
    </form>
</div>

<?php $extraJS = '<script>
function calcPrecio() {
    const costo = parseFloat(document.getElementById("costo_compra").value) || 0;
    const margen = parseFloat(document.getElementById("margen").value) || 0;
    const iva = parseFloat(document.getElementById("pct_iva").value) || 0;
    if (costo > 0 && margen > 0) {
        const base = costo * (1 + margen / 100);
        document.getElementById("precio_base").value = base.toFixed(2);
        document.getElementById("precio_venta").value = (base * (1 + iva / 100)).toFixed(2);
    }
}
function calcVenta() {
    const base = parseFloat(document.getElementById("precio_base").value) || 0;
    const iva = parseFloat(document.getElementById("pct_iva").value) || 0;
    if (base > 0) {
        document.getElementById("precio_venta").value = (base * (1 + iva / 100)).toFixed(2);
    }
}
function toggleExento(isExento) {
    const ivaInput = document.getElementById("pct_iva");
    if (isExento) {
        ivaInput.value = 0;
        ivaInput.readOnly = true;
        ivaInput.style.opacity = "0.5";
    } else {
        ivaInput.readOnly = false;
        ivaInput.style.opacity = "1";
        ivaInput.value = 16;
    }
    calcPrecio();
}
</script>';
include APP_PATH . '/views/layout/footer.php'; ?>
