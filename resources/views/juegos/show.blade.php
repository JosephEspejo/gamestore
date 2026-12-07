@extends('layouts.app')

@section('title', $juego->nombre)

@section('content')
<section class="game-detail-page" style="--game-cover: url('{{ $juego->imagen ?? asset('images/game-fallback.svg') }}');">
    <div class="game-detail-backdrop"></div>

    <div class="container game-detail-container">
        <a class="detail-breadcrumb" href="{{ route('juegos.index') }}">← Catálogo <span>/</span> {{ $juego->nombre }}</a>
        <div class="game-detail-grid">
            <div class="game-cover-column">
                <div class="game-cover-card">
                    <img data-game-cover src="{{ $juego->imagen ?? asset('images/game-fallback.svg') }}" alt="{{ $juego->nombre }}">
                    @if($juego->sin_stock)
                        <div class="stock-overlay">SIN STOCK</div>
                    @elseif($juego->stock_bajo)
                        <div class="stock-corner-warning">Stock: {{ $juego->stock }}</div>
                    @endif
                </div>

                <div class="detail-tags">
                    <span>{{ $juego->consola }}</span>
                    <span>EDICIÓN ESTÁNDAR</span>
                    <span>{{ $juego->anio_lanzamiento }}</span>
                </div>
                <div class="detail-overview detail-panel">
                    <span class="detail-kicker">Información del juego</span>
                    <h2>Acerca de este título</h2>
                    <p class="detail-description">{{ $juego->descripcion }}</p>
                    <div class="detail-overview-meta">
                        <div><small>Plataforma</small><strong>{{ $juego->consola }}</strong></div>
                        <div><small>Género</small><strong>{{ $juego->categoria }}</strong></div>
                        <div><small>Lanzamiento</small><strong>{{ $juego->anio_lanzamiento }}</strong></div>
                    </div>
                </div>
            </div>

            <div class="game-detail-info">
                <span class="section-badge">{{ $juego->categoria }} · {{ $juego->consola }}</span>
                <h1>{{ $juego->nombre }}</h1>
                <p class="detail-description">Edición digital para {{ $juego->consola }}.</p>

                <div class="detail-price-row">
                    <div>
                        <small>Precio</small>
                        <strong>Bs {{ number_format($juego->precio, 2, ',', '.') }}</strong>
                    </div>
                    <div class="detail-stock-state">
                        @if(!$juego->en_venta)
                            <span class="stock-pill stock-pill-out">FUERA DE VENTA</span>
                            <small>No disponible para comprar</small>
                        @elseif($juego->sin_stock)
                            <span class="stock-pill stock-pill-out">SIN STOCK</span>
                            <small>Temporalmente agotado</small>
                        @elseif($juego->stock_bajo)
                            <span class="stock-pill stock-pill-low">STOCK BAJO</span>
                            <small>Stock: {{ $juego->stock }}</small>
                        @else
                            <span class="stock-pill stock-pill-ok">DISPONIBLE</span>
                            <small>Stock: {{ $juego->stock }}</small>
                        @endif
                    </div>
                </div>

                @if($errors->has('stock'))
                    <div class="validation-summary compact-validation">{{ $errors->first('stock') }}</div>
                @endif

                <div class="detail-actions">
                    @if(auth()->check() && auth()->user()->rol === 'admin')
                        <a href="{{ route('juegos.edit', $juego->id) }}" class="btn-hero-primary">Editar juego</a>
                    @elseif(!$juego->en_venta || $juego->sin_stock)
                        <span class="btn-disabled-stock detail-disabled">Producto no disponible</span>
                    @elseif(auth()->check() && auth()->user()->rol === 'cliente')
                        <a href="{{ route('comprar.confirmar', $juego->id) }}" class="btn-hero-primary">Comprar ahora</a>
                    @elseif(!auth()->check())
                        <a href="{{ route('login') }}" class="btn-hero-primary">Iniciar sesión para comprar</a>
                    @endif
                    <a href="{{ route('juegos.index') }}" class="btn-secondary-gaming">← Volver al catálogo</a>
                </div>

                <div class="detail-panel detail-benefits">
                    <h3>Tu compra incluye</h3>
                    <div class="detail-checks">
                        <span><b>✓</b><span><strong>Entrega digital</strong><small>Acceso sin producto físico.</small></span></span>
                        <span><b>✓</b><span><strong>Código de acceso</strong><small>Disponible en Mis compras.</small></span></span>
                        <span><b>✓</b><span><strong>Versión para {{ $juego->consola }}</strong><small>Comprueba la plataforma antes de pagar.</small></span></span>
                        <span><b>✓</b><span><strong>Historial de compra</strong><small>Consulta el registro desde tu cuenta.</small></span></span>
                    </div>
                </div>

                @auth
                    @if(auth()->user()->rol === 'admin')
                        <div class="admin-code-panel">
                            <small>CÓDIGO DE ACCESO — SOLO ADMIN</small>
                            <code>{{ $juego->codigo_acceso }}</code>
                        </div>
                    @endif
                @endauth
            </div>
        </div>
    </div>
</section>
@endsection
