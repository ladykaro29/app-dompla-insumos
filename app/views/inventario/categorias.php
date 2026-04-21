<?php
$pageTitle    = 'Categorías';
$pageSubtitle = 'Gestión de categorías de productos';
include APP_PATH . '/views/layout/sidebar.php';
?>

<div style="margin-bottom:32px;">
    <a href="/inventario" style="font-size:14px;color:var(--text-on-surface-variant);text-decoration:none;display:inline-flex;align-items:center;gap:8px; font-weight: 600; padding: 8px 16px; background: white; border-radius: 12px; border: 1px solid var(--surface-variant); transition: all 0.2s;">
        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="15 18 9 12 15 6"/></svg>
        Volver a Inventario
    </a>
</div>

<div style="display:grid;grid-template-columns: 350px 1fr;gap:32px;align-items: start;">
    <!-- Crear categoría -->
    <div style="background:white; border-radius: 20px; padding: 32px; border: 1px solid var(--surface-variant); box-shadow: 0 12px 32px rgba(0,0,0,0.04);">
        <h3 style="margin-bottom:24px; font-size:18px; font-weight: 800; color: var(--primary-deep); letter-spacing: -0.5px;">Nueva Categoría</h3>
        <form method="POST">
            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrf_token); ?>">
            <input type="hidden" name="action" value="crear">
            <div style="margin-bottom:20px;">
                <label style="display:block;font-size:13px;font-weight:700;color:var(--text-on-surface-variant);margin-bottom:8px; text-transform: uppercase; letter-spacing: 0.5px;">Nombre de la Categoría</label>
                <input type="text" name="nombre" class="form-control-premium" style="width:100%; box-sizing: border-box;" required placeholder="Ej. Herbicidas, Fungicidas...">
            </div>
            <div style="margin-bottom:24px;">
                <label style="display:block;font-size:13px;font-weight:700;color:var(--text-on-surface-variant);margin-bottom:8px; text-transform: uppercase; letter-spacing: 0.5px;">Descripción Breve</label>
                <textarea name="descripcion" class="form-control-premium" style="width:100%; box-sizing: border-box;" rows="3" placeholder="Define el propósito de esta categoría"></textarea>
            </div>
            <button type="submit" class="btn-primary" style="width:100%; padding: 14px; border-radius: 12px; font-weight: 800;">
                Guardar Categoría
            </button>
        </form>
    </div>

    <!-- Lista de categorías -->
    <div style="background:white; border-radius: 20px; padding: 32px; border: 1px solid var(--surface-variant); box-shadow: 0 12px 32px rgba(0,0,0,0.04);">
        <h3 style="margin-bottom:24px; font-size:18px; font-weight: 800; color: var(--primary-deep); letter-spacing: -0.5px;">Categorías Activas</h3>
        
        <?php if (empty($categorias)): ?>
        <div style="text-align:center; padding: 40px; color: var(--text-on-surface-variant);">
            <div style="font-size: 40px; margin-bottom: 12px; opacity: 0.3;">📂</div>
            <p style="font-size: 14px; font-weight: 600;">Aún no has creado categorías.</p>
        </div>
        <?php else: ?>
        <div style="display:grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap:16px;">
        <?php foreach ($categorias as $cat): ?>
            <div style="display:flex; flex-direction: column; justify-content: space-between; padding: 20px; background: var(--bg-base); border-radius: 16px; border: 1px solid var(--surface-variant); transition: all 0.2s;">
                <div style="margin-bottom: 16px;">
                    <div style="font-weight:800; font-size:15px; color: var(--primary-deep); margin-bottom: 4px;"><?php echo htmlspecialchars($cat['nombre']); ?></div>
                    <?php if ($cat['descripcion']): ?>
                    <div style="font-size:12px; color: var(--text-on-surface-variant); line-height: 1.4; font-weight: 500;"><?php echo htmlspecialchars($cat['descripcion']); ?></div>
                    <?php endif; ?>
                </div>
                <form method="POST" onsubmit="return confirm('¿Eliminar esta categoría?')" style="margin-top: auto;">
                    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrf_token); ?>">
                    <input type="hidden" name="action" value="eliminar">
                    <input type="hidden" name="id" value="<?php echo $cat['id']; ?>">
                    <button type="submit" style="background: white; color: #ef4444; border: 1px solid #fee2e2; padding: 6px 12px; border-radius: 8px; font-size: 11px; font-weight: 800; cursor: pointer; display: flex; align-items: center; gap: 4px; transition: all 0.2s;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg>
                        ELIMINAR
                    </button>
                </form>
            </div>
        <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>
</div>

<?php include APP_PATH . '/views/layout/footer.php'; ?>
