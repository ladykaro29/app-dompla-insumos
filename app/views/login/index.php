<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión | DOMPLA CAMPO</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --brand:       #173901;
            --brand-mid:   #1f4d01;
            --brand-light: #2a6302;
            --accent:      #4ade80;
            --white:       #ffffff;
            --slate-900:   #0f172a;
            --slate-700:   #334155;
            --slate-500:   #64748b;
            --slate-300:   #cbd5e1;
            --slate-100:   #f1f5f9;
            --slate-50:    #f8fafc;
            --error:       #dc2626;
            --error-bg:    #fef2f2;
            --error-border:#fecaca;
            --focus-ring:  #4ade80;
            --radius:      10px;
            --transition:  160ms ease;
            --font:        'Plus Jakarta Sans', system-ui, sans-serif;
        }

        html, body { height: 100%; }

        body {
            font-family: var(--font);
            background: var(--slate-50);
            display: flex;
            align-items: stretch;
            min-height: 100vh;
            color: var(--slate-900);
        }

        /* ── Left brand panel ─────────────────────────────────────── */
        .brand-panel {
            width: 48%;
            background: var(--brand);
            background-image: url('/images/login-bg.png');
            background-size: cover;
            background-position: center;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 80px 60px;
            position: relative;
            overflow: hidden;
        }

        /* Gradient overlay for better text readability */
        .brand-panel::before {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, rgba(23,57,1,0.85) 0%, rgba(13,33,1,0.6) 100%);
            z-index: 1;
        }

        .brand-glass-card {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 24px;
            padding: 48px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            z-index: 2;
            box-shadow: 0 24px 48px rgba(0,0,0,0.2);
            animation: fadeInScale 0.6s cubic-bezier(0.16, 1, 0.3, 1) both;
        }

        @keyframes fadeInScale {
            from { opacity: 0; transform: scale(0.95); }
            to { opacity: 1; transform: scale(1); }
        }

        .brand-logo {
            width: 200px;
            margin-bottom: 32px;
            transition: all 0.3s ease;
            position: relative;
        }

        .brand-logo:hover {
            transform: translateY(-4px);
        }

        .brand-headline {
            font-size: 32px;
            font-weight: 800;
            color: var(--white);
            line-height: 1.2;
            margin-bottom: 20px;
            letter-spacing: -1px;
            position: relative;
        }

        .brand-subtitle {
            font-size: 16px;
            color: rgba(255,255,255,0.8);
            line-height: 1.6;
            max-width: 340px;
            margin-bottom: 40px;
            position: relative;
        }

        .brand-stats {
            display: flex;
            gap: 24px;
            width: 100%;
            justify-content: center;
            position: relative;
        }

        .stat-item {
            flex: 1;
            padding: 16px;
            background: rgba(255,255,255,0.05);
            border-radius: 16px;
            border: 1px solid rgba(255,255,255,0.05);
            transition: background 0.3s;
            text-align: center;
        }

        .stat-item:hover {
            background: rgba(255,255,255,0.08);
        }

        .stat-num {
            font-size: 24px;
            font-weight: 800;
            color: var(--accent);
            line-height: 1;
        }

        .stat-label {
            font-size: 10px;
            color: rgba(255,255,255,0.5);
            margin-top: 6px;
            text-transform: uppercase;
            letter-spacing: 1px;
            font-weight: 700;
        }

        /* ── Right form panel ─────────────────────────────────────── */
        .form-panel {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 48px 32px;
            background: var(--slate-50);
        }

        .form-wrap {
            width: 100%;
            max-width: 400px;
            animation: fadeUp 0.4s ease both;
        }

        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(16px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        @media (prefers-reduced-motion: reduce) {
            .form-wrap { animation: none; }
        }

        .form-title {
            font-size: 24px;
            font-weight: 800;
            color: var(--slate-900);
            margin-bottom: 6px;
            letter-spacing: -0.3px;
        }

        .form-subtitle {
            font-size: 14px;
            color: var(--slate-500);
            margin-bottom: 32px;
            font-weight: 400;
        }

        /* Error */
        .error-box {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            background: var(--error-bg);
            border: 1px solid var(--error-border);
            color: var(--error);
            border-radius: var(--radius);
            padding: 12px 14px;
            font-size: 13px;
            font-weight: 500;
            margin-bottom: 20px;
        }

        .error-box svg { flex-shrink: 0; margin-top: 1px; }

        /* Form fields */
        .field {
            margin-bottom: 18px;
        }

        .field label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: var(--slate-700);
            margin-bottom: 7px;
        }

        .input-wrap {
            position: relative;
        }

        .field input {
            width: 100%;
            height: 48px;
            padding: 0 16px;
            border: 1.5px solid var(--slate-300);
            border-radius: var(--radius);
            font-size: 14px;
            font-family: var(--font);
            color: var(--slate-900);
            background: var(--white);
            transition: border-color var(--transition), box-shadow var(--transition);
            outline: none;
            -webkit-appearance: none;
        }

        .field input::placeholder { color: var(--slate-500); }

        .field input:hover { border-color: var(--slate-500); }

        .field input:focus {
            border-color: var(--brand);
            box-shadow: 0 0 0 3px rgba(23,57,1,0.12);
        }

        /* Password toggle */
        .field input[type="password"],
        .field input[data-type="password"] {
            padding-right: 48px;
        }

        .toggle-pass {
            position: absolute;
            right: 14px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            cursor: pointer;
            color: var(--slate-500);
            padding: 4px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 4px;
            transition: color var(--transition);
        }

        .toggle-pass:hover { color: var(--slate-700); }
        .toggle-pass:focus-visible {
            outline: 2px solid var(--brand);
            outline-offset: 2px;
        }

        /* Submit button */
        .btn-submit {
            width: 100%;
            height: 48px;
            margin-top: 24px;
            background: var(--brand);
            color: var(--white);
            border: none;
            border-radius: var(--radius);
            font-size: 15px;
            font-weight: 700;
            font-family: var(--font);
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            transition: background var(--transition), transform 80ms ease, box-shadow var(--transition);
            letter-spacing: 0.1px;
        }

        .btn-submit:hover { background: var(--brand-mid); box-shadow: 0 4px 16px rgba(23,57,1,0.25); }
        .btn-submit:active { transform: scale(0.99); }
        .btn-submit:focus-visible { outline: 3px solid var(--focus-ring); outline-offset: 2px; }

        .btn-submit:disabled {
            opacity: 0.7;
            cursor: not-allowed;
            transform: none;
        }

        .btn-submit .spinner {
            display: none;
            width: 18px;
            height: 18px;
            border: 2px solid rgba(255,255,255,0.3);
            border-top-color: white;
            border-radius: 50%;
            animation: spin 0.6s linear infinite;
        }

        @keyframes spin { to { transform: rotate(360deg); } }

        .btn-submit.loading .spinner { display: block; }
        .btn-submit.loading .btn-text { opacity: 0.7; }

        /* Footer */
        .form-footer {
            margin-top: 24px;
            text-align: center;
            font-size: 13px;
            color: var(--slate-500);
        }

        .form-footer a {
            color: var(--brand);
            font-weight: 600;
            text-decoration: none;
            transition: opacity var(--transition);
        }

        .form-footer a:hover { opacity: 0.75; }

        /* ── Responsive ───────────────────────────────────────────── */
        @media (max-width: 768px) {
            body { flex-direction: column; }

            .brand-panel {
                width: 100%;
                padding: 36px 24px 32px;
            }

            .brand-headline { font-size: 20px; }
            .brand-logo { width: 120px; margin-bottom: 24px; }
            .brand-stats { gap: 24px; margin-top: 28px; }
            .stat-num { font-size: 22px; }

            .form-panel { padding: 36px 24px; }
        }

        @media (max-width: 480px) {
            .brand-stats { display: none; }
        }
    </style>
</head>
<body>

    <!-- ── Brand Panel ─────────────────────────────────────────── -->
    <div class="brand-panel" aria-hidden="true">
        <div class="brand-glass-card">
            <img src="/images/logo.png" alt="" class="brand-logo">
            <h2 class="brand-headline">Cultivando el<br>Éxito Agrícola</h2>
            <p class="brand-subtitle">Gestión inteligente de insumos con tecnología de vanguardia para el campo.</p>

            <div class="brand-stats">
                <div class="stat-item">
                    <div class="stat-num">360°</div>
                    <div class="stat-label">Control</div>
                </div>
                <div class="stat-item">
                    <div class="stat-num">24/7</div>
                    <div class="stat-label">Acceso</div>
                </div>
                <div class="stat-item">
                    <div class="stat-num">100%</div>
                    <div class="stat-label">Seguro</div>
                </div>
            </div>
        </div>
    </div>

    <!-- ── Form Panel ──────────────────────────────────────────── -->
    <div class="form-panel">
        <div class="form-wrap">

            <h1 class="form-title">Iniciar sesión</h1>
            <p class="form-subtitle">Ingresa tus credenciales para acceder al panel.</p>

            <?php if (isset($_SESSION['error'])): ?>
            <div class="error-box" role="alert">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
                    <circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/>
                </svg>
                <span><?php echo htmlspecialchars($_SESSION['error']); unset($_SESSION['error']); ?></span>
            </div>
            <?php endif; ?>

            <form action="/login" method="POST" id="login-form" novalidate>
                <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">

                <div class="field">
                    <label for="email">Correo electrónico</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        placeholder="usuario@domplacampo.com"
                        autocomplete="email"
                        required
                        autofocus
                    >
                </div>

                <div class="field">
                    <label for="password">Contraseña</label>
                    <div class="input-wrap">
                        <input
                            type="password"
                            id="password"
                            name="password"
                            placeholder="••••••••"
                            autocomplete="current-password"
                            required
                        >
                        <button
                            type="button"
                            class="toggle-pass"
                            id="toggle-pass"
                            aria-label="Mostrar contraseña"
                            aria-pressed="false"
                        >
                            <!-- Eye icon -->
                            <svg id="icon-eye" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                                <circle cx="12" cy="12" r="3"/>
                            </svg>
                            <!-- Eye-off icon (hidden by default) -->
                            <svg id="icon-eye-off" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true" style="display:none;">
                                <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/>
                                <line x1="1" y1="1" x2="23" y2="23"/>
                            </svg>
                        </button>
                    </div>
                </div>

                <button type="submit" class="btn-submit" id="btn-submit">
                    <span class="spinner" aria-hidden="true"></span>
                    <span class="btn-text">Entrar al Sistema</span>
                </button>
            </form>

            <div class="form-footer">
                ¿Problemas técnicos? <a href="mailto:soporte@kickoffdevelopment.com">Contactar soporte</a>
            </div>

        </div>
    </div>

    <script>
    // Toggle contraseña
    const toggle = document.getElementById('toggle-pass');
    const passInput = document.getElementById('password');
    const eyeOn  = document.getElementById('icon-eye');
    const eyeOff = document.getElementById('icon-eye-off');

    toggle.addEventListener('click', () => {
        const isPass = passInput.type === 'password';
        passInput.type = isPass ? 'text' : 'password';
        eyeOn.style.display  = isPass ? 'none'  : 'block';
        eyeOff.style.display = isPass ? 'block' : 'none';
        toggle.setAttribute('aria-pressed', isPass ? 'true' : 'false');
        toggle.setAttribute('aria-label', isPass ? 'Ocultar contraseña' : 'Mostrar contraseña');
    });

    // Loading state al enviar
    document.getElementById('login-form').addEventListener('submit', function() {
        const btn = document.getElementById('btn-submit');
        btn.classList.add('loading');
        btn.disabled = true;
    });
    </script>

</body>
</html>
