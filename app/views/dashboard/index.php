<?php
$pageTitle    = 'Dashboard';
$pageSubtitle = 'Resumen al ' . date('d \d\e F Y');

// Preparar datos del gráfico para JS
$chart_labels  = array_map(fn($r) => $r['mes_corto'], $ventas_6meses);
$chart_data    = array_map(fn($r) => round($r['total'], 2), $ventas_6meses);
$chart_counts  = array_map(fn($r) => (int)$r['cantidad'], $ventas_6meses);

$extraCSS = '<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<style>
*, *::before, *::after { box-sizing: border-box; }

/* Override font para el dashboard */
.page-content, .page-content * { font-family: "Plus Jakarta Sans", system-ui, sans-serif; }

/* ── KPI Cards ──────────────────────────────────── */
.kpi-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 20px;
    margin-bottom: 32px;
}
.kpi-card {
    background: #fff;
    border: 1px solid var(--surface-variant);
    border-radius: 20px;
    padding: 24px;
    cursor: default;
    transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
    box-shadow: 0 4px 12px rgba(0,0,0,0.02);
}
.kpi-card:hover { 
    box-shadow: 0 12px 24px rgba(23, 57, 1, 0.08); 
    transform: translateY(-4px); 
    border-color: var(--primary-container);
}
.kpi-top { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 16px; }
.kpi-icon {
    width: 44px; height: 44px; border-radius: 12px;
    display: flex; align-items: center; justify-content: center; flex-shrink: 0;
    box-shadow: 0 4px 8px rgba(0,0,0,0.05);
}
.kpi-badge {
    font-size: 11px; font-weight: 800; padding: 4px 10px;
    border-radius: 999px; letter-spacing: 0.5px;
    text-transform: uppercase;
}
.kpi-badge.up   { background: #ecfdf5; color: #065f46; border: 1px solid #a7f3d0; }
.kpi-badge.down { background: #fef2f2; color: #991b1b; border: 1px solid #fecaca; }
.kpi-badge.neutral { background: #f8fafc; color: #64748b; border: 1px solid #e2e8f0; }

.kpi-value {
    font-size: 28px; font-weight: 800; color: var(--primary-deep);
    line-height: 1; margin-bottom: 6px; letter-spacing: -1px;
}
.kpi-label { font-size: 13px; font-weight: 600; color: var(--text-on-surface-variant); opacity: 0.7; }

/* ── Chart + Right panel ────────────────────────── */
.main-grid {
    display: grid;
    grid-template-columns: 1fr 340px;
    gap: 20px;
    margin-bottom: 20px;
    align-items: start;
}

/* ── Section cards ──────────────────────────────── */
.s-card {
    background: #fff;
    border: 1px solid var(--surface-variant);
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 4px 12px rgba(0,0,0,0.02);
}
.s-head {
    display: flex; justify-content: space-between; align-items: center;
    padding: 20px 24px;
    border-bottom: 1px solid var(--surface-variant);
    background: rgba(249, 249, 249, 0.5);
}
.s-head h3 { font-size: 15px; font-weight: 800; color: var(--primary-deep); letter-spacing: -0.3px; }
.s-head a  { font-size: 12px; font-weight: 700; color: var(--primary-deep); text-decoration: none; padding: 6px 12px; background: var(--surface-variant); border-radius: 8px; transition: all 0.2s; }
.s-head a:hover { background: var(--primary-deep); color: white; }

.chart-wrap { padding: 24px; }

/* ── Invoice rows ───────────────────────────────── */
.inv-row {
    display: flex; align-items: center; justify-content: space-between;
    padding: 14px 24px; border-bottom: 1px solid var(--surface-variant);
    text-decoration: none; color: inherit;
    transition: all 0.2s;
    cursor: pointer;
}
.inv-row:last-child { border-bottom: none; }
.inv-row:hover { background: rgba(59, 106, 0, 0.02); }
.inv-num  { font-family: "Plus Jakarta Sans", monospace; font-size: 13px; font-weight: 700; color: var(--primary-deep); }
.inv-cli  { font-size: 12px; color: var(--text-on-surface-variant); margin-top: 2px; font-weight: 500; }
.inv-amt  { font-size: 15px; font-weight: 800; color: var(--primary-deep); text-align: right; }
.badge    { display: inline-block; font-size: 10px; font-weight: 800; padding: 2px 10px; border-radius: 999px; margin-top: 4px; text-transform: uppercase; letter-spacing: 0.5px; }
.badge-pendiente { background: #fffbeb; color: #92400e; border: 1px solid #fde68a; }
.badge-pagada    { background: #ecfdf5; color: #065f46; border: 1px solid #a7f3d0; }
.badge-anulada   { background: #f8fafc; color: #64748b; border: 1px solid #e2e8f0; text-decoration: line-through; }

/* ── Quick actions ──────────────────────────────── */
.qa-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; padding: 20px; }
.qa-btn {
    display: flex; flex-direction: column; align-items: center;
    gap: 10px; padding: 20px 12px; border-radius: 16px;
    text-decoration: none; font-size: 12px; font-weight: 800;
    transition: all 0.2s;
    cursor: pointer;
    box-shadow: 0 4px 8px rgba(0,0,0,0.05);
}
.qa-btn:hover { transform: translateY(-3px); box-shadow: 0 8px 16px rgba(0,0,0,0.1); }
.qa-btn:active { transform: scale(0.96); }
.qa-green  { background: linear-gradient(135deg, var(--primary-deep), var(--primary-container)); color: #fff; }
.qa-teal   { background: linear-gradient(135deg, #0f766e, #134e4a); color: #fff; }
.qa-blue   { background: linear-gradient(135deg, #1d4ed8, #1e3a8a); color: #fff; }
.qa-amber  { background: linear-gradient(135deg, #b45309, #78350f); color: #fff; }

/* ── Stock alert rows ───────────────────────────── */
.stock-row { display: flex; align-items: center; justify-content: space-between; padding: 14px 24px; border-bottom: 1px solid var(--surface-variant); }
.stock-row:last-child { border-bottom: none; }
.stock-name { font-size: 14px; font-weight: 700; color: var(--primary-deep); }
.stock-min  { font-size: 11px; color: var(--text-on-surface-variant); margin-top: 2px; font-weight: 500; }
.stock-num  { font-size: 22px; font-weight: 800; color: #ef4444; }

/* ── Bottom grid ────────────────────────────────── */
.bottom-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }

/* ── Empty state ────────────────────────────────── */
.empty { padding: 40px; text-align: center; color: var(--text-on-surface-variant); font-size: 14px; font-weight: 500; }
.empty a { color: var(--primary-deep); font-weight: 800; text-decoration: none; border-bottom: 2px solid var(--primary-container); }

/* ── Responsive ─────────────────────────────────── */
@media (max-width: 1100px) { .kpi-grid { grid-template-columns: repeat(2,1fr); } }
@media (max-width: 900px)  { .main-grid { grid-template-columns: 1fr; } .bottom-grid { grid-template-columns: 1fr; } }
@media (max-width: 600px)  { .kpi-grid { grid-template-columns: 1fr 1fr; } }
</style>';

include APP_PATH . '/views/layout/sidebar.php';
?>

<!-- ── KPI Cards ─────────────────────────────────────────────── -->
<div class="kpi-grid">

    <!-- Ventas del mes -->
    <div class="kpi-card">
        <div class="kpi-top">
            <div class="kpi-icon" style="background:#dcfce7;">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#166534" stroke-width="2.2"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
            </div>
            <span class="kpi-badge <?php echo $pct_ventas >= 0 ? 'up' : 'down'; ?>">
                <?php echo ($pct_ventas >= 0 ? '↑ ' : '↓ ') . abs($pct_ventas) . '%'; ?>
            </span>
        </div>
        <div class="kpi-value">$<?php echo number_format($ventas_mes['total'], 0, ',', '.'); ?></div>
        <div class="kpi-label">Ventas del mes</div>
    </div>

    <!-- Facturas -->
    <div class="kpi-card">
        <div class="kpi-top">
            <div class="kpi-icon" style="background:#dbeafe;">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#1d4ed8" stroke-width="2.2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
            </div>
            <span class="kpi-badge neutral">Este mes</span>
        </div>
        <div class="kpi-value"><?php echo $ventas_mes['cantidad'] ?? 0; ?></div>
        <div class="kpi-label">Facturas emitidas</div>
    </div>

    <!-- Pendiente cobro -->
    <div class="kpi-card">
        <div class="kpi-top">
            <div class="kpi-icon" style="background:#fef9c3;">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#854d0e" stroke-width="2.2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
            </div>
            <span class="kpi-badge <?php echo ($pendientes_cobro['cantidad'] ?? 0) > 0 ? 'down' : 'neutral'; ?>">
                <?php echo ($pendientes_cobro['cantidad'] ?? 0); ?> fact.
            </span>
        </div>
        <div class="kpi-value" style="color:<?php echo ($pendientes_cobro['total'] ?? 0) > 0 ? '#854d0e' : '#0f172a'; ?>">
            $<?php echo number_format($pendientes_cobro['total'] ?? 0, 0, ',', '.'); ?>
        </div>
        <div class="kpi-label">Pendiente de cobro</div>
    </div>

    <!-- Stock crítico -->
    <div class="kpi-card">
        <div class="kpi-top">
            <div class="kpi-icon" style="background:<?php echo $stock_critico > 0 ? '#fee2e2' : '#dcfce7'; ?>;">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="<?php echo $stock_critico > 0 ? '#991b1b' : '#166534'; ?>" stroke-width="2.2"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/></svg>
            </div>
            <span class="kpi-badge <?php echo $stock_critico > 0 ? 'down' : 'neutral'; ?>">
                <?php echo $stock_critico > 0 ? 'Alerta' : 'OK'; ?>
            </span>
        </div>
        <div class="kpi-value" style="color:<?php echo $stock_critico > 0 ? '#991b1b' : '#166534'; ?>">
            <?php echo $stock_critico; ?>
        </div>
        <div class="kpi-label">Productos bajo mínimo</div>
    </div>

</div>

<!-- ── Chart + Acciones ───────────────────────────────────────── -->
<div class="main-grid">

    <!-- Gráfico ventas 6 meses -->
    <div class="s-card">
        <div class="s-head">
            <h3>Ventas — Últimos 6 Meses</h3>
            <a href="/facturacion">Ver facturas →</a>
        </div>
        <div class="chart-wrap">
            <canvas id="salesChart" height="110"></canvas>
        </div>
    </div>

    <!-- Panel derecho: acciones + clientes -->
    <div style="display:flex;flex-direction:column;gap:16px;">

        <!-- Acciones rápidas -->
        <div class="s-card">
            <div class="s-head"><h3>Acciones Rápidas</h3></div>
            <div class="qa-grid">
                <a href="/facturacion/nueva" class="qa-btn qa-green">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                    Nueva Venta
                </a>
                <a href="/clientes/crear" class="qa-btn qa-teal">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="8.5" cy="7" r="4"/><line x1="20" y1="8" x2="20" y2="14"/><line x1="23" y1="11" x2="17" y2="11"/></svg>
                    Nuevo Cliente
                </a>
                <a href="/inventario/nuevo" class="qa-btn qa-blue">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/></svg>
                    Cargar Insumo
                </a>
                <a href="/inventario?critico=1" class="qa-btn qa-amber">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
                    Stock Crítico
                </a>
            </div>
        </div>

        <!-- Clientes activos stat -->
        <div class="s-card" style="padding:20px 22px;display:flex;align-items:center;gap:16px;">
            <div style="width:48px;height:48px;border-radius:12px;background:#f0fdf4;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#166534" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
            </div>
            <div>
                <div style="font-size:24px;font-weight:800;color:#0f172a;line-height:1;"><?php echo $clientes_activos; ?></div>
                <div style="font-size:12px;color:#64748b;margin-top:3px;font-weight:500;">Clientes activos</div>
            </div>
            <a href="/clientes" style="margin-left:auto;font-size:12px;font-weight:600;color:#173901;text-decoration:none;white-space:nowrap;">Ver todos →</a>
        </div>

    </div>
</div>

<!-- ── Quick Order Widget ────────────────────────────────────── -->
<div class="s-card" style="margin-top: 24px; padding: 32px; background: linear-gradient(135deg, white 0%, var(--bg-base) 100%);">
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom: 24px;">
        <div>
            <h3 style="font-size:18px; font-weight: 800; color: var(--primary-deep); margin: 0;">Pedido Rápido</h3>
            <p style="font-size:13px; color: var(--text-on-surface-variant); margin: 4px 0 0;">Genera un presupuesto o factura al instante buscando un insumo aquí.</p>
        </div>
        <div style="width:48px; height:48px; border-radius:14px; background:white; display:flex; align-items:center; justify-content:center; box-shadow: 0 4px 12px rgba(0,0,0,0.05); border: 1px solid var(--surface-variant);">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="var(--primary-deep)" stroke-width="2"><path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z"/><path d="M3 6h18"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
        </div>
    </div>
    
    <div style="position:relative; max-width: 600px;">
        <div style="position:absolute; left: 16px; top: 14px; opacity: 0.5;">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
        </div>
        <input type="text" id="quick-search" class="form-control-premium" style="width:100%; padding-left: 48px; box-sizing:border-box; font-size: 15px; height: 48px;" placeholder="¿Qué insumo estás buscando? (Ej: Urea, Glifosato...)">
        
        <div id="quick-results" style="position:absolute; top: 60px; left: 0; right: 0; z-index: 1000; background: white; border-radius: 16px; border: 1px solid var(--surface-variant); box-shadow: 0 20px 40px rgba(0,0,0,0.1); display:none; max-height: 300px; overflow-y: auto; padding: 8px;">
            <!-- Results via JS -->
        </div>
    </div>
</div>

<!-- ── Bottom: Facturas + Stock ───────────────────────────────── -->
<div class="bottom-grid">

    <!-- Últimas facturas -->
    <div class="s-card">
        <div class="s-head">
            <h3>Últimas Facturas</h3>
            <a href="/facturacion">Ver todas →</a>
        </div>
        <?php if (empty($ultimas_facturas)): ?>
        <div class="empty">Sin facturas aún. <a href="/facturacion/nueva">Crear primera venta</a></div>
        <?php else: ?>
        <?php foreach ($ultimas_facturas as $f): ?>
        <a href="/facturacion/<?php echo $f['id']; ?>" class="inv-row">
            <div>
                <div class="inv-num"><?php echo htmlspecialchars($f['numero_factura']); ?></div>
                <div class="inv-cli"><?php echo htmlspecialchars($f['cliente'] ?? '—'); ?></div>
            </div>
            <div>
                <div class="inv-amt">$<?php echo number_format($f['total'], 2); ?></div>
                <div style="text-align:right;">
                    <span class="badge badge-<?php echo strtolower($f['estado']); ?>"><?php echo $f['estado']; ?></span>
                </div>
            </div>
        </a>
        <?php endforeach; ?>
        <?php endif; ?>
    </div>

    <!-- Stock crítico / inventario OK -->
    <div class="s-card">
        <?php if (!empty($productos_criticos)): ?>
        <div class="s-head">
            <h3 style="color:#991b1b;display:flex;align-items:center;gap:6px;">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/></svg>
                Stock Bajo (<?php echo count($productos_criticos); ?>)
            </h3>
            <a href="/inventario?critico=1">Ver todos →</a>
        </div>
        <?php foreach (array_slice($productos_criticos, 0, 6) as $pc): ?>
        <div class="stock-row">
            <div>
                <div class="stock-name"><?php echo htmlspecialchars($pc['nombre']); ?></div>
                <div class="stock-min">Mínimo: <?php echo $pc['stock_minimo']; ?> <?php echo htmlspecialchars($pc['unidad_medida'] ?? ''); ?></div>
            </div>
            <div class="stock-num" style="color:<?php echo $pc['stock_actual'] <= 0 ? '#dc2626' : '#d97706'; ?>">
                <?php echo $pc['stock_actual']; ?>
            </div>
        </div>
        <?php endforeach; ?>
        <?php else: ?>
        <div class="s-head"><h3>Inventario</h3><a href="/inventario">Ver todo →</a></div>
        <div style="padding:32px;text-align:center;">
            <div style="width:48px;height:48px;border-radius:12px;background:#dcfce7;display:flex;align-items:center;justify-content:center;margin:0 auto 12px;">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#166534" stroke-width="2.2"><polyline points="20 6 9 17 4 12"/></svg>
            </div>
            <div style="font-weight:700;font-size:13px;color:#166534;">Todo el inventario está al día</div>
            <div style="font-size:12px;color:#94a3b8;margin-top:4px;">Sin productos bajo stock mínimo</div>
        </div>
        <?php endif; ?>
    </div>

</div>

<?php
$js_labels = json_encode($chart_labels);
$js_data   = json_encode($chart_data);
$js_counts = json_encode($chart_counts);
$extraJS = <<<HTML
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.2/dist/chart.umd.min.js"></script>
<script>
(function() {
    const labels  = {$js_labels};
    const data    = {$js_data};
    const counts  = {$js_counts};
    const maxVal  = Math.max(...data, 1);

    const ctx = document.getElementById("salesChart").getContext("2d");

    const gradient = ctx.createLinearGradient(0, 0, 0, 180);
    gradient.addColorStop(0,   "rgba(23,57,1,0.18)");
    gradient.addColorStop(1,   "rgba(23,57,1,0.00)");

    new Chart(ctx, {
        type: "bar",
        data: {
            labels,
            datasets: [{
                label: "Ventas ($)",
                data,
                backgroundColor: data.map((v, i) =>
                    i === data.length - 1 ? "#173901" : "rgba(23,57,1,0.18)"
                ),
                borderColor: data.map((v, i) =>
                    i === data.length - 1 ? "#173901" : "rgba(23,57,1,0.4)"
                ),
                borderWidth: 1.5,
                borderRadius: 6,
                borderSkipped: false,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            plugins: {
                legend: { display: false },
                tooltip: {
                    backgroundColor: "#0f172a",
                    titleColor: "#94a3b8",
                    bodyColor: "#f8fafc",
                    padding: 12,
                    cornerRadius: 8,
                    callbacks: {
                        label: ctx => " $" + ctx.parsed.y.toLocaleString("es") + "  (" + counts[ctx.dataIndex] + " fact.)"
                    }
                }
            },
            scales: {
                x: {
                    grid: { display: false },
                    ticks: { font: { family: "Plus Jakarta Sans", size: 12, weight: "600" }, color: "#64748b" },
                    border: { display: false }
                },
                y: {
                    grid: { color: "#f1f5f9" },
                    ticks: {
                        font: { family: "Plus Jakarta Sans", size: 11 },
                        color: "#94a3b8",
                        callback: v => "$" + (v >= 1000 ? (v/1000).toFixed(0)+"k" : v)
                    },
                    border: { display: false }
                }
            }
        }
    });
    // Quick Search Logic
    const searchInput = document.getElementById('quick-search');
    const resultsDiv = document.getElementById('quick-results');

    if (searchInput) {
        searchInput.addEventListener('input', async (e) => {
            const query = e.target.value;
            if (query.length < 2) {
                resultsDiv.style.display = 'none';
                return;
            }

            try {
                const resp = await fetch(`/api/productos/buscar?q=\${query}`);
                const productos = await resp.json();
                
                if (productos && productos.length > 0) {
                    resultsDiv.innerHTML = productos.map(p => `
                        <div onclick="window.location='/facturacion/nueva?prod_id=\${p.id}'" style="padding: 12px 16px; cursor:pointer; border-radius:10px; transition: background 0.2s; display:flex; justify-content:space-between; align-items:center;">
                            <div>
                                <div style="font-weight:700; font-size:14px; color:var(--primary-deep);">\${p.name || p.nombre}</div>
                                <div style="font-size:11px; color:#64748b;">\${p.categoria_nombre || 'General'}</div>
                            </div>
                            <div style="text-align:right;">
                                <div style="font-weight:800; font-size:14px;">$\${new Intl.NumberFormat('es-VE').format(p.precio_venta)}</div>
                                <div style="font-size:10px; color:\${p.stock_actual > 0 ? '#059669' : '#ef4444'}; font-weight:700;">Stock: \${p.stock_actual}</div>
                            </div>
                        </div>
                    `).join('');
                    resultsDiv.style.display = 'block';
                } else {
                    resultsDiv.innerHTML = '<div style="padding:16px; text-align:center; font-size:13px; color:#64748b;">No se encontraron insumos</div>';
                    resultsDiv.style.display = 'block';
                }
            } catch (err) {
                console.error('Error searching products:', err);
            }
        });

        document.addEventListener('click', (e) => {
            if (!searchInput.contains(e.target) && !resultsDiv.contains(e.target)) {
                resultsDiv.style.display = 'none';
            }
        });

        resultsDiv.addEventListener('mouseover', (e) => {
            const row = e.target.closest('div[onclick]');
            if (row) row.style.background = '#f8fafc';
        });
        resultsDiv.addEventListener('mouseout', (e) => {
            const row = e.target.closest('div[onclick]');
            if (row) row.style.background = 'transparent';
        });
    }
})();
</script>
HTML;
include APP_PATH . '/views/layout/footer.php';
?>
