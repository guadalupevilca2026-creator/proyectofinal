<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Ingresar | NexTech</title>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="<?php echo e(asset('css/app.css')); ?>" rel="stylesheet">
    <style>
        /* Escena con perspectiva para movimiento 3D */
        body.login-body {
            position: relative;
            margin: 0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1.5rem;
            font-family: 'DM Sans', sans-serif;
            overflow: hidden;
            perspective: 1100px;
            background: #0b1120;
        }

        /* Capa de fondo animada con foto de dispositivos (laptops, tablets, auriculares, cargadores) */
        .bg-tech-motion {
            position: fixed;
            inset: -6%;
            z-index: 0;
            background:
                radial-gradient(circle at 20% 20%, rgba(37, 99, 235, 0.25), transparent 45%),
                linear-gradient(135deg, rgba(10, 17, 36, 0.78) 0%, rgba(15, 23, 42, 0.68) 100%),
                url('https://images.unsplash.com/photo-1498049794561-7780e7231661?auto=format&fit=crop&w=1920&q=85') no-repeat center center;
            background-size: cover;
            animation: techPanZoom 26s ease-in-out infinite alternate;
            pointer-events: none;
        }

        @keyframes techPanZoom {
            0% {
                transform: scale(1) translate3d(0, 0, 0);
            }
            50% {
                transform: scale(1.08) translate3d(-1.5%, -1%, 0);
            }
            100% {
                transform: scale(1.12) translate3d(1.5%, 1%, 0);
            }
        }

        .login-decoration {
            display: none !important;
        }

        /* Tarjeta dinámica con movimiento continuo + reacción al cursor */
        .login-card {
            position: relative;
            z-index: 2;
            width: 100%;
            max-width: 435px;
            background: rgba(248, 250, 252, 0.94);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.75);
            border-radius: 24px;
            padding: 2.35rem 2.2rem;
            box-shadow: 0 28px 60px -12px rgba(0, 0, 0, 0.68);
            color: #1e293b;
            transform-style: preserve-3d;
            transition: transform 0.18s ease-out, box-shadow 0.25s ease;
            animation: cardAppear 0.6s cubic-bezier(0.16, 1, 0.3, 1) both, floatGentle 4.5s ease-in-out 0.6s infinite;
        }

        /* Barra luminosa superior animada */
        .login-card::before {
            content: "";
            position: absolute;
            top: 0;
            left: 12%;
            right: 12%;
            height: 3px;
            border-radius: 0 0 999px 999px;
            background: linear-gradient(90deg, #2563eb, #06b6d4, #3b82f6);
            background-size: 200% 100%;
            animation: barSlide 3s linear infinite;
        }

        @keyframes barSlide {
            0% { background-position: 0% 50%; }
            100% { background-position: 200% 50%; }
        }

        @keyframes cardAppear {
            from {
                opacity: 0;
                transform: translateY(26px) scale(0.96);
            }
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        @keyframes floatGentle {
            0%, 100% {
                margin-top: 0px;
            }
            50% {
                margin-top: -10px;
            }
        }

        .login-card.is-tilting {
            animation-play-state: paused;
        }

        /* Marca */
        .login-brand {
            display: inline-flex;
            align-items: center;
            gap: 0.75rem;
            text-decoration: none;
            margin-bottom: 1.25rem;
        }

        .login-brand .brand-icon {
            width: 44px;
            height: 44px;
            border-radius: 13px;
            background: linear-gradient(135deg, #2563eb, #1d4ed8);
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.35rem;
            box-shadow: 0 8px 18px rgba(37, 99, 235, 0.35);
            animation: iconPulse 3.2s ease-in-out infinite;
        }

        @keyframes iconPulse {
            0%, 100% { transform: scale(1) rotate(0deg); }
            50% { transform: scale(1.07) rotate(-5deg); }
        }

        .login-brand span {
            font-family: 'Manrope', sans-serif;
            font-weight: 800;
            font-size: 1.35rem;
            color: #0f172a;
            line-height: 1.1;
        }

        .login-brand .brand-light {
            color: #2563eb;
        }

        .login-brand small {
            display: block;
            font-family: 'DM Sans', sans-serif;
            font-size: 0.68rem;
            font-weight: 700;
            letter-spacing: 0.08em;
            color: #64748b;
            margin-top: 2px;
        }

        /* Encabezado */
        .login-intro .eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            font-size: 0.72rem;
            font-weight: 700;
            letter-spacing: 0.09em;
            color: #1d4ed8;
            background: rgba(37, 99, 235, 0.12);
            padding: 0.28rem 0.7rem;
            border-radius: 999px;
            margin-bottom: 0.6rem;
        }

        .login-intro h1 {
            font-family: 'Manrope', sans-serif;
            font-size: 1.7rem;
            font-weight: 800;
            color: #0f172a;
            line-height: 1.2;
            margin: 0 0 0.45rem 0;
        }

        .login-intro p {
            font-size: 0.92rem;
            color: #475569;
            margin: 0 0 1.35rem 0;
        }

        /* Campos con respuesta dinámica */
        .field-group {
            margin-bottom: 1.05rem;
        }

        .field-group label {
            display: block;
            font-size: 0.85rem;
            font-weight: 600;
            color: #334155;
            margin-bottom: 0.38rem;
            transition: color 0.2s ease, transform 0.2s ease;
        }

        .field-group.is-focused label {
            color: #1d4ed8;
            transform: translateX(3px);
        }

        .input-wrapper {
            position: relative;
            display: flex;
            align-items: center;
        }

        .input-wrapper .field-icon {
            position: absolute;
            left: 0.95rem;
            color: #94a3b8;
            font-size: 1rem;
            pointer-events: none;
            transition: color 0.2s ease, transform 0.18s ease;
        }

        .field-group.is-focused .input-wrapper .field-icon {
            color: #2563eb;
        }

        .field-icon.key-bump {
            transform: scale(1.25) rotate(-8deg) !important;
        }

        .login-card form input {
            width: 100%;
            box-sizing: border-box;
            padding: 0.78rem 2.6rem 0.78rem 2.55rem;
            margin-bottom: 0 !important;
            border: 1.5px solid #e2e8f0;
            border-radius: 12px;
            background: #ffffff;
            font-family: 'DM Sans', sans-serif;
            font-size: 0.95rem;
            color: #0f172a;
            transition: border-color 0.2s ease, box-shadow 0.2s ease, transform 0.16s ease;
        }

        .login-card form input:focus {
            outline: none;
            border-color: #2563eb;
            box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.16);
            transform: translateY(-2px);
        }

        .toggle-password-btn {
            position: absolute;
            right: 0.65rem;
            background: transparent;
            border: none;
            color: #64748b;
            font-size: 1.05rem;
            padding: 0.3rem;
            border-radius: 8px;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: color 0.2s ease, background 0.2s ease, transform 0.15s ease;
        }

        .toggle-password-btn:hover {
            color: #0f172a;
            background: rgba(15, 23, 42, 0.06);
            transform: scale(1.08);
        }

        .caps-warning {
            display: none;
            align-items: center;
            gap: 0.4rem;
            font-size: 0.78rem;
            font-weight: 600;
            color: #b45309;
            background: #fef3c7;
            border: 1px solid #fde68a;
            border-radius: 8px;
            padding: 0.4rem 0.7rem;
            margin-top: 0.45rem;
        }

        .caps-warning.active {
            display: inline-flex;
        }

        .login-error {
            background: #fef2f2;
            color: #b91c1c;
            border: 1px solid #fecaca;
            padding: 0.7rem 0.9rem;
            border-radius: 11px;
            font-size: 0.85rem;
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            gap: 0.45rem;
        }

        /* Botón principal dinámico */
        .login-card .btn.primary.full {
            width: 100%;
            padding: 0.9rem 1.2rem;
            border: none;
            border-radius: 12px;
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
            color: #ffffff;
            font-family: 'DM Sans', sans-serif;
            font-size: 0.98rem;
            font-weight: 700;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.55rem;
            box-shadow: 0 12px 22px -6px rgba(15, 23, 42, 0.45);
            transition: transform 0.16s ease, background 0.25s ease, box-shadow 0.25s ease;
        }

        .login-card .btn.primary.full:hover:not(:disabled) {
            background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
            box-shadow: 0 14px 26px -6px rgba(37, 99, 235, 0.5);
            transform: translateY(-2px) scale(1.01);
        }

        .login-card .btn.primary.full:hover:not(:disabled) #submitIcon {
            transform: translateX(4px);
        }

        #submitIcon {
            transition: transform 0.2s ease;
        }

        .login-card .btn.primary.full:active:not(:disabled) {
            transform: translateY(0) scale(0.98);
        }

        .login-card .btn.primary.full:disabled {
            opacity: 0.82;
            cursor: wait;
        }

        .spin {
            animation: spinAnim 0.85s linear infinite;
        }

        @keyframes spinAnim {
            to { transform: rotate(360deg); }
        }

        .login-foot {
            display: block;
            text-align: center;
            margin-top: 1.4rem;
            font-size: 0.78rem;
            color: #64748b;
        }
    </style>
</head>
<body class="login-body">
    <div class="bg-tech-motion" aria-hidden="true"></div>
    <div class="login-decoration"></div>

    <section class="login-card" id="loginCard">
        <a class="brand login-brand">
            <span class="brand-icon"><i class="bi bi-bag-check-fill"></i></span>
            <span>Nex<span class="brand-light">Tech</span><small>GESTIÓN COMERCIAL</small></span>
        </a>
        <div class="login-intro">
            <span class="eyebrow"><i class="bi bi-cpu"></i> BIENVENIDO</span>
            <h1>Conecta tu mundo,<br>impulsa tus ventas.</h1>
            <p>Inicia sesión para controlar tu stock y ventas del día.</p>
        </div>

        <form id="loginForm" method="POST" action="<?php echo e(route('login.post')); ?>">
            <?php echo csrf_field(); ?>

            <div class="field-group">
                <label for="usuarioInput">USUARIO</label>
                <div class="input-wrapper">
                    <i class="bi bi-person field-icon"></i>
                    <input id="usuarioInput" type="text" name="usuario" value="<?php echo e(old('usuario')); ?>" placeholder="admin" required autofocus>
                </div>
            </div>

            <div class="field-group">
                <label for="passwordInput">CONTRASEÑA</label>
                <div class="input-wrapper">
                    <i class="bi bi-lock field-icon"></i>
                    <input id="passwordInput" type="password" name="password" placeholder="Ingresa tu contraseña" required>
                    <button type="button" class="toggle-password-btn" id="togglePassword" aria-label="Mostrar u ocultar contraseña" title="Mostrar u ocultar contraseña">
                        <i class="bi bi-eye" id="togglePasswordIcon"></i>
                    </button>
                </div>
                <div class="caps-warning" id="capsWarning">
                    <i class="bi bi-capslock-fill"></i>
                    <span>Bloq Mayús está activado</span>
                </div>
            </div>

            <?php if($errors->any()): ?>
                <div class="login-error">
                    <i class="bi bi-exclamation-circle-fill"></i>
                    <span><?php echo e($errors->first()); ?></span>
                </div>
            <?php endif; ?>

            <button type="submit" class="btn primary full" id="submitBtn">
                <span id="submitText">INICIAR SESION</span>
                <i class="bi bi-arrow-right" id="submitIcon"></i>
            </button>
        </form>

        <small class="login-foot"> <?php echo e(date('Y')); ?> VENTAS NexTech · Acceso seguro</small>
    </section>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const card = document.getElementById('loginCard');

            // Movimiento 3D suave al mover el mouse sobre el formulario
            if (card) {
                card.addEventListener('mousemove', function (e) {
                    const rect = card.getBoundingClientRect();
                    const x = (e.clientX - rect.left) / rect.width - 0.5;
                    const y = (e.clientY - rect.top) / rect.height - 0.5;
                    const rotateY = x * 10;
                    const rotateX = -y * 10;
                    card.classList.add('is-tilting');
                    card.style.transform = `rotateX(${rotateX.toFixed(2)}deg) rotateY(${rotateY.toFixed(2)}deg) scale(1.015)`;
                });

                card.addEventListener('mouseleave', function () {
                    card.classList.remove('is-tilting');
                    card.style.transform = '';
                });
            }

            // Foco y rebote de ícono al escribir
            document.querySelectorAll('.field-group input').forEach(function (input) {
                const group = input.closest('.field-group');
                const icon = group ? group.querySelector('.field-icon') : null;

                input.addEventListener('focus', function () {
                    if (group) group.classList.add('is-focused');
                });

                input.addEventListener('blur', function () {
                    if (group) group.classList.remove('is-focused');
                });

                input.addEventListener('input', function () {
                    if (!icon) return;
                    icon.classList.remove('key-bump');
                    void icon.offsetWidth;
                    icon.classList.add('key-bump');
                    setTimeout(function () {
                        icon.classList.remove('key-bump');
                    }, 160);
                });
            });

            // Mostrar / ocultar contraseña y detectar Bloq Mayús
            const toggleBtn = document.getElementById('togglePassword');
            const passwordInput = document.getElementById('passwordInput');
            const toggleIcon = document.getElementById('togglePasswordIcon');

            if (toggleBtn && passwordInput && toggleIcon) {
                toggleBtn.addEventListener('click', function () {
                    const isPassword = passwordInput.type === 'password';
                    passwordInput.type = isPassword ? 'text' : 'password';
                    toggleIcon.className = isPassword ? 'bi bi-eye-slash' : 'bi bi-eye';
                    passwordInput.focus();
                });

                const capsWarning = document.getElementById('capsWarning');
                function checkCapsLock(e) {
                    if (!capsWarning || typeof e.getModifierState !== 'function') return;
                    capsWarning.classList.toggle('active', e.getModifierState('CapsLock'));
                }
                passwordInput.addEventListener('keyup', checkCapsLock);
                passwordInput.addEventListener('keydown', checkCapsLock);
            }

            // Estado de carga al enviar
            const loginForm = document.getElementById('loginForm');
            const submitBtn = document.getElementById('submitBtn');
            const submitText = document.getElementById('submitText');
            const submitIcon = document.getElementById('submitIcon');

            if (loginForm && submitBtn && submitText && submitIcon) {
                loginForm.addEventListener('submit', function () {
                    if (!loginForm.checkValidity()) return;
                    submitBtn.disabled = true;
                    submitText.textContent = 'Ingresando...';
                    submitIcon.className = 'bi bi-arrow-repeat spin';
                });
            }
        });
    </script>
</body>
</html><?php /**PATH C:\wamp64\www\ventas-promax\ventas_promax\resources\views/auth/login.blade.php ENDPATH**/ ?>