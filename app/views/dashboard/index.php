<?php
/**
 * Dashboard View - Panel de Control
 */
if (!Auth::isLoggedIn()) {
    header('Location: /');
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | DOMPLA CAMPO</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Manrope:wght@700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #173901;
            --primary-container: #2D5016;
            --on-primary: #ffffff;
            --surface: #f9f9f9;
            --surface-container: #eeeeee;
            --on-surface: #1a1c1c;
            --font-display: 'Manrope', sans-serif;
            --font-body: 'Inter', sans-serif;
        }

        body {
            font-family: var(--font-body);
            background-color: var(--surface);
            margin: 0;
            display: flex;
        }

        .sidebar {
            width: 260px;
            background-color: var(--primary-container);
            color: white;
            height: 100vh;
            padding: 24px;
        }

        .main-content {
            flex: 1;
            padding: 40px;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 40px;
        }

        .header h1 {
            font-family: var(--font-display);
            font-weight: 800;
            color: var(--primary);
        }

        .welcome-card {
            background-color: white;
            border-radius: 16px;
            padding: 32px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.03);
            border: 1px solid var(--surface-container);
        }

        .logout-link {
            color: white;
            text-decoration: none;
            font-weight: 500;
            opacity: 0.8;
            transition: opacity 0.3s;
        }

        .logout-link:hover {
            opacity: 1;
        }
    </style>
</head>
<body>
    <div class="sidebar">
        <h2 style="font-family: var(--font-display); margin-bottom: 32px;">DOMPLA</h2>
        <nav>
            <p>Menu Principal</p>
            <br>
            <a href="/logout" class="logout-link">Cerrar Sesión</a>
        </nav>
    </div>
    
    <div class="main-content">
        <div class="header">
            <h1>Dashboard</h1>
            <div class="user-info">
                <strong><?php echo $_SESSION['user_name']; ?></strong>
            </div>
        </div>

        <div class="welcome-card">
            <h2>Bienvenido al Sistema Administrativo</h2>
            <p>Selecciona una opción en el menú para comenzar.</p>
        </div>
    </div>
</body>
</html>
