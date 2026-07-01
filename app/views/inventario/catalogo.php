<?php
$pageTitle    = 'Catálogo de Insumos';
$pageSubtitle = 'Visualización rápida de productos';
$extraCSS = '<style>
    .catalog-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
        gap: 24px;
        margin-top: 24px;
    }

    .product-card {
        background: white;
        border-radius: 24px;
        overflow: hidden;
        border: 1px solid var(--surface-variant);
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        display: flex;
        flex-direction: column;
        position: relative;
    }

    .product-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 20px 40px rgba(23, 57, 1, 0.12);
        border-color: var(--primary-container);
    }

    .product-image-placeholder {
        height: 180px;
        background: linear-gradient(135deg, var(--bg-base), var(--primary-container));
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 48px;
        color: rgba(45, 80, 22, 0.2);
    }

    .product-content {
        padding: 24px;
        flex-grow: 1;
        display: flex;
        flex-direction: column;
    }

    .product-category {
        font-size: 11px;
        text-transform: uppercase;
        letter-spacing: 1.2px;
        font-weight: 800;
        color: var(--text-on-surface-variant);
        margin-bottom: 8px;
        display: block;
    }

    .product-title {
        font-size: 18px;
        font-weight: 800;
        color: var(--primary-deep);
        margin-bottom: 12px;
        line-height: 1.3;
    }

    .product-price {
        font-size: 24px;
        font-weight: 800;
        color: var(--primary-deep);
        margin-bottom: 16px;
        display: flex;
        align-items: baseline;
        gap: 4px;
    }

    .product-price span {
        font-size: 14px;
        font-weight: 600;
        color: var(--text-on-surface-variant);
    }

    .product-info-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-top: auto;
        padding-top: 16px;
        border-top: 1px solid var(--surface-variant);
    }

    .stock-badge-pill {
        padding: 4px 12px;
        border-radius: 12px;
        font-size: 12px;
        font-weight: 700;
    }

    .stock-ok { background: #ecfdf5; color: #065f46; }
    .stock-low { background: #fffbeb; color: #92400e; }
    .stock-out { background: #fef2f2; color: #991b1b; }

    .unit-tag {
        font-size: 12px;
        font-weight: 600;
        color: var(--text-on-surface-variant);
        background: var(--bg-base);
        padding: 4px 10px;
        border-radius: 8px;
    }

    .product-actions {
        display: flex;
        gap: 10px;
    }

    .product-actions a {
        padding: 8px 14px;
        border-radius: 10px;
        text-decoration: none;
        font-size: 12px;
        font-weight: 700;
        transition: all 0.2s;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        border: 1.5px solid transparent;
    }

    .product-actions .btn-view {
        background: var(--primary-container);
        color: var(--primary-deep);
        border-color: var(--primary-deep);
    }

    .product-actions .btn-view:hover {
        background: var(--primary-deep);
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(45, 80, 22, 0.2);
    }

    .product-actions .btn-edit {
        background: white;
        color: var(--primary-deep);
        border-color: var(--surface-variant);
    }

    .product-actions .btn-edit:hover {
        background: var(--primary-deep);
        color: white;
        border-color: var(--primary-deep);
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(45, 80, 22, 0.15);
    }

    .view-toggle {
        display: flex;
        background: var(--bg-base);
        padding: 4px;
        border-radius: 12px;
        gap: 4px;
    }

    .toggle-btn {
        padding: 8px 16px;
        border-radius: 10px;
        text-decoration: none;
        font-size: 13px;
        font-weight: 700;
        color: var(--text-on-surface-variant);
        transition: all 0.2s;
    }

    .toggle-btn.active {
        background: white;
        color: var(--primary-deep);
        box-shadow: 0 2px 8px rgba(0,0,0,0.05);
    }

    .product-code {
        position: absolute;
        top: 12px;
        right: 12px;
        background: rgba(255, 255, 255, 0.9);
        backdrop-filter: blur(4px);
        padding: 4px 10px;
        border-radius: 8px;
        font-size: 10px;
        font-weight: 800;
        font-family: monospace;
        color: var(--primary-deep);
        border: 1px solid var(--surface-variant);
    }

    .btn-secondary {
        padding: 12px 22px;
        border-radius: 14px;
        text-decoration: none;
        font-weight: 700;
        font-size: 14px;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: white;
        color: var(--primary-deep);
        border: 2px solid var(--primary-container);
        box-shadow: 0 2px 8px rgba(45, 80, 22, 0.08);
    }

    .btn-secondary:hover {
        background: var(--primary-container);
        border-color: var(--primary-deep);
        box-shadow: 0 6px 16px rgba(45, 80, 22, 0.15);
        transform: translateY(-2px);
    }

    .btn-secondary:active {
        transform: translateY(0);
    }
</style>';
include APP_PATH . '/views/layout/sidebar.php';
?>

<div class="toolbar" style="display: flex; flex-wrap: wrap; gap: 16px; justify-content: space-between; align-items: center; margin-bottom: 24px; background: white; padding: 16px; border-radius: 20px; box-shadow: 0 4px 20px rgba(0,0,0,0.03); border: 1px solid var(--surface-variant);">
    <div style="display:flex; flex-wrap: wrap; gap: 16px; align-items:center; flex: 1;">
        <div class="view-toggle">
            <a href="/inventario" class="toggle-btn">Lista</a>
            <a href="/inventario/catalogo" class="toggle-btn active">Cuadrícula</a>
        </div>
        <form method="GET" class="search-filter-group" style="margin-bottom:0; display: flex; flex-wrap: wrap; gap: 12px; align-items: center;">
            <input type="text" name="q" value="<?php echo htmlspecialchars($busqueda ?? ''); ?>" class="form-control-premium" placeholder="Buscar en catálogo..." style="min-width: 200px;">
            <select name="categoria" class="form-control-premium" style="min-width: 150px;">
                <option value="">Categorías</option>
                <?php foreach ($categorias as $cat): ?>
                <option value="<?php echo $cat['id']; ?>" <?php echo ($categoria_id ?? 0) == $cat['id'] ? 'selected' : ''; ?>><?php echo htmlspecialchars($cat['nombre']); ?></option>
                <?php endforeach; ?>
            </select>
            <select name="proveedor" class="form-control-premium" style="min-width: 150px;">
                <option value="">Casas de Insumo (Proveedores)</option>
                <?php foreach ($proveedores as $prov): ?>
                <option value="<?php echo $prov['id']; ?>" <?php echo ($proveedor_id ?? 0) == $prov['id'] ? 'selected' : ''; ?>><?php echo htmlspecialchars($prov['nombre']); ?></option>
                <?php endforeach; ?>
            </select>
            <button type="submit" class="btn-primary" style="padding:10px 24px; border-radius: 12px;">Filtrar</button>
            <?php if (!empty($busqueda) || !empty($categoria_id) || !empty($proveedor_id)): ?>
            <a href="/inventario/catalogo" style="font-size:13px;color:var(--error);text-decoration:none;font-weight:700;padding: 0 8px;">✕ Limpiar</a>
            <?php endif; ?>
        </form>
    </div>
    
    <div class="toolbar-links" style="display: flex; gap: 12px; flex-wrap: wrap;">
        <a href="/inventario/categorias" class="btn-secondary">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/></svg>
            Categorías
        </a>
        <a href="/inventario/proveedores" class="btn-secondary">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
            Proveedores
        </a>
        <a href="/inventario/nuevo" class="btn-primary" style="text-decoration:none;padding:10px 24px; border-radius: 12px; display:inline-flex;align-items:center;gap:8px;">
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
            Nuevo Producto
        </a>
    </div>
</div>

<div class="catalog-grid">
    <?php if (empty($productos)): ?>
    <div style="grid-column: 1 / -1; text-align:center; padding: 100px 40px; background: white; border-radius: 24px; border: 1px dashed var(--surface-variant);">
        <div style="font-size: 64px; margin-bottom: 24px; opacity: 0.3;">🌾</div>
        <h2 style="color: var(--primary-deep); font-weight: 800; margin-bottom: 12px;">Catálogo Vacío</h2>
        <p style="color: var(--text-on-surface-variant); max-width: 400px; margin: 0 auto;">No se encontraron productos con los criterios actuales. Intenta cambiar los filtros o busca otro insumo.</p>
    </div>
    <?php else: ?>
        <?php foreach ($productos as $p): 
            $stock_class = $p['stock_actual'] <= 0 ? 'stock-out' : ($p['stock_actual'] <= $p['stock_minimo'] ? 'stock-low' : 'stock-ok');
            $stock_label = $p['stock_actual'] <= 0 ? 'Agotado' : ($p['stock_actual'] <= $p['stock_minimo'] ? 'Existencia Crítica' : 'Disponible');
        ?>
        <div class="product-card">
            <?php if ($p['codigo_barras']): ?>
            <div class="product-code"><?php echo htmlspecialchars($p['codigo_barras']); ?></div>
            <?php endif; ?>
            
            <div class="product-image-placeholder">
                <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
            </div>
            
            <div class="product-content">
                <span class="product-category"><?php echo htmlspecialchars($p['categoria_nombre'] ?? 'General'); ?></span>
                <h3 class="product-title"><?php echo htmlspecialchars($p['nombre']); ?></h3>
                
                <div class="product-price">
                    $<?php echo number_format($p['precio_venta'], 0, ',', '.'); ?>
                    <span>/ <?php echo htmlspecialchars($p['unidad_medida'] ?? 'ud'); ?></span>
                </div>
                
                <div class="product-info-row">
                    <span class="stock-badge-pill <?php echo $stock_class; ?>">
                        <?php echo $p['stock_actual']; ?> en stock
                    </span>
                    <div class="product-actions">
                        <a href="/inventario/<?php echo $p['id']; ?>/ficha" class="btn-view" title="Ver ficha completa">
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                            Ver
                        </a>
                        <a href="/inventario/<?php echo $p['id']; ?>/editar" class="btn-edit" title="Editar producto">
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                            Editar
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<?php include APP_PATH . '/views/layout/footer.php'; ?>
