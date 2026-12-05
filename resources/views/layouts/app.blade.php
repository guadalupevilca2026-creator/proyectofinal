<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>@yield('title','Panel') | Ventas Pro</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    <style>
        /* Tarjeta de imagen real y dinámica dentro del menú principal */
        .sidebar-showcase-box {
            margin: 0.9rem 0 0.85rem 0;
            border-radius: 14px;
            overflow: hidden;
            position: relative;
            height: 112px;
            border: 1px solid rgba(148, 163, 184, 0.25);
            box-shadow: 0 10px 22px rgba(2, 6, 23, 0.45);
            perspective: 700px;
        }

        .sidebar-showcase-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
            transition: transform 0.25s ease-out;
            animation: sidebarImgMotion 16s ease-in-out infinite alternate;
        }

        @keyframes sidebarImgMotion {
            0% {
                transform: scale(1.03) translate3d(0%, 0%, 0);
            }
            50% {
                transform: scale(1.12) translate3d(-2%, -1.5%, 0);
            }
            100% {
                transform: scale(1.15) translate3d(2%, 1.5%, 0);
            }
        }

        .sidebar-showcase-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(180deg, rgba(15, 23, 42, 0.12) 0%, rgba(15, 23, 42, 0.78) 100%);
            display: flex;
            align-items: flex-end;
            padding: 0.55rem 0.7rem;
            pointer-events: none;
        }

        .sidebar-showcase-overlay span {
            font-size: 0.72rem;
            font-weight: 600;
            letter-spacing: 0.04em;
            color: #f8fafc;
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
        }
    </style>
</head>
<body>
    <aside class="sidebar">
        <a class="brand" href="{{ route('dashboard') }}">
            <span class="brand-icon"><i class="bi bi-bag-check-fill"></i></span>
            <span>NEX<span class="brand-light">TECH</span><small>GESTIÓN COMERCIAL</small></span>
        </a>
        <div class="nav-caption">MENÚ PRINCIPAL</div>
        <a class="nav-link {{ request()->routeIs('dashboard')?'active':'' }}" href="{{ route('dashboard') }}"><i class="bi bi-grid-1x2-fill"></i> Panel general</a>
        <a class="nav-link {{ request()->routeIs('clientes.*')?'active':'' }}" href="{{ route('clientes.index') }}"><i class="bi bi-people-fill"></i> Clientes</a>
        <a class="nav-link {{ request()->routeIs('productos.*')?'active':'' }}" href="{{ route('productos.index') }}"><i class="bi bi-box-seam-fill"></i> Productos</a>
        <a class="nav-link {{ request()->routeIs('ventas.*')?'active':'' }}" href="{{ route('ventas.index') }}"><i class="bi bi-receipt-cutoff"></i> Ventas</a>

        <div class="sidebar-bottom">
            <div class="help-card">
                <i class="bi bi-headset"></i>
                <b>¿Necesitas ayuda?</b>
                <span>Tu negocio, siempre en orden.</span>
            </div>
            <div class="user-mini">
                <div class="avatar">{{ strtoupper(substr(auth()->user()->nombre,0,1)) }}</div>
                <div>
                    <b>{{ auth()->user()->nombre }}</b>
                    <small>Administrador</small>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="icon-btn" title="Cerrar sesión"><i class="bi bi-box-arrow-right"></i></button>
                </form>
            </div>
        </div>
    </aside>

    <main class="main">
        <header class="topbar">
            <div>
                <span class="eyebrow">GESTIÓN / @yield('section','RESUMEN')</span>
                <h1>@yield('heading','Panel general')</h1>
            </div>
            <div class="top-actions">
                <span class="today"><i class="bi bi-calendar3"></i> {{ now()->translatedFormat('d M, Y') }}</span>
                <span class="avatar avatar-top">{{ strtoupper(substr(auth()->user()->nombre,0,1)) }}</span>
            </div>
        </header>

        <div class="content">
            @if(session('success'))
                <div class="alert success"><i class="bi bi-check-circle-fill"></i>{{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="alert danger"><i class="bi bi-exclamation-circle-fill"></i>{{ session('error') }}</div>
            @endif
            @if($errors->any())
                <div class="alert danger">
                    <i class="bi bi-exclamation-circle-fill"></i>
                    <div>
                        @foreach($errors->all() as $error)
                            <div>{{ $error }}</div>
                        @endforeach
                    </div>
                </div>
            @endif
            @yield('content')
        </div>

        <footer class="footer">© {{ date('Y') }} Ventas Pro <span>•</span> Sistema de gestión comercial</footer>
    </main>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const box = document.getElementById('sidebarShowcase');
            const img = document.getElementById('sidebarShowcaseImg');

            if (box && img) {
                box.addEventListener('mousemove', function (e) {
                    const rect = box.getBoundingClientRect();
                    const x = (e.clientX - rect.left) / rect.width - 0.5;
                    const y = (e.clientY - rect.top) / rect.height - 0.5;
                    img.style.animation = 'none';
                    img.style.transform = `scale(1.16) translate3d(${(x * -14).toFixed(1)}px, ${(y * -14).toFixed(1)}px, 0)`;
                });

                box.addEventListener('mouseleave', function () {
                    img.style.transform = '';
                    img.style.animation = 'sidebarImgMotion 16s ease-in-out infinite alternate';
                });
            }
        });
    </script>
</body>
</html>