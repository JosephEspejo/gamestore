@extends('layouts.app')

@section('title', 'Catálogo de Juegos')

@section('content')

<section class="catalog-shell">

    <div class="catalog-ambient catalog-ambient-one"></div>
    <div class="catalog-ambient catalog-ambient-two"></div>

    <div class="container catalog-page catalog-page-v2">

        {{-- ENCABEZADO --}}
        <div class="catalog-header-v2">

            <div class="catalog-copy">
                <span class="section-badge">
                    GameStore · Explora y juega
                </span>

                <h1>
                    Encuentra tu próxima
                    <span class="gradient-text">aventura</span>
                </h1>

                <p>
                    Explora por plataforma, género o nombre.
                    Haz clic en la portada de cualquier juego
                    para ver todos sus detalles y comprarlo.
                </p>
            </div>


            <div class="catalog-mini-stats">

                <div>
                    <strong>{{ $juegos->total() }}</strong>
                    <span>resultados</span>
                </div>

                <div>
                    <strong>3</strong>
                    <span>plataformas</span>
                </div>

                <div>
                    <strong>4</strong>
                    <span>géneros</span>
                </div>

            </div>

        </div>


        {{-- ERRORES --}}
        @if($errors->any())

            <div class="validation-summary">

                <strong>Revisa los datos:</strong>

                <ul>

                    @foreach($errors->all() as $error)

                        <li>{{ $error }}</li>

                    @endforeach

                </ul>

            </div>

        @endif



        {{-- PANEL DE FILTROS --}}
        <div class="catalog-control-panel">

            {{-- FILTROS RÁPIDOS --}}
            <div class="quick-filters quick-filters-v2">

                <a
                    href="{{ route('juegos.index', ['consola' => 'PC']) }}"
                    class="categoria-card {{ request('consola') === 'PC' ? 'is-active' : '' }}"
                >
                    PC
                </a>


                <a
                    href="{{ route('juegos.index', ['consola' => 'XBOX']) }}"
                    class="categoria-card {{ request('consola') === 'XBOX' ? 'is-active' : '' }}"
                >
                    XBOX
                </a>


                <a
                    href="{{ route('juegos.index', ['consola' => 'Play']) }}"
                    class="categoria-card {{ request('consola') === 'Play' ? 'is-active' : '' }}"
                >
                    PLAY
                </a>


                <a
                    href="{{ route('juegos.index', ['categoria' => 'FPS']) }}"
                    class="categoria-card {{ request('categoria') === 'FPS' ? 'is-active' : '' }}"
                >
                    FPS
                </a>


                <a
                    href="{{ route('juegos.index', ['categoria' => 'Survival']) }}"
                    class="categoria-card {{ request('categoria') === 'Survival' ? 'is-active' : '' }}"
                >
                    SURVIVAL
                </a>


                <a
                    href="{{ route('juegos.index', ['categoria' => 'Acción']) }}"
                    class="categoria-card {{ request('categoria') === 'Acción' ? 'is-active' : '' }}"
                >
                    ACCIÓN
                </a>

            </div>



            {{-- BUSCADOR --}}
            <form
                method="GET"
                action="{{ route('juegos.index') }}"
                class="buscador catalog-search catalog-search-v2"
            >

                <div class="search-main-field">

                    <span>⌕</span>

                    <input
                        type="text"
                        name="buscar"
                        placeholder="Buscar por nombre..."
                        value="{{ request('buscar') }}"
                        maxlength="100"
                    >

                </div>


                {{-- CATEGORÍA --}}
                <select name="categoria">

                    <option value="">
                        Todas las categorías
                    </option>

                    <option
                        value="Acción"
                        {{ request('categoria') == 'Acción' ? 'selected' : '' }}
                    >
                        Acción
                    </option>

                    <option
                        value="Fantasía"
                        {{ request('categoria') == 'Fantasía' ? 'selected' : '' }}
                    >
                        Fantasía
                    </option>

                    <option
                        value="FPS"
                        {{ request('categoria') == 'FPS' ? 'selected' : '' }}
                    >
                        FPS
                    </option>

                    <option
                        value="Survival"
                        {{ request('categoria') == 'Survival' ? 'selected' : '' }}
                    >
                        Survival
                    </option>

                </select>


                {{-- CONSOLA --}}
                <select name="consola">

                    <option value="">
                        Todas las consolas
                    </option>

                    <option
                        value="PC"
                        {{ request('consola') == 'PC' ? 'selected' : '' }}
                    >
                        PC
                    </option>

                    <option
                        value="Play"
                        {{ request('consola') == 'Play' ? 'selected' : '' }}
                    >
                        PlayStation
                    </option>

                    <option
                        value="XBOX"
                        {{ request('consola') == 'XBOX' ? 'selected' : '' }}
                    >
                        XBOX
                    </option>

                </select>


                {{-- BOTÓN BUSCAR --}}
                <button type="submit">
                    Buscar
                </button>


                {{-- LIMPIAR FILTROS --}}
                @if(
                    request()->anyFilled([
                        'buscar',
                        'categoria',
                        'consola'
                    ])
                )

                    <a
                        href="{{ route('juegos.index') }}"
                        class="btn-filter-clear"
                    >
                        Limpiar
                    </a>

                @endif

            </form>

        </div>



        {{-- ACCIONES DEL ADMIN --}}
        @auth

            @if(auth()->user()->rol === 'admin')

                <div class="catalog-admin-actions">

                    <a
                        href="{{ route('admin.dashboard') }}"
                        class="btn-secondary-gaming"
                    >
                        Inventario
                    </a>


                    <a
                        href="{{ route('admin.reportes') }}"
                        class="btn-secondary-gaming"
                    >
                        Reportes
                    </a>


                    <a
                        href="{{ route('juegos.create') }}"
                        class="btn-crear"
                    >
                        Registrar juego
                    </a>

                </div>

            @endif

        @endauth



        {{-- LISTADO DE JUEGOS --}}
        @if($juegos->count() > 0)

            <div class="grid-juegos grid-juegos-v2">

                @foreach($juegos as $juego)

                    <article
                        class="
                            card-juego
                            game-card-clickable
                            {{ $juego->sin_stock ? 'card-out-of-stock' : '' }}
                        "
                    >

                        {{-- TARJETA CLICABLE --}}
                        <a
                            href="{{ route('juegos.show', $juego->id) }}"
                            class="game-card-link"
                            aria-label="Ver {{ $juego->nombre }}"
                        >

                            {{-- IMAGEN --}}
                            <div class="card-image">

                                <img data-game-cover
                                    src="{{ $juego->imagen ?? asset('images/game-fallback.svg') }}"
                                    alt="{{ $juego->nombre }}"
                                >


                                {{-- CONSOLA --}}
                                <div class="card-badge">
                                    {{ $juego->consola }}
                                </div>


                                <div class="card-image-hint">
                                    Ver juego →
                                </div>


                                {{-- ESTADOS --}}
                                @if(!$juego->en_venta)

                                    <div class="stock-overlay stock-overlay-off">
                                        FUERA DE VENTA
                                    </div>

                                @elseif($juego->sin_stock)

                                    <div class="stock-overlay">
                                        SIN STOCK
                                    </div>

                                @elseif($juego->stock_bajo)

                                    <div class="stock-corner-warning">
                                        Stock: {{ $juego->stock }}
                                    </div>

                                @endif

                            </div>



                            {{-- INFORMACIÓN --}}
                            <div class="card-body">

                                <div class="game-card-title-row">

                                    <h3>
                                        {{ $juego->nombre }}
                                    </h3>

                                    <span>↗</span>

                                </div>


                                <div class="game-chip-row">

                                    <span>
                                        {{ $juego->categoria }}
                                    </span>

                                    <span>
                                        {{ $juego->anio_lanzamiento }}
                                    </span>

                                </div>


                                <p class="descripcion">

                                    {{ Str::limit(
                                        $juego->descripcion,
                                        95
                                    ) }}

                                </p>


                                <div class="game-card-bottom">

                                    <p class="precio">

                                        Bs
                                        {{ number_format(
                                            $juego->precio,
                                            2,
                                            ',',
                                            '.'
                                        ) }}

                                    </p>


                                    <span
                                        class="
                                            game-stock-label
                                            {{ $juego->sin_stock
                                                ? 'text-danger'
                                                : ($juego->stock_bajo
                                                    ? 'text-warning'
                                                    : '')
                                            }}
                                        "
                                    >

                                        @if($juego->sin_stock)

                                            Sin stock

                                        @else

                                            Stock:
                                            {{ $juego->stock }}

                                        @endif

                                    </span>

                                </div>

                            </div>

                        </a>



                        {{-- HERRAMIENTAS ADMIN --}}
                        @auth

                            @if(auth()->user()->rol === 'admin')

                                <div class="admin-card-tools">

                                    <a
                                        href="{{ route(
                                            'juegos.edit',
                                            $juego->id
                                        ) }}"
                                        class="btn-editar"
                                    >
                                        Editar
                                    </a>


                                    <form
                                        method="POST"
                                        action="{{ route(
                                            'juegos.destroy',
                                            $juego->id
                                        ) }}"
                                        class="inline-form"
                                    >

                                        @csrf

                                        @method('DELETE')


                                        <button
                                            type="submit"
                                            class="btn-eliminar"
                                            onclick="
                                                return confirm(
                                                    '¿Seguro que deseas eliminar este juego?'
                                                )
                                            "
                                        >
                                            Eliminar
                                        </button>

                                    </form>

                                </div>

                            @endif

                        @endauth

                    </article>

                @endforeach

            </div>



            {{-- ============================== --}}
            {{-- PAGINACIÓN PERSONALIZADA --}}
            {{-- ============================== --}}

            <x-store-pagination :paginator="$juegos" />

        @else
            {{-- SIN RESULTADOS --}}
            <div class="empty-catalog">

                <div class="empty-catalog-icon">
                    </div>

                <p>
                    No se encontraron juegos
                    con esos filtros.
                </p>

                <a
                    href="{{ route('juegos.index') }}"
                    class="btn-catalogo"
                >
                    Ver catálogo completo
                </a>

            </div>

        @endif

    </div>

</section>

@endsection