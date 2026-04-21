<?php
$pageTitle    = htmlspecialchars($cliente['nombre_completo']);
$pageSubtitle = 'Perfil del cliente';
$extraCSS = '<style>
.info-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 24px; margin-bottom: 24px; }
.info-card { background: var(--surface-elevated); border-radius: var(--radius-default); padding: 24px; }
.info-row { display: flex; justify-content: space-between; padding: 8px 0; font-size: 13px; border-bottom: 1px solid var(--surface-variant); }
.info-row:last-child { border-bottom: none; }
.info-label { color: var(--text-on-surface-variant); font-weight: 600; }
.info-value { font-weight: 500; text-align: right; max-width: 55%; }
.badge { display: inline-block; font-size: 11px; font-weight: 600; padding: 3px 10px; border-radius: 999px; }
.badge-activo { background: #d1fae5; color: #065f46; }
.badge-inactivo { background: #fee2e2; color: #991b1b; }
.badge-suspendido { background: #fef3c7; color: #92400e; }
.badge-mayorista { background: #dbeafe; color: #1e40af; }
.badge-minorista { background: #f3e8ff; color: #6b21a8; }
.badge-distribuidor { background: #fce7f3; color: #9d174d; }
.badge-pendiente { background: #fef3c7; color: #92400e; }
.badge-pagada { background: #d1fae5; color: #065f46; }
.badge-anulada { background: #f3f4f6; color: #6b7280; }
.table-wrap { background: var(--surface-elevated); border-radius: var(--radius-default); overflow: hidden; }
table { width: 100%; border-collapse: collapse; }
thead th { background: var(--bg-base); font-size: 11px; font-weight: 700; color: var(--text-on-surface-variant); text-transform: uppercase; letter-spacing: 0.5px; padding: 10px 16px; text-align: left; border-bottom: 1px solid var(--surface-variant); }
tbody td { padding: 12px 16px; font-size: 13px; border-bottom: 1px solid var(--surface-variant); }
tbody tr:last-child td { border-bottom: none; }
</style>';
include APP_PATH . '/views/layout/sidebar.php';
?>

<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;">
    <a href="/clientes" style="font-size:13px;color:var(--text-on-surface-variant);text-decoration:none;display:inline-flex;align-items:center;gap:6px;">
        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="15 18 9 12 15 6"/></svg>
        Volver a Clientes
    </a>
    <a href="/clientes/<?php echo $cliente['id']; ?>/editar" class="btn-primary" style="text-decoration:none;padding:9px 18px;font-size:13px;">Editar</a>
</div>

<div class="info-grid">
    <div class="info-card shadow-ambient">
        <h3 style="margin-bottom:16px;font-size:15px;">Información Personal</h3>
        <div class="info-row"><span class="info-label">Nombre</span><span class="info-value"><?php echo htmlspecialchars($cliente['nombre_completo']); ?></span></div>
        <div class="info-row"><span class="info-label">RUC/NIT</span><span class="info-value"><?php echo htmlspecialchars($cliente['ruc_nit'] ?? '—'); ?></span></div>
        <div class="info-row"><span class="info-label">Email</span><span class="info-value"><?php echo htmlspecialchars($cliente['email'] ?? '—'); ?></span></div>
        <div class="info-row"><span class="info-label">Teléfono</span><span class="info-value"><?php echo htmlspecialchars($cliente['telefono'] ?? '—'); ?></span></div>
        <div class="info-row"><span class="info-label">Tel. Alternativo</span><span class="info-value"><?php echo htmlspecialchars($cliente['telefono_alternativo'] ?? '—'); ?></span></div>
        <div class="info-row"><span class="info-label">Ciudad</span><span class="info-value"><?php echo htmlspecialchars($cliente['ciudad'] ?? '—'); ?></span></div>
        <div class="info-row"><span class="info-label">Dirección</span><span class="info-value"><?php echo htmlspecialchars($cliente['direccion'] ?? '—'); ?></span></div>
    </div>
    <div class="info-card shadow-ambient">
        <h3 style="margin-bottom:16px;font-size:15px;">Condiciones Comerciales</h3>
        <div class="info-row">
            <span class="info-label">Tipo</span>
            <span class="info-value"><span class="badge badge-<?php echo strtolower($cliente['tipo_cliente']); ?>"><?php echo $cliente['tipo_cliente']; ?></span></span>
        </div>
        <div class="info-row">
            <span class="info-label">Estado</span>
            <span class="info-value"><span class="badge badge-<?php echo strtolower($cliente['estado']); ?>"><?php echo $cliente['estado']; ?></span></span>
        </div>
        <div class="info-row"><span class="info-label">Límite crédito</span><span class="info-value" style="font-weight:700;color:var(--primary-deep);">$<?php echo number_format($cliente['limite_credito'] ?? 0, 2); ?></span></div>
        <div class="info-row"><span class="info-label">Última compra</span><span class="info-value"><?php echo $cliente['ultima_compra'] ? date('d/m/Y', strtotime($cliente['ultima_compra'])) : '—'; ?></span></div>
        <div class="info-row"><span class="info-label">Cliente desde</span><span class="info-value"><?php echo date('d/m/Y', strtotime($cliente['fecha_creacion'])); ?></span></div>
        <div style="margin-top:16px;">
            <a href="/facturacion/nueva" style="display:block;text-align:center;padding:10px;background:var(--primary-container);color:white;border-radius:var(--radius-default);font-weight:700;font-size:13px;text-decoration:none;">
                + Nueva Venta a este Cliente
            </a>
        </div>
    </div>
</div>

<!-- Historial de facturas -->
<div class="table-wrap shadow-ambient">
    <div style="padding:16px 20px 12px;border-bottom:1px solid var(--surface-variant);display:flex;justify-content:space-between;align-items:center;">
        <h3 style="font-size:14px;font-weight:700;">Historial de Facturas</h3>
    </div>
    <?php if (empty($facturas)): ?>
    <div style="padding:32px;text-align:center;color:var(--text-on-surface-variant);font-size:13px;">Sin facturas registradas</div>
    <?php else: ?>
    <table>
        <thead>
            <tr><th>N° Factura</th><th>Fecha</th><th>Método</th><th>Total</th><th>Estado</th><th></th></tr>
        </thead>
        <tbody>
        <?php foreach ($facturas as $f): ?>
            <tr>
                <td><span style="font-family:monospace;font-weight:700;color:var(--primary-deep);"><?php echo htmlspecialchars($f['numero_factura']); ?></span></td>
                <td><?php echo date('d/m/Y', strtotime($f['fecha_factura'])); ?></td>
                <td><?php echo htmlspecialchars($f['metodo_pago']); ?></td>
                <td style="font-weight:700;">$<?php echo number_format($f['total'], 2); ?></td>
                <td><span class="badge badge-<?php echo strtolower($f['estado']); ?>"><?php echo $f['estado']; ?></span></td>
                <td><a href="/facturacion/<?php echo $f['id']; ?>" style="font-size:12px;color:var(--primary-deep);text-decoration:none;font-weight:600;">Ver</a></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    <?php endif; ?>
</div>

<?php include APP_PATH . '/views/layout/footer.php'; ?>
