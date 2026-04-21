<?php
$pageTitle    = 'Editar Cliente';
$pageSubtitle = htmlspecialchars($cliente['nombre_completo']);
$extraCSS = '<style>
.form-card { background: var(--surface-elevated); border-radius: var(--radius-default); padding: 28px 32px; max-width: 720px; }
.form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px; }
.form-row-full { margin-bottom: 20px; }
.form-label { display: block; font-size: 13px; font-weight: 600; color: var(--primary-deep); margin-bottom: 6px; }
.form-input { width: 100%; padding: 10px 14px; border: 1.5px solid var(--surface-variant); border-radius: var(--radius-default); font-size: 14px; font-family: var(--font-body); background: var(--bg-base); color: var(--text-on-surface); transition: border-color 0.2s; }
.form-input:focus { outline: none; border-color: var(--primary-deep); background: white; }
.form-actions { display: flex; gap: 12px; margin-top: 28px; padding-top: 20px; border-top: 1px solid var(--surface-variant); }
</style>';
include APP_PATH . '/views/layout/sidebar.php';
// Use POST data if available (re-render after error), else DB data
$v = array_merge($cliente, $_POST);
?>

<div style="margin-bottom:16px;">
    <a href="/clientes" style="font-size:13px;color:var(--text-on-surface-variant);text-decoration:none;display:inline-flex;align-items:center;gap:6px;">
        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="15 18 9 12 15 6"/></svg>
        Volver a Clientes
    </a>
</div>

<div class="form-card shadow-ambient">
    <form method="POST" action="/clientes/<?php echo $cliente['id']; ?>/editar">
        <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrf_token); ?>">

        <div class="form-row">
            <div>
                <label class="form-label">Nombre completo *</label>
                <input type="text" name="nombre_completo" class="form-input" required value="<?php echo htmlspecialchars($v['nombre_completo']); ?>">
            </div>
            <div>
                <label class="form-label">RUC / NIT / Cédula</label>
                <input type="text" name="ruc_nit" class="form-input" value="<?php echo htmlspecialchars($v['ruc_nit'] ?? ''); ?>">
            </div>
        </div>

        <div class="form-row">
            <div>
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-input" value="<?php echo htmlspecialchars($v['email'] ?? ''); ?>">
            </div>
            <div>
                <label class="form-label">Teléfono principal</label>
                <input type="text" name="telefono" class="form-input" value="<?php echo htmlspecialchars($v['telefono'] ?? ''); ?>">
            </div>
        </div>

        <div class="form-row">
            <div>
                <label class="form-label">Teléfono alternativo</label>
                <input type="text" name="telefono_alternativo" class="form-input" value="<?php echo htmlspecialchars($v['telefono_alternativo'] ?? ''); ?>">
            </div>
            <div>
                <label class="form-label">Ciudad</label>
                <input type="text" name="ciudad" class="form-input" value="<?php echo htmlspecialchars($v['ciudad'] ?? ''); ?>">
            </div>
        </div>

        <div class="form-row-full">
            <label class="form-label">Dirección</label>
            <textarea name="direccion" class="form-input" rows="2"><?php echo htmlspecialchars($v['direccion'] ?? ''); ?></textarea>
        </div>

        <div class="form-row">
            <div>
                <label class="form-label">Tipo de cliente</label>
                <select name="tipo_cliente" class="form-input">
                    <?php foreach (['Minorista', 'Mayorista', 'Distribuidor'] as $tipo): ?>
                    <option value="<?php echo $tipo; ?>" <?php echo $v['tipo_cliente'] === $tipo ? 'selected' : ''; ?>><?php echo $tipo; ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label class="form-label">Límite de crédito ($)</label>
                <input type="number" name="limite_credito" class="form-input" min="0" step="0.01" value="<?php echo htmlspecialchars($v['limite_credito'] ?? '0'); ?>">
            </div>
        </div>

        <div class="form-row">
            <div>
                <label class="form-label">Estado</label>
                <select name="estado" class="form-input">
                    <?php foreach (['Activo', 'Suspendido', 'Inactivo'] as $est): ?>
                    <option value="<?php echo $est; ?>" <?php echo $v['estado'] === $est ? 'selected' : ''; ?>><?php echo $est; ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn-primary" style="padding:10px 24px;">Guardar Cambios</button>
            <a href="/clientes" style="padding:10px 20px;border-radius:var(--radius-default);background:var(--surface-container);color:var(--text-on-surface);font-weight:600;text-decoration:none;font-size:14px;">Cancelar</a>
        </div>
    </form>
</div>

<?php include APP_PATH . '/views/layout/footer.php'; ?>
