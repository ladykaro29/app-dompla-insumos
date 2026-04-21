<?php
$pageTitle    = 'Nuevo Cliente';
$pageSubtitle = 'Registrar un nuevo cliente en el sistema';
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
?>

<div style="margin-bottom:16px;">
    <a href="/clientes" style="font-size:13px;color:var(--text-on-surface-variant);text-decoration:none;display:inline-flex;align-items:center;gap:6px;">
        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="15 18 9 12 15 6"/></svg>
        Volver a Clientes
    </a>
</div>

<div class="form-card shadow-ambient">
    <form method="POST" action="/clientes/crear">
        <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrf_token); ?>">

        <div class="form-row">
            <div>
                <label class="form-label">Nombre completo *</label>
                <input type="text" name="nombre_completo" class="form-input" required placeholder="Ej. Juan Pérez García" value="<?php echo htmlspecialchars($_POST['nombre_completo'] ?? ''); ?>">
            </div>
            <div>
                <label class="form-label">RUC / NIT / Cédula</label>
                <input type="text" name="ruc_nit" class="form-input" placeholder="Ej. 12345678-9" value="<?php echo htmlspecialchars($_POST['ruc_nit'] ?? ''); ?>">
            </div>
        </div>

        <div class="form-row">
            <div>
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-input" placeholder="correo@ejemplo.com" value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">
            </div>
            <div>
                <label class="form-label">Teléfono principal</label>
                <input type="text" name="telefono" class="form-input" placeholder="Ej. +58 414 0000000" value="<?php echo htmlspecialchars($_POST['telefono'] ?? ''); ?>">
            </div>
        </div>

        <div class="form-row">
            <div>
                <label class="form-label">Teléfono alternativo</label>
                <input type="text" name="telefono_alternativo" class="form-input" placeholder="Opcional" value="<?php echo htmlspecialchars($_POST['telefono_alternativo'] ?? ''); ?>">
            </div>
            <div>
                <label class="form-label">Ciudad</label>
                <input type="text" name="ciudad" class="form-input" placeholder="Ej. Mérida" value="<?php echo htmlspecialchars($_POST['ciudad'] ?? ''); ?>">
            </div>
        </div>

        <div class="form-row-full">
            <label class="form-label">Dirección</label>
            <textarea name="direccion" class="form-input" rows="2" placeholder="Calle, sector, referencias..."><?php echo htmlspecialchars($_POST['direccion'] ?? ''); ?></textarea>
        </div>

        <div class="form-row">
            <div>
                <label class="form-label">Tipo de cliente</label>
                <select name="tipo_cliente" class="form-input">
                    <option value="Minorista" <?php echo ($_POST['tipo_cliente'] ?? '') === 'Minorista' ? 'selected' : ''; ?>>Minorista</option>
                    <option value="Mayorista" <?php echo ($_POST['tipo_cliente'] ?? '') === 'Mayorista' ? 'selected' : ''; ?>>Mayorista</option>
                    <option value="Distribuidor" <?php echo ($_POST['tipo_cliente'] ?? '') === 'Distribuidor' ? 'selected' : ''; ?>>Distribuidor</option>
                </select>
            </div>
            <div>
                <label class="form-label">Límite de crédito ($)</label>
                <input type="number" name="limite_credito" class="form-input" min="0" step="0.01" placeholder="0.00" value="<?php echo htmlspecialchars($_POST['limite_credito'] ?? '0'); ?>">
            </div>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn-primary" style="padding:10px 24px;">Guardar Cliente</button>
            <a href="/clientes" style="padding:10px 20px;border-radius:var(--radius-default);background:var(--surface-container);color:var(--text-on-surface);font-weight:600;text-decoration:none;font-size:14px;">Cancelar</a>
        </div>
    </form>
</div>

<?php include APP_PATH . '/views/layout/footer.php'; ?>
