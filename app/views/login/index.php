<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión | DOMPLA CAMPO</title>
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Manrope:wght@700;800&display=swap" rel="stylesheet">
    <!-- Base Styles -->
    <style>
        :root {
            --primary: #173901;
            --primary-container: #2D5016;
            --on-primary: #ffffff;
            --surface: #f9f9f9;
            --surface-variant: #e2e2e2;
            --on-surface: #1a1c1c;
            --error: #ba1a1a;
            --error-container: #ffdad6;
            --outline: #73796c;
            --font-display: 'Manrope', sans-serif;
            --font-body: 'Inter', sans-serif;
            --border-radius: 12px;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: var(--font-body);
            background-color: var(--surface);
            color: var(--on-surface);
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            background: linear-gradient(135deg, #f0f4ec 0%, #dce4d5 100%);
            overflow: hidden;
        }

        /* Ambient Background Elements */
        .ambient-blob {
            position: absolute;
            width: 400px;
            height: 400px;
            background: radial-gradient(circle, rgba(45, 80, 22, 0.08) 0%, rgba(45, 80, 22, 0) 70%);
            border-radius: 50%;
            z-index: -1;
        }
        .blob-1 { top: -100px; right: -100px; }
        .blob-2 { bottom: -100px; left: -100px; }

        .login-container {
            width: 100%;
            max-width: 420px;
            padding: 20px;
        }

        .login-card {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.3);
            border-radius: 24px;
            padding: 40px;
            box-shadow: 0 20px 40px rgba(23, 57, 1, 0.05);
            text-align: center;
        }

        .logo-area {
            margin-bottom: 32px;
        }

        .logo-area img {
            max-width: 180px;
            height: auto;
        }

        .login-header h1 {
            font-family: var(--font-display);
            font-weight: 800;
            font-size: 24px;
            color: var(--primary);
            margin-bottom: 8px;
        }

        .login-header p {
            color: var(--outline);
            margin-bottom: 32px;
            font-size: 14px;
        }

        .form-group {
            text-align: left;
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 8px;
            color: var(--primary-container);
            padding-left: 4px;
        }

        .input-container {
            position: relative;
        }

        .input-container input {
            width: 100%;
            padding: 14px 16px;
            border-radius: var(--border-radius);
            border: 1.5px solid var(--surface-variant);
            background-color: #ffffff;
            font-family: var(--font-body);
            font-size: 15px;
            transition: all 0.3s ease;
            outline: none;
        }

        .input-container input:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 4px rgba(45, 80, 22, 0.1);
        }

        .error-message {
            background-color: var(--error-container);
            color: #93000a;
            padding: 12px;
            border-radius: 8px;
            font-size: 13px;
            margin-bottom: 24px;
            text-align: left;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .submit-btn {
            width: 100%;
            padding: 16px;
            border-radius: var(--border-radius);
            border: none;
            background: linear-gradient(to bottom, var(--primary), var(--primary-container));
            color: white;
            font-family: var(--font-display);
            font-weight: 700;
            font-size: 16px;
            cursor: pointer;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            box-shadow: 0 8px 16px rgba(23, 57, 1, 0.15);
            margin-top: 8px;
        }

        .submit-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 24px rgba(23, 57, 1, 0.25);
        }

        .submit-btn:active {
            transform: translateY(0);
        }

        .footer-links {
            margin-top: 32px;
            font-size: 13px;
            color: var(--outline);
        }

        .footer-links a {
            color: var(--primary);
            text-decoration: none;
            font-weight: 600;
        }

        /* Animations */
        @keyframes fadeInDown {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .login-card {
            animation: fadeInDown 0.6s ease-out;
        }
    </style>
</head>
<body>
    <div class="ambient-blob blob-1"></div>
    <div class="ambient-blob blob-2"></div>

    <div class="login-container">
        <div class="login-card">
            <div class="logo-area">
                <!-- Fallback to text if image not exists -->
                <h2 style="font-family: var(--font-display); color: var(--primary); opacity: 0.1;">DOMPLA CAMPO</h2>
            </div>
            
            <div class="login-header">
                <h1>Bienvenido</h1>
                <p>Ingresa tus credenciales para continuar</p>
            </div>

            <?php if (isset($_SESSION['error'])): ?>
                <div class="error-message">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="12" cy="12" r="10"></circle>
                        <line x1="12" y1="8" x2="12" y2="12"></line>
                        <line x1="12" y1="16" x2="12.01" y2="16"></line>
                    </svg>
                    <?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
                </div>
            <?php endif; ?>

            <form action="/login" method="POST">
                <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
                
                <div class="form-group">
                    <label for="email">Correo Electrónico</label>
                    <div class="input-container">
                        <input type="email" id="email" name="email" placeholder="admin@domplacampo.com" required autocomplete="email">
                    </div>
                </div>

                <div class="form-group">
                    <label for="password">Contraseña</label>
                    <div class="input-container">
                        <input type="password" id="password" name="password" placeholder="••••••••" required autocomplete="current-password">
                    </div>
                </div>

                <button type="submit" class="submit-btn">Entrar al Sistema</button>
            </form>

            <div class="footer-links">
                ¿Olvidaste tu contraseña? <a href="#">Contacta al administrador</a>
            </div>
        </div>
    </div>
</body>
</html>
