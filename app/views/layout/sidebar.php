<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($pageTitle) ? htmlspecialchars($pageTitle) . ' | DOMPLA' : 'DOMPLA CAMPO'; ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/css/style.css">
    <style>
        body { font-family: 'Plus Jakarta Sans', system-ui, sans-serif !important; }
        h1, h2, h3, h4 { font-family: 'Plus Jakarta Sans', system-ui, sans-serif !important; }
    </style>
    <style>
        body { display: flex; min-height: 100vh; background-color: var(--bg-base); }

        .sidebar {
            width: 280px;
            min-width: 280px;
            background-color: var(--primary-deep);
            background-image: linear-gradient(180deg, var(--primary-deep) 0%, #0d2101 100%);
            padding: 0;
            display: flex;
            flex-direction: column;
            position: fixed;
            top: 0; left: 0; bottom: 0;
            z-index: 100;
            box-shadow: 4px 0 24px rgba(0,0,0,0.1);
        }

        .sidebar-logo {
            padding: 32px 24px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 20px;
            background: rgba(255,255,255,0.03);
            border-bottom: 1px solid rgba(255,255,255,0.05);
        }

        .sidebar-logo img {
            width: 180px;
            height: auto;
            object-fit: contain;
            filter: drop-shadow(0 4px 12px rgba(0,0,0,0.2));
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            background: white;
            padding: 10px;
            border-radius: 24px;
        }

        .sidebar-logo:hover img {
            transform: scale(1.08) rotate(-2deg);
        }

        .nav-section-label {
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 2.5px;
            color: rgba(255,255,255,0.25);
            text-transform: uppercase;
            padding: 32px 32px 16px;
        }

        .nav-menu { 
            list-style: none; 
            padding: 0 20px; 
            flex: 0; 
        }

        .nav-item { 
            margin-bottom: 8px; 
        }

        .nav-link {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 14px 18px;
            text-decoration: none;
            color: rgba(255,255,255,0.55);
            font-weight: 700;
            font-size: 14px;
            border-radius: 16px;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
        }

        .nav-link:hover { 
            background: rgba(255,255,255,0.04); 
            color: white; 
            padding-left: 22px;
        }

        .nav-link.active { 
            background: linear-gradient(90deg, rgba(255,255,255,0.12) 0%, rgba(255,255,255,0.02) 100%);
            color: white; 
            box-shadow: inset 0 0 0 1px rgba(255,255,255,0.1);
        }

        .nav-link.active::before {
            content: '';
            position: absolute;
            left: 0;
            top: 50%;
            transform: translateY(-50%);
            width: 5px;
            height: 24px;
            background: #fff;
            border-radius: 0 4px 4px 0;
            box-shadow: 0 0 15px rgba(255,255,255,0.5);
        }

        .nav-link svg { 
            flex-shrink: 0; 
            opacity: 0.5; 
            transition: all 0.3s;
        }

        .nav-link:hover svg, .nav-link.active svg { 
            opacity: 1; 
            transform: scale(1.15) rotate(5deg);
        }

        .sidebar-footer {
            margin-top: auto;
            padding: 32px 20px;
            border-top: 1px solid rgba(255,255,255,0.05);
        }

        .nav-link.danger { 
            color: #ff9999; 
            background: rgba(255,0,0,0.05);
        }

        .nav-link.danger:hover { 
            background: rgba(255,50,50,0.15); 
            color: #ffb3b3; 
        }

        .main-wrapper {
            margin-left: 280px;
            flex: 1;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        .top-bar {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid var(--surface-variant);
            padding: 16px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 50;
        }

        .top-bar-title { 
            font-size: 22px; 
            font-weight: 800;
            font-family: var(--font-display); 
            color: var(--primary-deep); 
            letter-spacing: -0.5px;
        }

        .top-bar-subtitle { 
            font-size: 13px; 
            color: var(--text-on-surface-variant); 
            margin-top: 2px;
            font-weight: 500;
        }

        .user-chip {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 6px 16px 6px 6px;
            background: white;
            border-radius: 100px;
            border: 1px solid var(--surface-variant);
            box-shadow: 0 2px 4px rgba(0,0,0,0.02);
            transition: all 0.2s;
        }

        .user-chip:hover {
            border-color: var(--primary-container);
            box-shadow: 0 4px 8px rgba(0,0,0,0.05);
        }

        .user-avatar {
            width: 36px; height: 36px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary-deep), var(--primary-container));
            color: white;
            display: flex; align-items: center; justify-content: center;
            font-weight: 800; font-size: 14px;
        }

        .user-name { font-weight: 700; font-size: 14px; color: var(--text-on-surface); }
        .user-role { font-size: 11px; color: var(--text-on-surface-variant); text-transform: uppercase; letter-spacing: 0.8px; font-weight: 600; }

        .page-content { padding: 40px; flex: 1; }

        /* Flash messages */
        .flash { 
            padding: 16px 20px; 
            border-radius: 12px; 
            font-size: 14.5px; 
            font-weight: 600; 
            margin-bottom: 24px; 
            display: flex; 
            align-items: center; 
            gap: 12px; 
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
            animation: slideIn 0.3s ease-out;
        }

        @keyframes slideIn {
            from { transform: translateY(-10px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }

        .flash-success { background: #ecfdf5; color: #065f46; border: 1px solid #a7f3d0; }
        .flash-error { background: #fef2f2; color: #991b1b; border: 1px solid #fecaca; }
        .flash-warning { background: #fffbeb; color: #92400e; border: 1px solid #fde68a; }
    </style>
    <?php if (isset($extraCSS)) echo $extraCSS; ?>
</head>
<body>
<aside class="sidebar">
    <div class="sidebar-logo">
        <img src="/images/logo.png" alt="Dompla Insumos">
    </div>

    <?php $current = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH); ?>

    <div class="nav-section-label">Principal</div>
    <ul class="nav-menu">
        <li class="nav-item">
            <a href="/dashboard" class="nav-link <?php echo $current === '/dashboard' ? 'active' : ''; ?>">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
                <span>Dashboard</span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?php echo $current_page === 'asesor-ia' ? 'active' : ''; ?>" href="/asesor-ia">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="nav-icon"><path d="M12 8V4H8"/><rect width="16" height="12" x="4" y="8" rx="2"/><path d="M2 14h2"/><path d="M20 14h2"/><path d="M15 13v2"/><path d="M9 13v2"/></svg>
                <span>Asesor IA</span>
            </a>
        </li>
    </ul>

    <div class="sidebar-section">Configuración</div>
    <ul class="nav-menu">
        <li class="nav-item">
            <a href="/clientes" class="nav-link <?php echo strpos($current, '/clientes') === 0 ? 'active' : ''; ?>">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                <span>Clientes</span>
            </a>
        </li>
        <li class="nav-item">
            <a href="/facturacion" class="nav-link <?php echo strpos($current, '/facturacion') === 0 ? 'active' : ''; ?>">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><polyline points="10 9 9 9 8 9"/></svg>
                <span>Facturación</span>
            </a>
        </li>
        <li class="nav-item">
            <a href="/finanzas" class="nav-link <?php echo strpos($current, '/finanzas') === 0 ? 'active' : ''; ?>">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
                <span>Gastos e Ingresos</span>
            </a>
        </li>
    </ul>

    <div class="nav-section-label">Inventario</div>
    <ul class="nav-menu">
        <li class="nav-item">
            <a href="/inventario" class="nav-link <?php echo $current === '/inventario' ? 'active' : ''; ?>">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/></svg>
                <span>Lista de Productos</span>
            </a>
        </li>
        <li class="nav-item">
            <a href="/inventario/catalogo" class="nav-link <?php echo $current === '/inventario/catalogo' ? 'active' : ''; ?>">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h7v7H4V4z"/><path d="M13 4h7v7h-7V4z"/><path d="M4 13h7v7H4v-7z"/><path d="M13 13h7v7h-7v-7z"/></svg>
                <span>Catálogo Visual</span>
            </a>
        </li>
    </ul>

    <div style="flex:1;"></div>

    <div class="sidebar-footer">
        <a href="/logout" class="nav-link danger">
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
            <span>Cerrar Sesión</span>
        </a>
    </div>
</aside>

<div class="main-wrapper">
    <header class="top-bar">
        <div>
            <div class="top-bar-title"><?php echo isset($pageTitle) ? htmlspecialchars($pageTitle) : 'Dashboard'; ?></div>
            <?php if (isset($pageSubtitle)): ?>
            <div class="top-bar-subtitle"><?php echo htmlspecialchars($pageSubtitle); ?></div>
            <?php endif; ?>
        </div>
        <div class="user-chip">
            <div class="user-avatar"><?php echo strtoupper(substr($_SESSION['user_name'] ?? 'A', 0, 1)); ?></div>
            <div>
                <div class="user-name"><?php echo htmlspecialchars(explode(' ', $_SESSION['user_name'] ?? 'Admin')[0]); ?></div>
                <div class="user-role">Administrador</div>
            </div>
        </div>
    </header>

    <div class="page-content">
        <?php
        // Flash messages
        if (isset($_SESSION['flash'])):
            $flash = $_SESSION['flash'];
            unset($_SESSION['flash']);
            $type = $flash['type'] ?? 'success';
        ?>
        <div class="flash flash-<?php echo $type; ?>">
            <?php if ($type === 'success'): ?>
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
            <?php else: ?>
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
            <?php endif; ?>
            <?php echo htmlspecialchars($flash['message']); ?>
        </div>
        <?php endif; ?>
