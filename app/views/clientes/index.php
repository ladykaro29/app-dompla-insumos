<?php
$pageTitle    = 'Clientes';
$pageSubtitle = count($clientes) . ' registros encontrados';
$extraCSS = '<style>
.table-wrap { background: var(--surface-elevated); border-radius: var(--radius-default); overflow: hidden; }
table { width: 100%; border-collapse: collapse; }
thead th { background: var(--bg-base); font-size: 12px; font-weight: 700; color: var(--text-on-surface-variant); text-transform: uppercase; letter-spacing: 0.5px; padding: 12px 16px; text-align: left; border-bottom: 1px solid var(--surface-variant); }
tbody td { padding: 14px 16px; font-size: 14px; border-bottom: 1px solid var(--surface-variant); vertical-align: middle; }
tbody tr:last-child td { border-bottom: none; }
tbody tr:hover { background: var(--bg-base); }
.badge { display: inline-block; font-size: 11px; font-weight: 600; padding: 3px 10px; border-radius: 999px; }
.badge-activo { background: #d1fae5; color: #065f46; }
.badge-inactivo { background: #fee2e2; color: #991b1b; }
.badge-suspendido { background: #fef3c7; color: #92400e; }
.badge-mayorista { background: #dbeafe; color: #1e40af; }
.badge-minorista { background: #f3e8ff; color: #6b21a8; }
.badge-distribuidor { background: #fce7f3; color: #9d174d; }
.action-btn { padding: 5px 10px; border-radius: 6px; font-size: 12px; font-weight: 600; text-decoration: none; display: inline-flex; align-items: center; gap: 4px; border: none; cursor: pointer; transition: opacity 0.15s; }
.action-btn:hover { opacity: 0.8; }
.btn-edit { background: var(--surface-container); color: var(--primary-deep); }
.btn-del { background: #fee2e2; color: #991b1b; }
.search-bar { display: flex; gap: 12px; margin-bottom: 20px; align-items: center; flex-wrap: wrap; }
.search-bar input, .search-bar select { padding: 9px 14px; border: 1px solid var(--surface-variant); border-radius: var(--radius-default); font-size: 14px; background: var(--surface-elevated); color: var(--text-on-surface); }
.search-bar input { min-width: 280px; }
.empty-state { text-align: center; padding: 60px 20px; color: var(--text-on-surface-variant); }
.empty-state svg { margin-bottom: 16px; opacity: 0.3; }
</style>';
include APP_PATH . '/views/layout/sidebar.php';
?>

<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
    <div></div>
    <a href="/clientes/crear" class="btn-primary" style="display:inline-flex;align-items:center;gap:8px;text-decoration:none;padding:10px 20px;font-size:14px;">
        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
        Nuevo Cliente
    </a>
</div>

<form method="GET" class="search-bar">
    <input type="text" name="q" value="<?php echo htmlspecialchars($busqueda); ?>" placeholder="Buscar por nombre, RUC/NIT o teléfono...">
    <select name="estado">
        <option value="">Todos los estados</option>
        <option value="Activo" <?php echo $estado === 'Activo' ? 'selected' : ''; ?>>Activo</option>
        <option value="Suspendido" <?php echo $estado === 'Suspendido' ? 'selected' : ''; ?>>Suspendido</option>
        <option value="Inactivo" <?php echo $estado === 'Inactivo' ? 'selected' : ''; ?>>Inactivo</option>
    </select>
    <button type="submit" class="btn-primary" style="padding:9px 18px;font-size:14px;">Buscar</button>
    <?php if ($busqueda || $estado): ?>
        <a href="/clientes" style="font-size:13px;color:var(--text-on-surface-variant);text-decoration:none;">Limpiar</a>
    <?php endif; ?>
</form>

<div class="table-wrap shadow-ambient">
    <?php if (empty($clientes)): ?>
    <div class="empty-state">
        <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/></svg>
        <p style="font-size:15px;font-weight:600;margin-bottom:8px;">No hay clientes</p>
        <p style="font-size:13px;">Crea el primer cliente con el botón "Nuevo Cliente".</p>
    </div>
    <?php else: ?>
    <table>
        <thead>
            <tr>
                <th>Cliente</th>
                <th>RUC / NIT</th>
                <th>Teléfono</th>
                <th>Tipo</th>
                <th>Estado</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($clientes as $c): ?>
            <tr>
                <td>
                    <div style="font-weight:600;"><?php echo htmlspecialchars($c['nombre_completo']); ?></div>
                    <?php if ($c['email']): ?>
                    <div style="font-size:12px;color:var(--text-on-surface-variant);"><?php echo htmlspecialchars($c['email']); ?></div>
                    <?php endif; ?>
                </td>
                <td><?php echo htmlspecialchars($c['ruc_nit'] ?? '—'); ?></td>
                <td><?php echo htmlspecialchars($c['telefono'] ?? '—'); ?></td>
                <td>
                    <?php $tipo = strtolower($c['tipo_cliente'] ?? 'minorista'); ?>
                    <span class="badge badge-<?php echo $tipo; ?>"><?php echo $c['tipo_cliente']; ?></span>
                </td>
                <td>
                    <?php $est = strtolower($c['estado'] ?? 'activo'); ?>
                    <span class="badge badge-<?php echo $est; ?>"><?php echo $c['estado']; ?></span>
                </td>
                <td style="white-space:nowrap;">
                    <a href="/clientes/<?php echo $c['id']; ?>/editar" class="action-btn btn-edit">
                        <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                        Editar
                    </a>
                    <form method="POST" action="/clientes/<?php echo $c['id']; ?>/eliminar" style="display:inline;" onsubmit="return confirm('¿Desactivar este cliente?')">
                        <input type="hidden" name="csrf_token" value="<?php echo Auth::generateCSRF(); ?>">
                        <button type="submit" class="action-btn btn-del">
                            <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14H6L5 6"/><path d="M10 11v6M14 11v6"/><path d="M9 6V4h6v2"/></svg>
                            Desactivar
                        </button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    <?php endif; ?>
</div>

<?php include APP_PATH . '/views/layout/footer.php'; ?>
