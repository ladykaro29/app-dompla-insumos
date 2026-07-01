<?php
$pageTitle    = 'Factura ' . htmlspecialchars($factura['numero_factura']);
$pageSubtitle = htmlspecialchars($factura['cliente_nombre'] ?? '');
$extraCSS = '<style>
    @media print {
        .no-print { display: none !important; }
        body { background: white !important; padding: 0 !important; }
        .invoice-paper { box-shadow: none !important; border: none !important; width: 100% !important; max-width: none !important; padding: 0 !important; }
    }
    .invoice-paper { background: white; border: 1px solid #ddd; border-radius: 4px; padding: 40px; max-width: 800px; margin: 0 auto; font-family: "Inter", sans-serif; }
    .inv-header { display: grid; grid-template-columns: 1fr 1fr; gap: 40px; margin-bottom: 30px; }
    .company-info .name { font-size: 24px; font-weight: 900; color: #1a4301; margin-bottom: 4px; letter-spacing: -0.5px; }
    .company-info .rif { font-size: 14px; font-weight: 700; color: #333; margin-bottom: 8px; }
    .company-info .desc { font-size: 11px; line-height: 1.4; color: #666; margin-bottom: 12px; }
    .company-info .addr { font-size: 10px; color: #888; border-top: 1px solid #eee; padding-top: 8px; }
    
    .inv-meta { text-align: right; border-left: 1px solid #eee; padding-left: 20px; }
    .meta-box { display: inline-block; text-align: left; }
    .meta-row { display: flex; justify-content: space-between; gap: 20px; margin-bottom: 4px; border-bottom: 1px dashed #eee; padding-bottom: 4px; }
    .meta-label { font-size: 11px; font-weight: 700; text-transform: uppercase; color: #888; }
    .meta-val { font-size: 14px; font-weight: 700; color: #333; }
    .meta-val.highlight { color: #d32f2f; }

    .inv-parties { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 25px; padding: 15px; background: #fcfcfc; border: 1px solid #f0f0f0; border-radius: 8px; }
    .party-label { font-size: 10px; font-weight: 800; text-transform: uppercase; color: #aaa; margin-bottom: 5px; }
    .party-name { font-size: 15px; font-weight: 700; color: #222; }
    .party-detail { font-size: 12px; color: #555; margin-top: 3px; }

    .items-tbl { width: 100%; border-collapse: collapse; margin-bottom: 30px; }
    .items-tbl th { background: #f8f9fa; font-size: 10px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.5px; color: #666; padding: 12px 10px; text-align: left; border-top: 2px solid #333; border-bottom: 1px solid #ddd; }
    .items-tbl td { padding: 12px 10px; font-size: 13px; border-bottom: 1px solid #eee; color: #333; }
    
    .summary-grid { display: grid; grid-template-columns: 1fr 300px; gap: 40px; }
    .totals-box { border: 1px solid #eee; border-radius: 8px; overflow: hidden; }
    .total-row { display: flex; justify-content: space-between; padding: 10px 15px; font-size: 13px; border-bottom: 1px solid #f5f5f5; }
    .total-row:last-child { border-bottom: none; }
    .total-row .label { font-weight: 600; color: #777; }
    .total-row .val { font-weight: 700; color: #222; }
    .total-row.grand { background: #1a4301; color: white; padding: 15px; }
    .total-row.grand .label { color: rgba(255,255,255,0.8); font-size: 14px; }
    .total-row.grand .val { color: white; font-size: 22px; font-weight: 900; }

    .badge { display: inline-block; font-size: 12px; font-weight: 600; padding: 4px 14px; border-radius: 999px; }
    .badge-pendiente { background: #fef3c7; color: #92400e; }
    .badge-pagada { background: #d1fae5; color: #065f46; }
    .badge-anulada { background: #f3f4f6; color: #6b7280; }
</style>';
include APP_PATH . '/views/layout/sidebar.php';
?>

<div class="no-print" style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;max-width:800px;margin-left:auto;margin-right:auto;">
    <a href="/facturacion" style="font-size:13px;color:var(--text-on-surface-variant);text-decoration:none;display:inline-flex;align-items:center;gap:6px;">
        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="15 18 9 12 15 6"/></svg>
        Volver
    </a>
    <div style="display:flex;gap:10px;align-items:center;">
        <span class="badge badge-<?php echo strtolower($factura['estado']); ?>"><?php echo $factura['estado']; ?></span>
        <?php if ($factura['estado'] !== 'Anulada'): ?>
        <a href="/facturacion/<?php echo $factura['id']; ?>/editar" class="btn-primary" style="text-decoration:none;padding:8px 16px;font-size:13px;font-weight:600;display:inline-flex;align-items:center;gap:6px;background:var(--primary-deep);">
            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path><path d="M18.5 2.5a2.121 2.121 0 1 1 3 3L12 15l-4 1 1-4Z"></path></svg>
            Editar
        </a>
        <form action="/facturacion/<?php echo $factura['id']; ?>/anular" method="POST" onsubmit="return confirm('¿Seguro que deseas anular esta factura? Esto revertirá el stock.');" style="margin:0;display:inline;">
            <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
            <button type="submit" style="padding:8px 16px;background:#fee2e2;color:#991b1b;border:none;border-radius:var(--radius-default);font-size:13px;font-weight:600;cursor:pointer;display:inline-flex;align-items:center;gap:6px;">
                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect><line x1="9" y1="9" x2="15" y2="15"></line><line x1="15" y1="9" x2="9" y2="15"></line></svg>
                Anular
            </button>
        </form>
        <?php endif; ?>
        <form action="/facturacion/<?php echo $factura['id']; ?>/eliminar" method="POST" onsubmit="return confirm('¿Seguro que deseas ELIMINAR permanentemente esta factura? Esta acción es irreversible y revertirá el stock.');" style="margin:0;display:inline;">
            <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
            <button type="submit" style="padding:8px 16px;background:#f3f4f6;color:#374151;border:none;border-radius:var(--radius-default);font-size:13px;font-weight:600;cursor:pointer;display:inline-flex;align-items:center;gap:6px;">
                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path><line x1="10" y1="11" x2="10" y2="17"></line><line x1="14" y1="11" x2="14" y2="17"></line></svg>
                Eliminar
            </button>
        </form>
        <?php if ($factura['estado'] !== 'Anulada'): ?>
        <button onclick="window.print()" style="padding:8px 16px;background:var(--surface-container);border:none;border-radius:var(--radius-default);font-size:13px;font-weight:600;cursor:pointer;display:inline-flex;align-items:center;gap:6px;">
            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 6 2 18 2 18 9"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect x="6" y="14" width="12" height="8"/></svg>
            Imprimir
        </button>
        <?php endif; ?>
    </div>
</div>

<div class="invoice-paper">
    <!-- Header -->
    <div class="inv-header">
        <div class="company-info">
            <div style="display:flex;align-items:center;gap:15px;margin-bottom:10px;">
                <img src="/images/logo.png" alt="Logo" style="height:50px;">
                <div>
                    <div class="name">DOMPLA CAMPO, C.A.</div>
                    <div class="rif">RIF. J-50061501-9</div>
                </div>
            </div>
            <div class="desc">
                Venta de Insumos Agrícolas, Servicio de Fumigación Aérea con Drones, Inspección y Asistencia Técnica, Levantamiento Topográfico.
            </div>
            <div class="addr">
                Domicilio Fiscal: Ctra. Vía Santa Bárbara de Zulia, Local Nro. S/N, Barrio Don Pepe Rojas, El Vigía, Estado Mérida / Zona Postal: 5145 - Teléfono: 0424 747.45.43
            </div>
        </div>
        <div class="inv-meta">
            <div class="meta-box">
                <div class="meta-row">
                    <span class="meta-label">Nº DE CONTROL:</span>
                    <span class="meta-val highlight"><?php echo htmlspecialchars($factura['numero_control'] ?? '00-000000'); ?></span>
                </div>
                <div class="meta-row">
                    <span class="meta-label"><?php echo strtoupper($factura['tipo_documento'] ?? 'FACTURA'); ?> Nº:</span>
                    <span class="meta-val"><?php echo str_replace(['FAC-', 'NOT-'], '', $factura['numero_factura']); ?></span>
                </div>
                <div class="meta-row">
                    <span class="meta-label">FECHA:</span>
                    <span class="meta-val"><?php echo date('d / m / Y', strtotime($factura['fecha_factura'])); ?></span>
                </div>
            </div>
        </div>
    </div>

    <!-- Client -->
    <div class="inv-parties">
        <div>
            <div class="party-label">Nombre y Apellido o Razón Social</div>
            <div class="party-name"><?php echo htmlspecialchars($factura['cliente_nombre']); ?></div>
            <div class="party-label" style="margin-top:10px;">Domicilio Fiscal</div>
            <div class="party-detail"><?php echo htmlspecialchars($factura['cliente_direccion'] ?? '—'); ?></div>
        </div>
        <div>
            <div class="party-label">Nº RIF ó CI</div>
            <div class="party-name"><?php echo htmlspecialchars($factura['ruc_nit'] ?? '—'); ?></div>
            <div class="party-label" style="margin-top:10px;">Teléfono</div>
            <div class="party-detail"><?php echo htmlspecialchars($factura['telefono'] ?? '—'); ?></div>
        </div>
    </div>

    <!-- Table -->
    <table class="items-tbl">
        <thead>
            <tr>
                <th style="width:70px;text-align:center;">Cantidad</th>
                <th>Descripción</th>
                <th style="width:60px;text-align:center;">Alic. %</th>
                <th style="width:110px;text-align:right;">Precio Unit.</th>
                <th style="width:110px;text-align:right;">VALOR</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($items as $item): ?>
            <tr>
                <td style="text-align:center;"><?php echo $item['cantidad']; ?></td>
                <td>
                    <div style="font-weight:600;"><?php echo htmlspecialchars($item['producto_nombre']); ?></div>
                    <div style="font-size:10px;color:#888;"><?php echo htmlspecialchars($item['unidad_medida'] ?? ''); ?></div>
                </td>
                <td style="text-align:center;"><?php echo number_format($item['porcentaje_iva'], 0); ?>%</td>
                <td style="text-align:right;">$<?php echo number_format($item['precio_unitario'], 2); ?></td>
                <td style="text-align:right;font-weight:700;">$<?php echo number_format($item['subtotal'], 2); ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>

    <!-- Footer / Summary -->
    <div class="summary-grid">
        <div style="font-size:11px;color:#666;line-height:1.5;">
            <?php if ($factura['observaciones']): ?>
                <div style="margin-bottom:15px;padding:10px;background:#f9f9f9;border-left:3px solid #1a4301;">
                    <strong>Observaciones:</strong><br><?php echo nl2br(htmlspecialchars($factura['observaciones'])); ?>
                </div>
            <?php endif; ?>
            <div style="text-transform:uppercase;font-weight:700;margin-bottom:10px;">ESTA FACTURA VA SIN TACHADURA NI ENMENDADURA</div>
            <p>ORIGINAL Blanca, Solo el Original da derecho a Crédito Fiscal.</p>
            <p>COPIA de Color, sin Derecho a Crédito Fiscal.</p>
        </div>
        <div class="totals-box">
            <div class="total-row">
                <span class="label">SUB - TOTAL</span>
                <span class="val">$<?php echo number_format($factura['subtotal'] + $factura['total_iva'], 2); ?></span>
            </div>
            <div class="total-row">
                <span class="label">TOTAL EXENTO</span>
                <span class="val">$<?php 
                    $totalExento = (float)($factura['total_exento'] ?? 0);
                    if ($totalExento == 0) {
                        foreach ($items as $item) if ($item['porcentaje_iva'] == 0) $totalExento += $item['subtotal_sin_iva'];
                    }
                    echo number_format($totalExento, 2); 
                ?></span>
            </div>
            <div class="total-row">
                <span class="label">BASE IMPONIBLE</span>
                <span class="val">$<?php 
                    $baseImponible = (float)($factura['base_imponible'] ?? 0);
                    if ($baseImponible == 0) {
                        foreach ($items as $item) if ($item['porcentaje_iva'] > 0) $baseImponible += $item['subtotal_sin_iva'];
                    }
                    echo number_format($baseImponible, 2); 
                ?></span>
            </div>
            <div class="total-row">
                <span class="label">IVA (<?php echo $items[0]['porcentaje_iva'] ?? 16; ?>%)</span>
                <span class="val">$<?php echo number_format($factura['total_iva'], 2); ?></span>
            </div>
            <?php if ($factura['recargo'] > 0): ?>
            <div class="total-row">
                <span class="label">RECARGO (+)</span>
                <span class="val">$<?php echo number_format($factura['recargo'], 2); ?></span>
            </div>
            <?php endif; ?>
            <?php if ($factura['descuento'] > 0): ?>
            <div class="total-row">
                <span class="label">DESCUENTO (-)</span>
                <span class="val">$<?php echo number_format($factura['descuento'], 2); ?></span>
            </div>
            <?php endif; ?>
            <div class="total-row grand">
                <span class="label">VALOR TOTAL</span>
                <span class="val">$<?php echo number_format($factura['total'], 2); ?></span>
            </div>
        </div>
    </div>
</div>

<div class="no-print" style="text-align:center;margin-top:40px;margin-bottom:40px;">
    <p style="font-size:12px;color:#888;">© <?php echo date('Y'); ?> Dompla Insumos - Sistema de Gestión Agrícola</p>
</div>

<?php include APP_PATH . '/views/layout/footer.php'; ?>
