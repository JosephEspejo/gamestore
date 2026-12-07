<!DOCTYPE html>
<html lang="es" data-theme="dark" data-cover-fallback="{{ asset('images/game-fallback.svg') }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>GameStore - @yield('title')</title>
    <script>
        (function () {
            const savedTheme = localStorage.getItem('gamestore-theme');
            const preferred = savedTheme || (window.matchMedia('(prefers-color-scheme: light)').matches ? 'light' : 'dark');
            document.documentElement.setAttribute('data-theme', preferred);
        })();
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <nav class="navbar navbar-v2">
        <div class="logo">
            <a href="{{ route('inicio') }}">GameStore</a>
        </div>

        <div class="menu">
            <a href="{{ route('inicio') }}" @if(request()->routeIs('inicio')) aria-current="page" @endif>Inicio</a>
            <a href="{{ route('juegos.index') }}" @if(request()->routeIs('juegos.index', 'juegos.show')) aria-current="page" @endif>Catálogo</a>

            @auth
                @if(auth()->user()->rol === 'admin')
                    <a href="{{ route('admin.dashboard') }}">Panel</a>
                    <a href="{{ route('juegos.create') }}">Nuevo</a>
                    <a href="{{ route('admin.ventas') }}">Ventas</a>
                    <a href="{{ route('admin.reportes') }}">Reportes</a>
                    <a href="{{ route('admin.clientes') }}">Clientes</a>
                @else
                    <a href="{{ route('mis-compras') }}">Mis Compras</a>
                    <a href="{{ route('profile.edit') }}">Mi Perfil</a>
                @endif

                <form method="POST" action="{{ route('logout') }}" class="nav-logout-form">
                    @csrf
                    <button type="submit" class="nav-logout">Salir</button>
                </form>
            @else
                <a href="{{ route('login') }}">Iniciar sesión</a>
                <a href="{{ route('register') }}">Registro</a>
            @endauth

            <button type="button" class="theme-toggle" data-theme-toggle aria-label="Cambiar tema" title="Cambiar tema">
                <span class="theme-icon-dark"><svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="12" r="4"/><path d="M12 2v3m0 14v3M2 12h3m14 0h3M5 5l2 2m10 10 2 2M19 5l-2 2M7 17l-2 2"/></svg> Claro</span>
                <span class="theme-icon-light"><svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M21 13a9 9 0 0 1-10-10 9 9 0 1 0 10 10Z"/></svg> Oscuro</span>
            </button>
        </div>
    </nav>

    @auth
        @if(auth()->user()->rol === 'admin' && isset($alertasStockAdmin) && $alertasStockAdmin->isNotEmpty())
            <div class="admin-stock-banner">
                <div>
                    <strong>Alerta de inventario:</strong>
                    {{ $alertasStockAdmin->count() }} {{ $alertasStockAdmin->count() === 1 ? 'juego necesita' : 'juegos necesitan' }} atención.
                </div>
                <div class="admin-stock-banner-items">
                    @foreach($alertasStockAdmin->take(5) as $alerta)
                        <a href="{{ route('juegos.edit', $alerta->id) }}">
                            {{ $alerta->nombre }} — {{ $alerta->stock <= 0 ? 'SIN STOCK' : 'Stock: ' . $alerta->stock }}
                        </a>
                    @endforeach
                    @if($alertasStockAdmin->count() > 5)
                        <a href="{{ route('admin.dashboard') }}">Ver todas las alertas</a>
                    @endif
                </div>
            </div>
        @endif
    @endauth

    @if(session('success'))
        <div class="flash-message flash-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="flash-message flash-error">{{ session('error') }}</div>
    @endif

    <main>
        @yield('content')
    </main>

    <footer class="site-footer-v2">
        <div class="footer-grid">
            <div>
                <h4>GameStore</h4>
                <p>Tu biblioteca digital de videojuegos.</p>
                <p>Juega, compra y administra todo desde un solo lugar.</p>
            </div>
            <div>
                <h4>Explorar</h4>
                <p><a href="{{ route('inicio') }}">Inicio</a></p>
                <p><a href="{{ route('juegos.index') }}">Catálogo</a></p>
            </div>
            <div>
                <h4>Contacto</h4>
                <p>tienda@gamestore.com</p>
                <p>+591 70000000</p>
                <p>La Paz, Bolivia</p>
            </div>
        </div>
        <p class="footer-copy">© 2026 GameStore · Todos los derechos reservados</p>
    </footer>

    @stack('scripts')
</body>
</html>
