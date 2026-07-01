<?php
$pageTitle    = 'Inventario';
$pageSubtitle = count($productos) . ' productos encontrados';
$extraCSS = '<style>
    .toolbar { 
        display: flex; 
        justify-content: space-between; 
        align-items: center; 
        margin-bottom: 32px; 
        gap: 20px;
        flex-wrap: wrap;
    }

    .search-filter-group {
        display: flex;
        gap: 12px;
        background: rgba(255, 255, 255, 0.5);
        backdrop-filter: blur(8px);
        padding: 8px;
        border-radius: 16px;
        border: 1px solid var(--surface-variant);
        box-shadow: 0 4px 12px rgba(0,0,0,0.03);
    }

    .form-control-premium {
        padding: 10px 16px;
        border: 1px solid transparent;
        border-radius: 12px;
        font-size: 14px;
        background: white;
        color: var(--text-on-surface);
        transition: all 0.2s;
        outline: none;
        min-width: 200px;
    }

    .form-control-premium:focus {
        border-color: var(--primary-container);
        box-shadow: 0 0 0 4px rgba(45, 80, 22, 0.1);
    }

    .table-wrap { 
        background: white; 
        border-radius: 20px; 
        overflow: hidden; 
        border: 1px solid var(--surface-variant);
        box-shadow: 0 12px 32px rgba(0,0,0,0.04);
        animation: slideUp 0.4s ease-out;
    }

    @keyframes slideUp {
        from { transform: translateY(12px); opacity: 0; }
        to { transform: translateY(0); opacity: 1; }
    }

    table { width: 100%; border-collapse: collapse; }
    
    thead th { 
        background: var(--bg-base); 
        font-size: 11px; 
        font-weight: 800; 
        color: var(--text-on-surface-variant); 
        text-transform: uppercase; 
        letter-spacing: 1.5px; 
        padding: 16px 24px; 
        text-align: left; 
        border-bottom: 2px solid var(--surface-variant); 
    }

    tbody td { 
        padding: 20px 24px; 
        font-size: 14.5px; 
        border-bottom: 1px solid var(--surface-variant); 
        vertical-align: middle; 
        transition: background 0.2s;
    }

    tbody tr:last-child td { border-bottom: none; }
    tbody tr:hover td { background: rgba(59, 106, 0, 0.02); }

    .product-meta {
        font-size: 12px;
        color: var(--text-on-surface-variant);
        margin-top: 4px;
        font-family: var(--font-body);
        font-weight: 500;
    }

    .badge-premium { 
        display: inline-flex; 
        align-items: center; 
        gap: 6px;
        font-size: 12px; 
        font-weight: 700; 
        padding: 4px 12px; 
        border-radius: 10px; 
    }

    .badge-ok { background: #ecfdf5; color: #065f46; border: 1px solid #a7f3d0; }
    .badge-critico { background: #fef2f2; color: #991b1b; border: 1px solid #fecaca; }
    .badge-bajo { background: #fffbeb; color: #92400e; border: 1px solid #fde68a; }

    .stock-visualizer {
        width: 100px;
    }

    .stock-bar { 
        height: 6px; 
        border-radius: 10px; 
        background: #f1f5f9; 
        overflow: hidden;
        margin-top: 8px;
    }

    .stock-fill { 
        height: 100%; 
        border-radius: 10px; 
        transition: width 0.6s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .action-group {
        display: flex;
        gap: 8px;
    }

    .btn-icon {
        width: 36px;
        height: 36px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 10px;
        border: 1px solid var(--surface-variant);
        background: white;
        color: var(--text-on-surface-variant);
        transition: all 0.2s;
        text-decoration: none;
    }

    .btn-icon:hover {
        background: var(--primary-deep);
        color: white;
        border-color: var(--primary-deep);
        transform: translateY(-2px);
    }

    .btn-icon.del:hover {
        background: #ef4444;
        border-color: #ef4444;
    }

    .btn-secondary-dark:hover {
        background: var(--primary-container);
        border-color: var(--primary-deep);
        box-shadow: 0 6px 16px rgba(45, 80, 22, 0.15);
        transform: translateY(-2px);
    }

    .btn-secondary-dark:active {
        transform: translateY(0);
    }
</style>';
include APP_PATH . '/views/layout/sidebar.php';
?>

<div class="toolbar">
    <form method="GET" class="search-filter-group">
        <input type="text" name="q" value="<?php echo htmlspecialchars($busqueda); ?>" class="form-control-premium" placeholder="Buscar producto...">
        <select name="categoria" class="form-control-premium" style="min-width: 150px;">
            <option value="">Categorías</option>
            <?php foreach ($categorias as $cat): ?>
            <option value="<?php echo $cat['id']; ?>" <?php echo $categoria_id == $cat['id'] ? 'selected' : ''; ?>><?php echo htmlspecialchars($cat['nombre']); ?></option>
            <?php endforeach; ?>
        </select>
        <select name="proveedor" class="form-control-premium" style="min-width: 150px;">
            <option value="">Casas de Insumo (Proveedores)</option>
            <?php foreach ($proveedores as $prov): ?>
            <option value="<?php echo $prov['id']; ?>" <?php echo $proveedor_id == $prov['id'] ? 'selected' : ''; ?>><?php echo htmlspecialchars($prov['nombre']); ?></option>
            <?php endforeach; ?>
        </select>
        <label style="display:flex;align-items:center;gap:8px;font-size:13px;cursor:pointer;padding: 0 12px; font-weight: 600; color: var(--text-on-surface-variant);">
            <input type="checkbox" name="critico" <?php echo $solo_critico ? 'checked' : ''; ?> style="width: 16px; height: 16px; accent-color: var(--primary-deep);"> Crítico
        </label>
        <button type="submit" class="btn-primary" style="padding:10px 24px; border-radius: 12px;">Filtrar</button>
        <?php if ($busqueda || $categoria_id || $proveedor_id || $solo_critico): ?>
        <a href="/inventario" style="font-size:13px;color:var(--error);text-decoration:none;font-weight:700;padding: 0 8px;">✕ Limpiar</a>
        <?php endif; ?>
    </form>
    
    <div class="toolbar-links">
        <a href="/inventario/categorias" class="btn-secondary-dark" style="text-decoration:none;padding:12px 22px; border-radius: 14px; display:inline-flex;align-items:center;gap:8px;background:white;color:var(--primary-deep);border:2px solid var(--primary-container);box-shadow:0 2px 8px rgba(45,80,22,0.08);transition:all 0.3s cubic-bezier(0.4,0,0.2,1);font-weight:700;">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/></svg>
            Categorías
        </a>
        <a href="/inventario/proveedores" class="btn-secondary-dark" style="text-decoration:none;padding:12px 22px; border-radius: 14px; display:inline-flex;align-items:center;gap:8px;background:white;color:var(--primary-deep);border:2px solid var(--primary-container);box-shadow:0 2px 8px rgba(45,80,22,0.08);transition:all 0.3s cubic-bezier(0.4,0,0.2,1);font-weight:700;">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
            Proveedores
        </a>
        <a href="/inventario/nuevo" class="btn-primary" style="text-decoration:none;padding:10px 24px; border-radius: 12px; display:inline-flex;align-items:center;gap:8px;">
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
            Nuevo Producto
        </a>
    </div>
</div>

<div class="table-wrap">
    <?php if (empty($productos)): ?>
    <div style="text-align:center;padding:80px 40px;color:var(--text-on-surface-variant);">
        <div style="font-size:48px;margin-bottom:16px;opacity:0.3;">📦</div>
        <p style="font-size:18px;font-weight:700;color:var(--primary-deep);margin-bottom:8px;">No se encontraron productos</p>
        <p style="font-size:14px;max-width:300px;margin:0 auto;line-height:1.6;">Intenta ajustar los filtros de búsqueda o agrega un nuevo insumo al catálogo.</p>
    </div>
    <?php else: ?>
    <table>
        <thead>
            <tr>
                <th>Producto / Código</th>
                <th>Categoría</th>
                <th>Precio</th>
                <th>Costo</th>
                <th>Existencias</th>
                <th style="text-align:right;">Acciones</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($productos as $p):
            $stock_pct = $p['stock_maximo'] > 0 ? min(100, ($p['stock_actual'] / $p['stock_maximo']) * 100) : 0;
            $stock_class = $p['stock_actual'] <= 0 ? 'critico' : ($p['stock_actual'] <= $p['stock_minimo'] ? 'bajo' : 'ok');
            $stock_label = $p['stock_actual'] <= 0 ? 'Agotado' : ($p['stock_actual'] <= $p['stock_minimo'] ? 'Crítico' : 'En Stock');
            $stock_color = $stock_class === 'critico' ? '#ef4444' : ($stock_class === 'bajo' ? '#fbbf24' : '#10b981');
        ?>
            <tr>
                <td>
                    <div style="font-weight:700; color: var(--primary-deep); font-size: 15px;"><?php echo htmlspecialchars($p['nombre']); ?></div>
                    <div class="product-meta">
                        <svg xmlns="http://www.w3.org/2000/svg" width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" style="margin-right:2px;"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                        <?php echo htmlspecialchars($p['codigo_barras'] ?: 'SIN-CODIGO'); ?>
                    </div>
                </td>
                <td>
                    <span style="font-size:13px; font-weight: 600; color: var(--text-on-surface-variant); background: var(--bg-base); padding: 4px 10px; border-radius: 8px;">
                        <?php echo htmlspecialchars($p['categoria_nombre'] ?? 'General'); ?>
                    </span>
                </td>
                <td style="font-weight:800;color:var(--primary-deep); font-size: 16px;">
                    $<?php echo number_format($p['precio_venta'], 0, ',', '.'); ?>
                    <?php if ($p['porcentaje_iva'] == 0): ?>
                        <div style="font-size:10px; color: #065f46; background: #ecfdf5; padding: 2px 6px; border-radius: 4px; display: inline-block; margin-top: 4px; border: 1px solid #a7f3d0;">EXENTO</div>
                    <?php endif; ?>
                </td>
                <td style="color:var(--text-on-surface-variant);font-size:13px; font-weight: 500;">
                    <?php echo $p['costo_compra'] ? '$' . number_format($p['costo_compra'], 0, ',', '.') : '—'; ?>
                </td>
                <td>
                    <div style="display:flex;gap:8px;align-items:center;margin-bottom:8px;">
                        <div class="badge-premium badge-<?php echo $stock_class; ?>">
                            <?php echo $p['stock_actual']; ?> <?php echo htmlspecialchars($p['unidad_medida'] ?? 'uds'); ?>
                        </div>
                        <span style="font-size:11px;font-weight:700;padding:4px 10px;border-radius:8px;background:<?php echo ($p['tipo_ubicacion_stock'] ?? 'oficina') == 'oficina' ? '#e0f2fe' : '#fef3c7'; ?>;color:<?php echo ($p['tipo_ubicacion_stock'] ?? 'oficina') == 'oficina' ? '#0369a1' : '#92400e'; ?>;">
                            <?php echo ($p['tipo_ubicacion_stock'] ?? 'oficina') == 'oficina' ? '📍 Oficina' : '🏭 ' . htmlspecialchars($p['proveedor_nombre'] ?? 'Proveedor'); ?>
                        </span>
                    </div>
                    <div class="stock-visualizer">
                        <div class="stock-bar">
                            <div class="stock-fill" style="width:<?php echo $stock_pct; ?>%;background:<?php echo $stock_color; ?>;"></div>
                        </div>
                    </div>
                </td>
                <td>
                    <div class="action-group" style="justify-content: flex-end;">
                        <a href="/inventario/<?php echo $p['id']; ?>/editar" class="btn-icon" title="Editar producto">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                        </a>
                        <form method="POST" action="/inventario/<?php echo $p['id']; ?>/eliminar" style="display:inline;" onsubmit="return confirm('¿Estás seguro de desactivar este producto?')">
                            <input type="hidden" name="csrf_token" value="<?php echo Auth::generateCSRF(); ?>">
                            <button type="submit" class="btn-icon del" title="Desactivar">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/><line x1="10" y1="11" x2="10" y2="17"/><line x1="14" y1="11" x2="14" y2="17"/></svg>
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    <?php endif; ?>
</div>

<?php include APP_PATH . '/views/layout/footer.php'; ?>
