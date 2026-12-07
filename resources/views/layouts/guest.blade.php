<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-theme="dark">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>GameStore</title>
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />
        <script>
            (function () {
                const savedTheme = localStorage.getItem('gamestore-theme');
                const preferred = savedTheme || (window.matchMedia('(prefers-color-scheme: light)').matches ? 'light' : 'dark');
                document.documentElement.setAttribute('data-theme', preferred);
            })();
        </script>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="auth-body">
        <div class="auth-page-shell">
            <aside class="auth-showcase">
                <a href="{{ route('inicio') }}" class="auth-brand">GameStore</a>
                <div class="auth-showcase-content">
                    <span class="section-badge">Tu próxima partida empieza aquí</span>
                    <h2>Compra. Juega.<br><span class="gradient-text">Repite.</span></h2>
                    <p>Accede a tu biblioteca, revisa tus compras y descubre nuevos títulos en una experiencia más rápida y cómoda.</p>
                    <div class="auth-showcase-points">
                        <span>✓ Códigos digitales</span>
                        <span>✓ Historial de compras</span>
                        <span>✓ Catálogo por plataforma</span>
                    </div>
                </div>
                <div class="auth-art-grid" aria-hidden="true">
                    <div>PC</div><div>PS</div><div>XB</div><div>GS</div>
                </div>
            </aside>

            <main class="auth-main-panel">
                <div class="auth-top-actions">
                    <button type="button" class="auth-back-button" onclick="history.length > 1 ? history.back() : window.location='{{ route('inicio') }}'">← Volver atrás</button>
                    <button type="button" class="theme-toggle theme-toggle-auth" data-theme-toggle aria-label="Cambiar tema">
                        <span class="theme-icon-dark">Tema claro</span>
                        <span class="theme-icon-light">Tema oscuro</span>
                    </button>
                </div>
                <div class="auth-card-v2">
                    {{ $slot }}
                </div>
            </main>
        </div>
    </body>
</html>
