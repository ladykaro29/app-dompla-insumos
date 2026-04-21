<?php
$pageTitle    = 'Facturación';
$pageSubtitle = count($facturas) . ' facturas encontradas';
$extraCSS = '<style>
.table-wrap { background: var(--surface-elevated); border-radius: var(--radius-default); overflow: hidden; }
table { width: 100%; border-collapse: collapse; }
thead th { background: var(--bg-base); font-size: 12px; font-weight: 700; color: var(--text-on-surface-variant); text-transform: uppercase; letter-spacing: 0.5px; padding: 12px 16px; text-align: left; border-bottom: 1px solid var(--surface-variant); }
tbody td { padding: 12px 16px; font-size: 14px; border-bottom: 1px solid var(--surface-variant); vertical-align: middle; }
tbody tr:last-child td { border-bottom: none; }
tbody tr:hover { background: var(--bg-base); }
.badge { display: inline-block; font-size: 11px; font-weight: 600; padding: 3px 10px; border-radius: 999px; }
.badge-pendiente { background: #fef3c7; color: #92400e; }
.badge-pagada { background: #d1fae5; color: #065f46; }
.badge-anulada { background: #f3f4f6; color: #6b7280; text-decoration: line-through; }
.search-bar { display: flex; gap: 12px; margin-bottom: 20px; align-items: center; flex-wrap: wrap; }
.search-bar input, .search-bar select { padding: 9px 14px; border: 1px solid var(--surface-variant); border-radius: var(--radius-default); font-size: 14px; background: var(--surface-elevated); }
</style>';
include APP_PATH . '/views/layout/sidebar.php';
?>

<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;">
    <form method="GET" class="search-bar" style="margin:0;">
        <input type="text" name="q" value="<?php echo htmlspecialchars($busqueda); ?>" placeholder="Buscar N° factura o cliente...">
        <select name="estado">
            <option value="">Todos</option>
            <option value="Pendiente" <?php echo $estado === 'Pendiente' ? 'selected' : ''; ?>>Pendientes</option>
            <option value="Pagada" <?php echo $estado === 'Pagada' ? 'selected' : ''; ?>>Pagadas</option>
            <option value="Anulada" <?php echo $estado === 'Anulada' ? 'selected' : ''; ?>>Anuladas</option>
        </select>
        <button type="submit" class="btn-primary" style="padding:9px 18px;font-size:14px;">Filtrar</button>
        <?php if ($busqueda || $estado): ?>
        <a href="/facturacion" style="font-size:13px;color:var(--text-on-surface-variant);text-decoration:none;">Limpiar</a>
        <?php endif; ?>
    </form>
    <a href="/facturacion/nueva" class="btn-primary" style="text-decoration:none;padding:10px 20px;font-size:14px;display:inline-flex;align-items:center;gap:8px;">
        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
        Nueva Venta
    </a>
</div>

<div class="table-wrap shadow-ambient">
    <?php if (empty($facturas)): ?>
    <div style="text-align:center;padding:60px 20px;color:var(--text-on-surface-variant);">
        <p style="font-size:15px;font-weight:600;margin-bottom:8px;">No hay facturas</p>
        <p style="font-size:13px;">Crea la primera venta con "Nueva Venta".</p>
    </div>
    <?php else: ?>
    <table>
        <thead>
            <tr>
                <th>N° Factura</th>
                <th>Cliente</th>
                <th>Fecha</th>
                <th>Método pago</th>
                <th>Total</th>
                <th>Estado</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($facturas as $f): ?>
            <tr>
                <td><span style="font-family:monospace;font-weight:700;color:var(--primary-deep);"><?php echo htmlspecialchars($f['numero_factura']); ?></span></td>
                <td style="font-weight:500;"><?php echo htmlspecialchars($f['cliente_nombre'] ?? '—'); ?></td>
                <td style="color:var(--text-on-surface-variant);font-size:13px;"><?php echo date('d/m/Y', strtotime($f['fecha_factura'])); ?></td>
                <td style="font-size:13px;"><?php echo htmlspecialchars($f['metodo_pago']); ?></td>
                <td style="font-weight:700;">$<?php echo number_format($f['total'], 2); ?></td>
                <td><span class="badge badge-<?php echo strtolower($f['estado']); ?>"><?php echo $f['estado']; ?></span></td>
                <td>
                    <a href="/facturacion/<?php echo $f['id']; ?>" style="font-size:12px;font-weight:600;color:var(--primary-deep);text-decoration:none;padding:5px 10px;background:var(--surface-container);border-radius:6px;">Ver</a>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    <?php endif; ?>
</div>

<?php include APP_PATH . '/views/layout/footer.php'; ?>
