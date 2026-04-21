<?php
$pageTitle    = htmlspecialchars($producto['nombre']);
$pageSubtitle = 'Detalles completos del insumo';
$extraCSS = '<style>
.ficha-container {
    max-width: 900px;
    margin: 0 auto;
}

.ficha-header {
    display: grid;
    grid-template-columns: 300px 1fr;
    gap: 40px;
    margin-bottom: 48px;
    background: white;
    padding: 32px;
    border-radius: 20px;
    border: 1px solid var(--surface-variant);
}

.ficha-image-box {
    background: linear-gradient(135deg, var(--bg-base), var(--primary-container));
    border-radius: 16px;
    display: flex;
    align-items: center;
    justify-content: center;
    min-height: 300px;
    overflow: hidden;
}

.ficha-image-box img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.ficha-image-box svg {
    width: 80px;
    height: 80px;
    opacity: 0.2;
}

.ficha-title-section h1 {
    font-size: 28px;
    font-weight: 800;
    color: var(--primary-deep);
    margin-bottom: 8px;
}

.ficha-title-section .category {
    display: inline-block;
    font-size: 12px;
    text-transform: uppercase;
    letter-spacing: 1px;
    font-weight: 700;
    color: var(--text-on-surface-variant);
    background: var(--bg-base);
    padding: 6px 12px;
    border-radius: 8px;
    margin-bottom: 24px;
}

.ficha-title-section .code {
    font-size: 13px;
    color: var(--text-on-surface-variant);
    font-weight: 600;
    margin-bottom: 32px;
    display: block;
    font-family: monospace;
}

.price-section {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 24px;
    margin-bottom: 24px;
    padding-bottom: 24px;
    border-bottom: 2px solid var(--surface-variant);
}

.price-item h3 {
    font-size: 11px;
    text-transform: uppercase;
    letter-spacing: 1px;
    font-weight: 700;
    color: var(--text-on-surface-variant);
    margin-bottom: 8px;
}

.price-item .value {
    font-size: 28px;
    font-weight: 800;
    color: var(--primary-deep);
}

.stock-section {
    display: grid;
    grid-template-columns: 1fr 1fr 1fr;
    gap: 16px;
    margin-bottom: 32px;
}

.stock-item {
    background: var(--bg-base);
    padding: 16px;
    border-radius: 12px;
}

.stock-item h4 {
    font-size: 11px;
    text-transform: uppercase;
    letter-spacing: 1px;
    font-weight: 700;
    color: var(--text-on-surface-variant);
    margin-bottom: 6px;
}

.stock-item .number {
    font-size: 22px;
    font-weight: 800;
    color: var(--primary-deep);
}

.ficha-section {
    background: white;
    padding: 32px;
    border-radius: 20px;
    border: 1px solid var(--surface-variant);
    margin-bottom: 24px;
}

.ficha-section h2 {
    font-size: 16px;
    font-weight: 800;
    color: var(--primary-deep);
    margin-bottom: 24px;
    padding-bottom: 16px;
    border-bottom: 2px solid var(--surface-variant);
    text-transform: uppercase;
    letter-spacing: 1px;
}

.info-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 24px;
    margin-bottom: 16px;
}

.info-grid.full {
    grid-template-columns: 1fr;
}

.info-item {
    display: flex;
    flex-direction: column;
}

.info-item label {
    font-size: 12px;
    text-transform: uppercase;
    letter-spacing: 1px;
    font-weight: 700;
    color: var(--text-on-surface-variant);
    margin-bottom: 8px;
}

.info-item .value {
    font-size: 15px;
    font-weight: 600;
    color: var(--text-on-surface);
    line-height: 1.6;
}

.badge-location {
    display: inline-block;
    padding: 6px 12px;
    border-radius: 10px;
    font-size: 13px;
    font-weight: 700;
    margin-top: 4px;
}

.badge-location.oficina {
    background: #e0f2fe;
    color: #0369a1;
}

.badge-location.proveedor {
    background: #fef3c7;
    color: #92400e;
}

.ficha-actions {
    display: flex;
    gap: 16px;
    margin-top: 32px;
    padding-top: 24px;
    border-top: 2px solid var(--surface-variant);
}

.ficha-actions a {
    padding: 14px 32px;
    border-radius: 14px;
    text-decoration: none;
    font-weight: 700;
    font-size: 15px;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    display: inline-flex;
    align-items: center;
    gap: 10px;
    border: 2px solid transparent;
}

.ficha-actions .btn-edit {
    background: var(--primary-deep);
    color: white;
    box-shadow: 0 4px 12px rgba(45, 80, 22, 0.2);
    flex: 1;
    justify-content: center;
}

.ficha-actions .btn-edit:hover {
    transform: translateY(-4px);
    box-shadow: 0 12px 24px rgba(45, 80, 22, 0.3);
    background: #2d5016;
}

.ficha-actions .btn-edit:active {
    transform: translateY(-2px);
}

.ficha-actions .btn-back {
    background: white;
    color: var(--primary-deep);
    border: 2px solid var(--primary-deep);
    flex: 1;
    justify-content: center;
}

.ficha-actions .btn-back:hover {
    background: var(--primary-container);
    box-shadow: 0 4px 12px rgba(45, 80, 22, 0.1);
}
</style>';
include APP_PATH . '/views/layout/sidebar.php';
?>

<div class="ficha-container">
    <div style="margin-bottom:24px;">
        <a href="/inventario/catalogo" style="font-size:13px;color:var(--text-on-surface-variant);text-decoration:none;display:inline-flex;align-items:center;gap:6px;">
            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="15 18 9 12 15 6"/></svg>
            Volver al Catálogo
        </a>
    </div>

    <div class="ficha-header">
        <div class="ficha-image-box">
            <?php if (!empty($producto['imagen'])): ?>
            <img src="<?php echo htmlspecialchars($producto['imagen']); ?>" alt="<?php echo htmlspecialchars($producto['nombre']); ?>">
            <?php else: ?>
            <svg xmlns="http://www.w3.org/2000/svg" width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M7 11V7a5 5 0 0 1 10 0v4"/><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/></svg>
            <?php endif; ?>
        </div>

        <div class="ficha-title-section">
            <div class="category"><?php echo htmlspecialchars($producto['categoria_nombre'] ?? 'General'); ?></div>
            <h1><?php echo htmlspecialchars($producto['nombre']); ?></h1>
            <span class="code">Código: <?php echo htmlspecialchars($producto['codigo_barras'] ?: 'SIN-CODIGO'); ?></span>

            <?php if (!empty($producto['descripcion'])): ?>
            <p style="color: var(--text-on-surface); font-size: 15px; line-height: 1.8; margin-bottom: 24px;">
                <?php echo htmlspecialchars($producto['descripcion']); ?>
            </p>
            <?php endif; ?>

            <div class="price-section">
                <div class="price-item">
                    <h3>Precio de Venta</h3>
                    <div class="value">$<?php echo number_format($producto['precio_venta'], 0, ',', '.'); ?></div>
                </div>
                <div class="price-item">
                    <h3>Costo de Compra</h3>
                    <div class="value"><?php echo $producto['costo_compra'] ? '$' . number_format($producto['costo_compra'], 0, ',', '.') : '—'; ?></div>
                </div>
            </div>

            <div class="stock-section">
                <div class="stock-item">
                    <h4>Stock Actual</h4>
                    <div class="number"><?php echo $producto['stock_actual']; ?></div>
                    <span style="font-size:12px;color:var(--text-on-surface-variant);"><?php echo htmlspecialchars($producto['unidad_medida'] ?? 'uds'); ?></span>
                </div>
                <div class="stock-item">
                    <h4>Mínimo</h4>
                    <div class="number"><?php echo $producto['stock_minimo']; ?></div>
                </div>
                <div class="stock-item">
                    <h4>Máximo</h4>
                    <div class="number"><?php echo $producto['stock_maximo']; ?></div>
                </div>
            </div>
        </div>
    </div>

    <div class="ficha-section">
        <h2>Información Técnica</h2>
        <div class="info-grid">
            <div class="info-item">
                <label>Precio Base (sin IVA)</label>
                <div class="value">$<?php echo number_format($producto['precio_base'] ?? 0, 2, ',', '.'); ?></div>
            </div>
            <div class="info-item">
                <label>Porcentaje IVA</label>
                <div class="value"><?php echo number_format($producto['porcentaje_iva'] ?? 0, 2); ?>%</div>
            </div>
            <div class="info-item">
                <label>Margen de Ganancia</label>
                <div class="value"><?php echo $producto['margen_ganancia'] ? number_format($producto['margen_ganancia'], 2) . '%' : '—'; ?></div>
            </div>
            <div class="info-item">
                <label>Unidad de Medida</label>
                <div class="value"><?php echo htmlspecialchars($producto['unidad_medida'] ?? 'N/A'); ?></div>
            </div>
        </div>
    </div>

    <div class="ficha-section">
        <h2>Gestión de Inventario</h2>
        <div class="info-grid">
            <div class="info-item">
                <label>Ubicación del Stock</label>
                <span class="badge-location <?php echo ($producto['tipo_ubicacion_stock'] ?? 'oficina'); ?>">
                    <?php echo ($producto['tipo_ubicacion_stock'] ?? 'oficina') == 'oficina' ? '📍 Oficina' : '🏭 Inventario del Proveedor'; ?>
                </span>
            </div>
            <div class="info-item">
                <label>Ubicación en Bodega</label>
                <div class="value"><?php echo htmlspecialchars($producto['ubicacion'] ?? '—'); ?></div>
            </div>
            <div class="info-item">
                <label>Proveedor</label>
                <div class="value"><?php echo htmlspecialchars($producto['proveedor_nombre'] ?? '—'); ?></div>
            </div>
            <div class="info-item">
                <label>Número de Lote</label>
                <div class="value"><?php echo htmlspecialchars($producto['numero_lote'] ?? '—'); ?></div>
            </div>
        </div>
    </div>

    <div class="ficha-section">
        <div class="ficha-actions">
            <a href="/inventario/<?php echo $producto['id']; ?>/editar" class="btn-edit">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                Editar Producto
            </a>
            <a href="/inventario" class="btn-back">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="15 18 9 12 15 6"/></svg>
                Ir al Inventario
            </a>
        </div>
    </div>
</div>

<?php include APP_PATH . '/views/layout/footer.php'; ?>
