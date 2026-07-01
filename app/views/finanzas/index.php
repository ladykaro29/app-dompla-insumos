<?php include APP_PATH . '/views/layout/sidebar.php'; ?>

<div class="row" style="display: flex; gap: 20px; margin-bottom: 24px;">
    <!-- Tarjeta Saldo -->
    <div style="flex: 1; background: white; padding: 24px; border-radius: 16px; box-shadow: 0 4px 12px rgba(0,0,0,0.03); border: 1px solid var(--surface-variant);">
        <div style="color: var(--text-on-surface-variant); font-size: 13px; font-weight: 700; text-transform: uppercase; margin-bottom: 8px;">Saldo Actual</div>
        <div style="font-size: 28px; font-weight: 800; color: <?php echo $balance['saldo'] >= 0 ? '#10b981' : '#ef4444'; ?>;">
            $<?php echo number_format($balance['saldo'], 2); ?>
        </div>
    </div>
    
    <!-- Tarjeta Ingresos -->
    <div style="flex: 1; background: white; padding: 24px; border-radius: 16px; box-shadow: 0 4px 12px rgba(0,0,0,0.03); border: 1px solid var(--surface-variant);">
        <div style="color: var(--text-on-surface-variant); font-size: 13px; font-weight: 700; text-transform: uppercase; margin-bottom: 8px;">Total Ingresos</div>
        <div style="font-size: 24px; font-weight: 700; color: #10b981;">
            +$<?php echo number_format($balance['total_ingresos'], 2); ?>
        </div>
    </div>
    
    <!-- Tarjeta Gastos -->
    <div style="flex: 1; background: white; padding: 24px; border-radius: 16px; box-shadow: 0 4px 12px rgba(0,0,0,0.03); border: 1px solid var(--surface-variant);">
        <div style="color: var(--text-on-surface-variant); font-size: 13px; font-weight: 700; text-transform: uppercase; margin-bottom: 8px;">Total Gastos</div>
        <div style="font-size: 24px; font-weight: 700; color: #ef4444;">
            -$<?php echo number_format($balance['total_gastos'], 2); ?>
        </div>
    </div>
</div>

<div style="background: white; border-radius: 16px; padding: 24px; box-shadow: 0 4px 12px rgba(0,0,0,0.03); border: 1px solid var(--surface-variant);">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
        <h2 style="margin: 0; font-size: 18px; color: var(--text-on-surface);">Últimos Movimientos</h2>
        <a href="/finanzas/nuevo" style="background: var(--primary-deep); color: white; padding: 10px 20px; border-radius: 8px; text-decoration: none; font-weight: 600; font-size: 14px; display: inline-flex; align-items: center; gap: 8px;">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
            Nuevo Movimiento
        </a>
    </div>

    <?php if (empty($transacciones)): ?>
        <div style="text-align: center; padding: 40px; color: var(--text-on-surface-variant);">
            <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" style="opacity:0.5; margin-bottom: 16px;"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="M7 15h0M2 9.5h20"/></svg>
            <p>No hay movimientos financieros registrados.</p>
        </div>
    <?php else: ?>
        <div style="overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse; text-align: left;">
                <thead>
                    <tr style="border-bottom: 2px solid var(--surface-variant); color: var(--text-on-surface-variant); font-size: 12px; text-transform: uppercase; letter-spacing: 0.5px;">
                        <th style="padding: 12px; font-weight: 700;">Fecha</th>
                        <th style="padding: 12px; font-weight: 700;">Tipo</th>
                        <th style="padding: 12px; font-weight: 700;">Categoría</th>
                        <th style="padding: 12px; font-weight: 700;">Concepto</th>
                        <th style="padding: 12px; font-weight: 700; text-align: right;">Monto</th>
                        <th style="padding: 12px; font-weight: 700; text-align: center;">Soporte</th>
                        <th style="padding: 12px; font-weight: 700; text-align: right;">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($transacciones as $t): ?>
                    <tr style="border-bottom: 1px solid var(--surface-variant);">
                        <td style="padding: 14px 12px; font-size: 14px;"><?php echo date('d/m/Y', strtotime($t['fecha'])); ?></td>
                        <td style="padding: 14px 12px;">
                            <?php if ($t['tipo'] === 'ingreso'): ?>
                                <span style="background: #ecfdf5; color: #059669; padding: 4px 8px; border-radius: 4px; font-size: 12px; font-weight: 700;">INGRESO</span>
                            <?php else: ?>
                                <span style="background: #fef2f2; color: #dc2626; padding: 4px 8px; border-radius: 4px; font-size: 12px; font-weight: 700;">GASTO</span>
                            <?php endif; ?>
                        </td>
                        <td style="padding: 14px 12px; font-size: 14px; font-weight: 600; color: var(--text-on-surface);"><?php echo htmlspecialchars($t['categoria_nombre'] ?? '-'); ?></td>
                        <td style="padding: 14px 12px; font-size: 14px; color: var(--text-on-surface-variant);">
                            <div><?php echo htmlspecialchars($t['concepto']); ?></div>
                            <?php if (!empty($t['observacion'])): ?>
                            <div style="font-size: 12px; color: #6b7280; margin-top: 4px; font-style: italic;"><?php echo htmlspecialchars($t['observacion']); ?></div>
                            <?php endif; ?>
                        </td>
                        <td style="padding: 14px 12px; font-size: 14px; font-weight: 700; text-align: right; color: <?php echo $t['tipo'] === 'ingreso' ? '#059669' : '#dc2626'; ?>;">
                            <?php echo $t['tipo'] === 'ingreso' ? '+' : '-'; ?>$<?php echo number_format($t['monto'], 2); ?>
                        </td>
                        <td style="padding: 14px 12px; text-align: center;">
                            <?php if (!empty($t['comprobante'])): 
                                $archivos = json_decode($t['comprobante'], true);
                                if (is_array($archivos) && count($archivos) > 0):
                            ?>
                                <div style="display: flex; flex-direction: column; gap: 4px; align-items: center;">
                                <?php foreach ($archivos as $i => $archivo): ?>
                                    <a href="<?php echo htmlspecialchars($archivo); ?>" target="_blank" style="display: inline-flex; align-items: center; gap: 4px; padding: 4px 8px; background: #f3f4f6; border-radius: 4px; font-size: 12px; font-weight: 600; color: #4b5563; text-decoration: none; border: 1px solid #e5e7eb;" title="Ver archivo <?php echo $i+1; ?>">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><polyline points="10 9 9 9 8 9"/></svg>
                                        Doc <?php echo $i+1; ?>
                                    </a>
                                <?php endforeach; ?>
                                </div>
                            <?php else: ?>
                                <a href="<?php echo htmlspecialchars($t['comprobante']); ?>" target="_blank" style="display: inline-flex; align-items: center; gap: 4px; padding: 4px 8px; background: #f3f4f6; border-radius: 4px; font-size: 12px; font-weight: 600; color: #4b5563; text-decoration: none; border: 1px solid #e5e7eb;">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><polyline points="10 9 9 9 8 9"/></svg>
                                    Ver
                                </a>
                            <?php endif; else: ?>
                                <span style="color: #ccc; font-size: 12px;">N/A</span>
                            <?php endif; ?>
                        </td>
                        <td style="padding: 14px 12px; text-align: right; white-space: nowrap;">
                            <a href="/finanzas/<?php echo $t['id']; ?>/editar" style="color: var(--primary-deep); cursor: pointer; padding: 4px; display: inline-block;" title="Editar">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                            </a>
                            <form action="/finanzas/<?php echo $t['id']; ?>/eliminar" method="POST" style="display:inline;" onsubmit="return confirm('¿Estás seguro de eliminar este registro? Esta acción no se puede deshacer.');">
                                <button type="submit" style="background: none; border: none; color: #dc2626; cursor: pointer; padding: 4px;" title="Eliminar">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg>
                                </button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<?php include APP_PATH . '/views/layout/footer.php'; ?>
