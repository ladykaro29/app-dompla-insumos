<?php
$pageTitle    = 'Factura ' . htmlspecialchars($factura['numero_factura']);
$pageSubtitle = htmlspecialchars($factura['cliente_nombre'] ?? '');
$extraCSS = '<style>
.invoice-paper { background: white; border-radius: var(--radius-default); padding: 40px 48px; max-width: 760px; }
.inv-header { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 32px; }
.inv-logo img { width: 100px; }
.inv-meta { text-align: right; }
.inv-num { font-size: 22px; font-weight: 800; color: var(--primary-deep); font-family: var(--font-display); }
.inv-date { font-size: 13px; color: var(--text-on-surface-variant); margin-top: 4px; }
.inv-parties { display: grid; grid-template-columns: 1fr 1fr; gap: 24px; margin-bottom: 28px; padding: 20px; background: var(--bg-base); border-radius: var(--radius-default); }
.party-label { font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px; color: var(--text-on-surface-variant); margin-bottom: 6px; }
.party-name { font-size: 15px; font-weight: 700; color: var(--primary-deep); }
.party-detail { font-size: 12px; color: var(--text-on-surface-variant); margin-top: 2px; }
.items-tbl { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
.items-tbl th { font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px; color: var(--text-on-surface-variant); padding: 10px 12px; text-align: left; border-bottom: 2px solid var(--surface-variant); }
.items-tbl td { padding: 12px 12px; font-size: 14px; border-bottom: 1px solid var(--surface-variant); }
.totals-box { margin-left: auto; width: 280px; }
.total-row { display: flex; justify-content: space-between; padding: 6px 0; font-size: 14px; color: var(--text-on-surface-variant); }
.total-row.grand { font-size: 20px; font-weight: 800; color: var(--primary-deep); border-top: 2px solid var(--primary-deep); margin-top: 8px; padding-top: 10px; }
.badge { display: inline-block; font-size: 12px; font-weight: 600; padding: 4px 14px; border-radius: 999px; }
.badge-pendiente { background: #fef3c7; color: #92400e; }
.badge-pagada { background: #d1fae5; color: #065f46; }
.badge-anulada { background: #f3f4f6; color: #6b7280; }
</style>';
include APP_PATH . '/views/layout/sidebar.php';
?>

<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;max-width:760px;">
    <a href="/facturacion" style="font-size:13px;color:var(--text-on-surface-variant);text-decoration:none;display:inline-flex;align-items:center;gap:6px;">
        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="15 18 9 12 15 6"/></svg>
        Volver
    </a>
    <div style="display:flex;gap:10px;align-items:center;">
        <span class="badge badge-<?php echo strtolower($factura['estado']); ?>"><?php echo $factura['estado']; ?></span>
        <?php if ($factura['estado'] !== 'Anulada'): ?>
        <button onclick="window.print()" style="padding:8px 16px;background:var(--surface-container);border:none;border-radius:var(--radius-default);font-size:13px;font-weight:600;cursor:pointer;display:inline-flex;align-items:center;gap:6px;">
            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 6 2 18 2 18 9"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect x="6" y="14" width="12" height="8"/></svg>
            Imprimir
        </button>
        <form method="POST" action="/facturacion/<?php echo $factura['id']; ?>/anular" style="display:inline;" onsubmit="return confirm('¿Anular esta factura? Se devolverá el stock.')">
            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrf_token); ?>">
            <button type="submit" style="padding:8px 16px;background:#fee2e2;color:#991b1b;border:none;border-radius:var(--radius-default);font-size:13px;font-weight:600;cursor:pointer;">Anular</button>
        </form>
        <?php endif; ?>
    </div>
</div>

<div class="invoice-paper shadow-ambient">
    <!-- Header -->
    <div class="inv-header">
        <div class="inv-logo">
            <img src="/images/logo.png" alt="Dompla Insumos">
            <div style="font-size:11px;color:var(--text-on-surface-variant);margin-top:6px;">insumos.domplacampo.com</div>
        </div>
        <div class="inv-meta">
            <div class="inv-num"><?php echo htmlspecialchars($factura['numero_factura']); ?></div>
            <div class="inv-date">Fecha: <?php echo date('d/m/Y', strtotime($factura['fecha_factura'])); ?></div>
            <div class="inv-date" style="margin-top:2px;">Método: <?php echo htmlspecialchars($factura['metodo_pago']); ?></div>
        </div>
    </div>

    <!-- Parties -->
    <div class="inv-parties">
        <div>
            <div class="party-label">Emisor</div>
            <div class="party-name">Dompla Campo</div>
            <div class="party-detail">Sistema de Insumos Agrícolas</div>
        </div>
        <div>
            <div class="party-label">Cliente</div>
            <div class="party-name"><?php echo htmlspecialchars($factura['cliente_nombre'] ?? '—'); ?></div>
            <?php if ($factura['ruc_nit']): ?><div class="party-detail">RUC/NIT: <?php echo htmlspecialchars($factura['ruc_nit']); ?></div><?php endif; ?>
            <?php if ($factura['telefono']): ?><div class="party-detail"><?php echo htmlspecialchars($factura['telefono']); ?></div><?php endif; ?>
            <?php if ($factura['cliente_email']): ?><div class="party-detail"><?php echo htmlspecialchars($factura['cliente_email']); ?></div><?php endif; ?>
        </div>
    </div>

    <!-- Items -->
    <table class="items-tbl">
        <thead>
            <tr>
                <th>Descripción</th>
                <th style="text-align:center;">Cant.</th>
                <th style="text-align:right;">Precio Unit.</th>
                <th style="text-align:right;">Subtotal</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($items as $item): ?>
            <tr>
                <td>
                    <span style="font-weight:600;"><?php echo htmlspecialchars($item['producto_nombre'] ?? '—'); ?></span>
                    <?php if ($item['unidad_medida']): ?><span style="font-size:11px;color:var(--text-on-surface-variant);"> / <?php echo htmlspecialchars($item['unidad_medida']); ?></span><?php endif; ?>
                </td>
                <td style="text-align:center;"><?php echo $item['cantidad']; ?></td>
                <td style="text-align:right;">$<?php echo number_format($item['precio_unitario'], 2); ?></td>
                <td style="text-align:right;font-weight:600;">$<?php echo number_format($item['subtotal'], 2); ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>

    <!-- Totals -->
    <div class="totals-box">
        <div class="total-row">
            <span>Subtotal:</span>
            <span>$<?php echo number_format($factura['subtotal'] ?? 0, 2); ?></span>
        </div>
        <div class="total-row">
            <span>IVA:</span>
            <span>$<?php echo number_format($factura['total_iva'] ?? 0, 2); ?></span>
        </div>
        <div class="total-row grand">
            <span>TOTAL:</span>
            <span>$<?php echo number_format($factura['total'], 2); ?></span>
        </div>
    </div>

    <?php if ($factura['observaciones']): ?>
    <div style="margin-top:24px;padding:12px 16px;background:var(--bg-base);border-radius:8px;font-size:13px;color:var(--text-on-surface-variant);">
        <strong>Notas:</strong> <?php echo htmlspecialchars($factura['observaciones']); ?>
    </div>
    <?php endif; ?>
</div>

<?php include APP_PATH . '/views/layout/footer.php'; ?>
