@extends('layouts.app')

@section('title', 'Inicio')

@section('content')
    <section class="hero-moderno home-hero-v3">
        <div class="hero-overlay"></div>
        <div class="hero-content">
            <div class="hero-intro">
                <span class="hero-badge">Desde 2024 · Tienda digital</span>
                <h1 class="hero-title">Tu próxima aventura <span class="gradient-text">empieza aquí.</span></h1>
                <p class="hero-subtitle">Explora GameStore y descubre videojuegos para PC, PlayStation y Xbox. Encuentra tu próximo favorito en un solo lugar.</p>
                <div class="hero-buttons">
                    <a href="{{ route('juegos.index') }}" class="btn-hero-primary">Ver catálogo <span aria-hidden="true">→</span></a>
                    <a href="#destacados" class="btn-hero-secondary">Explorar destacados</a>
                </div>
                <div class="hero-facts">
                    <div><strong>{{ $totalJuegos ?? 0 }}</strong><span>Juegos en catálogo</span></div>
                    <div><strong>3</strong><span>Plataformas</span></div>
                    <div><strong>Digital</strong><span>Entrega de acceso</span></div>
                </div>
            </div>
            @if($portada)
                <a class="hero-feature" href="{{ route('juegos.show', $portada->id) }}">
                    <div class="hero-feature-art">
                        <img data-game-cover src="{{ $portada->imagen ?: asset('images/game-fallback.svg') }}" alt="{{ $portada->nombre }}">
                        <span class="hero-feature-label">Selección GameStore</span>
                    </div>
                    <div class="hero-feature-info">
                        <div><small>{{ $portada->categoria }} · {{ $portada->consola }}</small><strong>{{ $portada->nombre }}</strong></div>
                        <div class="hero-feature-price"><small>Desde</small><b>Bs {{ number_format($portada->precio, 2, ',', '.') }}</b><span>Ver juego →</span></div>
                    </div>
                </a>
            @endif
        </div>
    </section>
    <section class="home-platforms" aria-label="Explorar plataformas">
        <div class="home-platforms-inner">
            <div class="platform-heading"><strong>Elige tu plataforma</strong><span>Tu forma de jugar, tus reglas.</span></div>
            <a href="{{ route('juegos.index', ['consola' => 'PC']) }}"><span class="platform-symbol">PC</span><span><strong>PC</strong><small>Explorar juegos</small></span><b aria-hidden="true">→</b></a>
            <a href="{{ route('juegos.index', ['consola' => 'Play']) }}"><span class="platform-symbol">PS</span><span><strong>PlayStation</strong><small>Explorar juegos</small></span><b aria-hidden="true">→</b></a>
            <a href="{{ route('juegos.index', ['consola' => 'XBOX']) }}"><span class="platform-symbol">XB</span><span><strong>Xbox</strong><small>Explorar juegos</small></span><b aria-hidden="true">→</b></a>
        </div>
    </section>

    <!-- JUEGOS DESTACADOS -->
    <section id="destacados" class="destacados-modernos">
        <div class="container-moderno">
            <div class="section-header">
                <div class="section-badge">Top Juegos</div>
                <h2 class="section-title">Juegos <span class="gradient-text">Destacados</span></h2>
                <p class="section-subtitle">Selección destacada según las ventas y novedades de la tienda</p>
            </div>
            
            <div class="catalogo-moderno home-featured-grid">
                @forelse($juegosDestacados as $juego)
                <a href="{{ route('juegos.show', $juego->id) }}" class="card-moderno home-game-card">
                    <div class="card-image">
                        <img data-game-cover src="{{ $juego->imagen ?? asset('images/game-fallback.svg') }}" alt="{{ $juego->nombre }}">
                        <div class="card-badge">{{ $juego->consola }}</div>
                        <div class="home-card-open">Abrir juego ↗</div>
                        @if($juego->sin_stock)
                            <div class="stock-overlay">SIN STOCK</div>
                        @elseif($juego->stock_bajo)
                            <div class="stock-corner-warning">Stock: {{ $juego->stock }}</div>
                        @endif
                    </div>
                    <div class="card-content">
                        <h3>{{ $juego->nombre }}</h3>
                        <div class="card-meta">
                            <span class="meta-category">{{ $juego->categoria }}</span>
                            <span class="meta-year">{{ $juego->anio_lanzamiento }}</span>
                        </div>
                        <p class="card-description">{{ Str::limit($juego->descripcion, 80) }}</p>
                        <div class="card-footer">
                            <span class="precio-moderno">Bs {{ number_format($juego->precio, 2, ',', '.') }}</span>
                            <span class="stock {{ $juego->stock > 0 ? 'in-stock' : 'out-stock' }}">
                                {{ $juego->stock > 0 ? "Stock: {$juego->stock}" : 'Agotado' }}
                            </span>
                        </div>
                    </div>
                </a>
                @empty
                <div class="empty-catalog" style="grid-column: 1/-1;">
                    <p>No hay juegos disponibles aún.</p>
                </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- CATEGORÍAS POPULARES -->
    <section class="categorias-modernas">
        <div class="container-moderno">
            <div class="section-header">
                <div class="section-badge">Explora por</div>
                <h2 class="section-title">Categorías <span class="gradient-text">Populares</span></h2>
                <p class="section-subtitle">Encuentra tu género favorito</p>
            </div>
            <div class="grid-categorias">
                <a href="{{ route('juegos.index', ['categoria' => 'Acción']) }}" class="categoria-moderna" style="background: linear-gradient(135deg, #dc2626 0%, #7f1d1d 100%);">
                    <span class="category-index" aria-hidden="true">GÉNERO</span>
                    <h3>Acción</h3>
                    <p>Juegos llenos de adrenalina</p>
                </a>
                <a href="{{ route('juegos.index', ['categoria' => 'Fantasía']) }}" class="categoria-moderna" style="background: linear-gradient(135deg, #ef4444 0%, #991b1b 100%);">
                    <span class="category-index" aria-hidden="true">GÉNERO</span>
                    <h3>Fantasía</h3>
                    <p>Mundos mágicos y épicos</p>
                </a>
                <a href="{{ route('juegos.index', ['categoria' => 'FPS']) }}" class="categoria-moderna" style="background: linear-gradient(135deg, #b91c1c 0%, #450a0a 100%);">
                    <span class="category-index" aria-hidden="true">GÉNERO</span>
                    <h3>FPS</h3>
                    <p>Acción en primera persona</p>
                </a>
                <a href="{{ route('juegos.index', ['categoria' => 'Survival']) }}" class="categoria-moderna" style="background: linear-gradient(135deg, #dc2626 0%, #5a2a31 100%);">
                    <span class="category-index" aria-hidden="true">GÉNERO</span>
                    <h3>Survival</h3>
                    <p>Supervivencia extrema</p>
                </a>
            </div>
        </div>
    </section>

    <!-- ESTADÍSTICAS DINÁMICAS -->
    <section class="estadisticas-modernas">
        <div class="container-moderno">
            <div class="stats-grid">
                <div class="stat-moderna">
                    
                    <div class="stat-number" data-count="{{ $totalJuegos ?? 0 }}">{{ $totalJuegos ?? 0 }}</div>
                    <div class="stat-label">Juegos Disponibles</div>
                </div>
                <div class="stat-moderna">
                    
                    <div class="stat-number" data-count="{{ $totalClientes ?? 0 }}">{{ $totalClientes ?? 0 }}</div>
                    <div class="stat-label">Clientes registrados</div>
                </div>
                <div class="stat-moderna">
                    
                    <div class="stat-number" data-count="{{ $totalVentas ?? 0 }}">{{ $totalVentas ?? 0 }}</div>
                    <div class="stat-label">Ventas Realizadas</div>
                </div>
            </div>
        </div>
    </section>

    <!-- CALL TO ACTION -->
    <section class="cta-section">
        <div class="container-moderno">
            <div class="cta-content">
                <h2>¿Listo para la aventura?</h2>
                <p>Únete a nuestra comunidad y empieza a jugar hoy mismo</p>
                @auth
                    <a href="{{ route('juegos.index') }}" class="btn-cta">Explorar catálogo</a>
                @else
                    <a href="{{ route('register') }}" class="btn-cta">Crear mi cuenta</a>
                @endauth
            </div>
        </div>
    </section>
@endsection
