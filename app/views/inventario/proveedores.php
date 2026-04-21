<?php
$pageTitle    = 'Proveedores de Insumos';
$pageSubtitle = count($proveedores) . ' aliados registrados';
$extraCSS = '<style>
    .table-wrap { 
        background: white; 
        border-radius: 20px; 
        overflow: hidden; 
        border: 1px solid var(--surface-variant);
        box-shadow: 0 12px 32px rgba(0,0,0,0.04);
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
        padding: 16px 24px; 
        font-size: 14px; 
        border-bottom: 1px solid var(--surface-variant); 
        vertical-align: middle;
    }
    tbody tr:last-child td { border-bottom: none; }
    tbody tr:hover td { background: rgba(59, 106, 0, 0.02); }

    .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 4px 12px;
        border-radius: 10px;
        font-size: 12px;
        font-weight: 700;
    }
    .status-active { background: #ecfdf5; color: #065f46; border: 1px solid #a7f3d0; }
    .status-inactive { background: #fef2f2; color: #991b1b; border: 1px solid #fecaca; }
</style>';
include APP_PATH . '/views/layout/sidebar.php';
?>

<div style="margin-bottom:32px;">
    <a href="/inventario" style="font-size:14px;color:var(--text-on-surface-variant);text-decoration:none;display:inline-flex;align-items:center;gap:8px; font-weight: 600; padding: 8px 16px; background: white; border-radius: 12px; border: 1px solid var(--surface-variant); transition: all 0.2s;">
        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="15 18 9 12 15 6"/></svg>
        Volver a Inventario
    </a>
</div>

<div style="display:grid;grid-template-columns:350px 1fr;gap:32px;align-items:start;">
    <!-- Formulario -->
    <div style="background:white; border-radius: 20px; padding: 32px; border: 1px solid var(--surface-variant); box-shadow: 0 12px 32px rgba(0,0,0,0.04);">
        <h3 style="margin-bottom:24px; font-size:18px; font-weight: 800; color: var(--primary-deep); letter-spacing: -0.5px;">Nuevo Proveedor</h3>
        <form method="POST">
            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrf_token); ?>">
            <input type="hidden" name="action" value="crear">
            <?php
            $fields = [
                'nombre' => ['Nombre o Razón Social *', 'text', 'Ej. AgroSur Distribuciones', true],
                'ruc_nit' => ['RUC / NIT', 'text', 'Ej. J-12345678-0', false],
                'email' => ['Email de Contacto', 'email', 'contacto@proveedor.com', false],
                'telefono' => ['Teléfono / WhatsApp', 'text', '+58 412 0000000', false],
                'contacto_principal' => ['Atención Principal', 'text', 'Nombre del representante', false],
                'ciudad' => ['Ubicación / Ciudad', 'text', 'Ej. Mérida, El Vigía', false],
            ];
            foreach ($fields as $name => [$label, $type, $placeholder, $required]):
            ?>
            <div style="margin-bottom:16px;">
                <label style="display:block;font-size:12px;font-weight:700;color:var(--text-on-surface-variant);margin-bottom:6px; text-transform: uppercase; letter-spacing: 0.5px;"><?php echo $label; ?></label>
                <input type="<?php echo $type; ?>" name="<?php echo $name; ?>" class="form-control-premium" style="width:100%; box-sizing: border-box;" placeholder="<?php echo $placeholder; ?>" <?php echo $required ? 'required' : ''; ?>>
            </div>
            <?php endforeach; ?>
            <button type="submit" class="btn-primary" style="width:100%; padding: 14px; border-radius: 12px; font-weight: 800; margin-top: 8px;">Registrar Aliado</button>
        </form>
    </div>

    <!-- Tabla -->
    <div class="table-wrap">
        <?php if (empty($proveedores)): ?>
        <div style="text-align:center;padding:100px 40px;color:var(--text-on-surface-variant);">
            <div style="font-size: 64px; margin-bottom: 24px; opacity: 0.3;">🤝</div>
            <p style="font-size:16px;font-weight:700; color: var(--primary-deep);">No hay proveedores registrados</p>
            <p style="font-size: 14px; opacity: 0.7; margin-top: 8px;">Los proveedores aparecerán en esta lista una vez los registres.</p>
        </div>
        <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>Aliado / Contacto</th>
                    <th>Documento</th>
                    <th>WhatsApp/Tel</th>
                    <th>Ubicación</th>
                    <th>Estado</th>
                    <th style="text-align:right;"></th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($proveedores as $p): ?>
                <tr>
                    <td>
                        <div style="font-weight:800; color: var(--primary-deep); font-size: 15px;"><?php echo htmlspecialchars($p['nombre']); ?></div>
                        <?php if ($p['email']): ?><div style="font-size:11px;color:var(--text-on-surface-variant); font-weight: 500;"><?php echo htmlspecialchars($p['email']); ?></div><?php endif; ?>
                    </td>
                    <td style="font-size:13px; font-weight: 600; color: var(--text-on-surface-variant);"><?php echo htmlspecialchars($p['ruc_nit'] ?? '—'); ?></td>
                    <td style="font-size:13px; font-family: monospace; font-weight: 700; color: var(--primary-deep);"><?php echo htmlspecialchars($p['telefono'] ?? '—'); ?></td>
                    <td style="font-size:13px; font-weight: 500; color: var(--text-on-surface-variant);"><?php echo htmlspecialchars($p['ciudad'] ?? '—'); ?></td>
                    <td>
                        <span class="status-badge <?php echo $p['estado']==='Activo' ? 'status-active' : 'status-inactive'; ?>">
                            <?php echo $p['estado']; ?>
                        </span>
                    </td>
                    <td style="text-align:right;">
                        <form method="POST" onsubmit="return confirm('¿Desactivar este proveedor?')">
                            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrf_token); ?>">
                            <input type="hidden" name="action" value="eliminar">
                            <input type="hidden" name="id" value="<?php echo $p['id']; ?>">
                            <button type="submit" style="background: white; color: #ef4444; border: 1px solid #fee2e2; padding: 6px 12px; border-radius: 8px; font-size: 11px; font-weight: 800; cursor: pointer; transition: all 0.2s;">
                                DESACTIVAR
                            </button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
        <?php endif; ?>
    </div>
</div>

<?php include APP_PATH . '/views/layout/footer.php'; ?>
