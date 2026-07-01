<?php include APP_PATH . '/views/layout/sidebar.php'; ?>

<div style="background: white; border-radius: 16px; padding: 32px; box-shadow: 0 4px 12px rgba(0,0,0,0.03); border: 1px solid var(--surface-variant); max-width: 600px; margin: 0 auto;">
    
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
        <h2 style="margin: 0; font-size: 18px; color: var(--text-on-surface);">Datos del Registro</h2>
        <a href="/finanzas" style="color: var(--text-on-surface-variant); text-decoration: none; font-size: 14px; display: inline-flex; align-items: center; gap: 6px;">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M19 12H5M12 19l-7-7 7-7"/></svg>
            Volver
        </a>
    </div>

    <form action="/finanzas/nuevo" method="POST" enctype="multipart/form-data">
        <?php if (isset($registro)): ?>
        <input type="hidden" name="id" value="<?php echo $registro['id']; ?>">
        <?php endif; ?>
        
        <div style="margin-bottom: 20px;">
            <label style="display: block; font-size: 13px; font-weight: 700; color: var(--text-on-surface-variant); margin-bottom: 8px;">Tipo de Transacción *</label>
            <div style="display: flex; gap: 16px;">
                <label style="flex: 1; padding: 12px; border: 1px solid var(--surface-variant); border-radius: 8px; cursor: pointer; display: flex; align-items: center; gap: 8px; font-weight: 600; font-size: 14px;">
                    <input type="radio" name="tipo" value="ingreso" id="tipo_ingreso" required onchange="actualizarCategorias()" <?php echo (isset($registro) && $registro['tipo'] === 'ingreso') ? 'checked' : ''; ?>> Ingreso
                </label>
                <label style="flex: 1; padding: 12px; border: 1px solid var(--surface-variant); border-radius: 8px; cursor: pointer; display: flex; align-items: center; gap: 8px; font-weight: 600; font-size: 14px;">
                    <input type="radio" name="tipo" value="gasto" id="tipo_gasto" required onchange="actualizarCategorias()" <?php echo (isset($registro) && $registro['tipo'] === 'gasto') ? 'checked' : ''; ?>> Gasto
                </label>
            </div>
        </div>

        <div style="margin-bottom: 20px;">
            <label for="categoria_id" style="display: block; font-size: 13px; font-weight: 700; color: var(--text-on-surface-variant); margin-bottom: 8px;">Categoría *</label>
            <select name="categoria_id" id="categoria_id" required style="width: 100%; padding: 12px 16px; border-radius: 8px; border: 1px solid #d1d5db; font-size: 14px; font-family: inherit;">
                <option value="">Seleccione una categoría</option>
                <?php foreach ($categorias as $cat): ?>
                    <option value="<?php echo $cat['id']; ?>" data-tipo="<?php echo $cat['tipo']; ?>" <?php echo (isset($registro) && $registro['categoria_id'] == $cat['id']) ? 'selected' : ''; ?> style="display: none;">
                        <?php echo htmlspecialchars($cat['nombre']); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div style="margin-bottom: 20px;">
            <label for="concepto" style="display: block; font-size: 13px; font-weight: 700; color: var(--text-on-surface-variant); margin-bottom: 8px;">Concepto / Descripción *</label>
            <input type="text" name="concepto" id="concepto" required placeholder="Ej. Aporte para gastos operativos, Uniformes, etc." value="<?php echo isset($registro) ? htmlspecialchars($registro['concepto']) : ''; ?>" style="width: 100%; padding: 12px 16px; border-radius: 8px; border: 1px solid #d1d5db; font-size: 14px; font-family: inherit;">
        </div>
        
        <div style="display: flex; gap: 16px; margin-bottom: 20px;">
            <div style="flex: 1;">
                <label for="monto" style="display: block; font-size: 13px; font-weight: 700; color: var(--text-on-surface-variant); margin-bottom: 8px;">Monto ($) *</label>
                <input type="number" step="0.01" min="0.01" name="monto" id="monto" required placeholder="0.00" value="<?php echo isset($registro) ? $registro['monto'] : ''; ?>" style="width: 100%; padding: 12px 16px; border-radius: 8px; border: 1px solid #d1d5db; font-size: 14px; font-family: inherit;">
            </div>
            <div style="flex: 1;">
                <label for="fecha" style="display: block; font-size: 13px; font-weight: 700; color: var(--text-on-surface-variant); margin-bottom: 8px;">Fecha *</label>
                <input type="date" name="fecha" id="fecha" value="<?php echo isset($registro) ? $registro['fecha'] : date('Y-m-d'); ?>" required style="width: 100%; padding: 12px 16px; border-radius: 8px; border: 1px solid #d1d5db; font-size: 14px; font-family: inherit;">
            </div>
        </div>

        <div style="margin-bottom: 20px;">
            <label for="observacion" style="display: block; font-size: 13px; font-weight: 700; color: var(--text-on-surface-variant); margin-bottom: 8px;">Observaciones (Opcional)</label>
            <textarea name="observacion" id="observacion" rows="3" placeholder="Información adicional sobre la transacción..." style="width: 100%; padding: 12px 16px; border-radius: 8px; border: 1px solid #d1d5db; font-size: 14px; font-family: inherit; resize: vertical;"><?php echo isset($registro) ? htmlspecialchars($registro['observacion']) : ''; ?></textarea>
        </div>

        <div style="margin-bottom: 24px;">
            <label style="display: block; font-size: 13px; font-weight: 700; color: var(--text-on-surface-variant); margin-bottom: 8px;">Comprobantes (Opcional, máx 5)</label>
            <div style="border: 2px dashed #d1d5db; border-radius: 8px; padding: 24px; text-align: center; background-color: #f9fafb; cursor: pointer;" onclick="document.getElementById('comprobantes').click()">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#6b7280" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="margin: 0 auto 8px;"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>
                <div style="font-size: 14px; font-weight: 600; color: #4b5563; margin-bottom: 4px;">Haz clic para subir comprobantes</div>
                <div style="font-size: 12px; color: #6b7280;">Soporta JPG, PNG, PDF (Máx 5 archivos)</div>
                <input type="file" name="comprobantes[]" id="comprobantes" multiple accept="image/*,.pdf" style="display: none;" onchange="mostrarNombreArchivos(this)">
            </div>
            <div id="file-names" style="margin-top: 8px; font-size: 13px; color: var(--primary-deep); font-weight: 600;"></div>
            <?php if (isset($registro) && !empty($registro['comprobante'])): 
                $archivos = json_decode($registro['comprobante'], true);
                if (is_array($archivos)):
            ?>
            <div style="margin-top: 8px; font-size: 12px; color: #6b7280;">Archivos actuales: <?php echo count($archivos); ?> archivos adjuntos. Si subes nuevos archivos, reemplazarán a los anteriores.</div>
            <?php endif; endif; ?>
        </div>

        <div style="display: flex; gap: 16px; justify-content: flex-end; border-top: 1px solid var(--surface-variant); padding-top: 24px;">
            <button type="button" onclick="window.location.href='/finanzas'" style="padding: 12px 24px; border-radius: 8px; background: white; border: 1px solid #d1d5db; font-size: 14px; font-weight: 700; cursor: pointer; color: var(--text-on-surface);">
                Cancelar
            </button>
            <button type="submit" style="padding: 12px 24px; border-radius: 8px; background: var(--primary-deep); border: none; font-size: 14px; font-weight: 700; cursor: pointer; color: white;">
                Guardar Registro
            </button>
        </div>
    </form>
</div>

<script>
function actualizarCategorias() {
    const tipoRadio = document.querySelector('input[name="tipo"]:checked');
    if (!tipoRadio) return;
    const tipo = tipoRadio.value;
    const select = document.getElementById('categoria_id');
    const options = select.querySelectorAll('option[data-tipo]');
    
    let hasSelected = false;
    options.forEach(opt => {
        if (opt.getAttribute('data-tipo') === tipo) {
            opt.style.display = '';
            if (opt.selected) hasSelected = true;
        } else {
            opt.style.display = 'none';
        }
    });
    if (!hasSelected) {
        select.value = ''; // Reset select
    }
}

// Inicializar si ya hay un tipo seleccionado
document.addEventListener('DOMContentLoaded', function() {
    if (document.querySelector('input[name="tipo"]:checked')) {
        actualizarCategorias();
    }
});

function mostrarNombreArchivos(input) {
    const fileNamesDiv = document.getElementById('file-names');
    if (input.files && input.files.length > 0) {
        if (input.files.length > 5) {
            alert('Solo puedes seleccionar un máximo de 5 archivos.');
            input.value = ''; // Limpiar selección
            fileNamesDiv.innerHTML = '';
            return;
        }
        
        let nombres = [];
        for (let i = 0; i < input.files.length; i++) {
            nombres.push(input.files[i].name);
        }
        fileNamesDiv.innerHTML = 'Archivos seleccionados:<br>• ' + nombres.join('<br>• ');
    } else {
        fileNamesDiv.innerHTML = '';
    }
}
</script>

<?php include APP_PATH . '/views/layout/footer.php'; ?>
