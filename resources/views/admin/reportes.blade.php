@extends('layouts.app')

@section('title', 'Reportes')

@section('content')
<div class="container reports-page">
    <div class="reports-hero">
        <div>
            <span class="section-badge">Analítica</span>
            <h1>Centro de reportes</h1>
            <p>Consulta ventas, inventario, clientes y rendimiento comercial desde un solo lugar.</p>
        </div>
        <a href="{{ route('admin.dashboard') }}" class="btn-secondary-gaming">← Volver al panel</a>
    </div>

    @if($errors->any())
        <div class="validation-summary">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form method="GET" action="{{ route('admin.reportes') }}" class="report-filter-card">
        <div>
            <label for="desde">Desde</label>
            <input id="desde" type="date" name="desde" value="{{ $desde }}">
        </div>
        <div>
            <label for="hasta">Hasta</label>
            <input id="hasta" type="date" name="hasta" value="{{ $hasta }}">
        </div>
        <button type="submit" class="btn-hero-primary">Aplicar período</button>
    </form>

    <div class="report-kpis">
        <div><span>Ventas del período</span><strong>{{ $ventasPeriodo->count() }}</strong></div>
        <div><span>Ingresos del período</span><strong>Bs {{ number_format($totalPeriodo, 2, ',', '.') }}</strong></div>
        <div><span>Stock bajo</span><strong>{{ $stockBajo->count() }}</strong></div>
        <div><span>⛔ Sin stock</span><strong>{{ $sinStock->count() }}</strong></div>
    </div>

    <nav class="report-nav">
        <a href="#ventas-periodo">Ventas por período</a>
        <a href="#inventario">Inventario</a>
        <a href="#mas-vendidos">Más vendidos</a>
        <a href="#menos-vendidos">Menos vendidos</a>
        <a href="#clientes">Compras por cliente</a>
        <a href="#general">Compras generales</a>
        <a href="#segmentos">Segmentos</a>
        <a href="#metodos">Métodos de pago</a>
    </nav>

    <section id="ventas-periodo" class="report-section">
        <div class="report-section-title">
            <div><span>01</span><h2>Reporte de ventas por período</h2></div>
            <small>{{ \Carbon\Carbon::parse($desde)->format('d/m/Y') }} — {{ \Carbon\Carbon::parse($hasta)->format('d/m/Y') }}</small>
        </div>
        <div class="table-responsive">
            <table class="tabla report-table">
                <thead><tr><th>Fecha</th><th>Cliente</th><th>Juego</th><th>Método</th><th>Total</th></tr></thead>
                <tbody>
                    @forelse($ventasPeriodo as $venta)
                        <tr>
                            <td>{{ optional($venta->fecha_compra)->format('d/m/Y H:i') }}</td>
                            <td>{{ $venta->user->name ?? 'Sin usuario' }}</td>
                            <td>{{ $venta->detalles->pluck('juego.nombre')->filter()->join(', ') ?: 'Sin detalle' }}</td>
                            <td>{{ $venta->pago->metodoPago->nombre ?? 'Sin registro' }}</td>
                            <td><strong>Bs {{ number_format($venta->total, 2, ',', '.') }}</strong></td>
                        </tr>
                    @empty
                        <tr><td colspan="5">No hay ventas en este período.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <section id="inventario" class="report-section">
        <div class="report-section-title"><div><span>02</span><h2>Reporte de inventario y existencias</h2></div></div>
        <div class="report-card-grid">
            @foreach($inventario as $juego)
                <article class="inventory-report-card">
                    <img src="{{ $juego->imagen ?? 'https://picsum.photos/seed/game'.$juego->id.'/120/90' }}" alt="{{ $juego->nombre }}">
                    <div><strong>{{ $juego->nombre }}</strong><small>{{ $juego->consola }} · {{ $juego->categoria }}</small></div>
                    <span class="{{ $juego->sin_stock ? 'report-danger' : ($juego->stock_bajo ? 'report-warning' : 'report-ok') }}">Stock: {{ $juego->stock }}</span>
                </article>
            @endforeach
        </div>
    </section>

    <section id="mas-vendidos" class="report-section">
        <div class="report-section-title"><div><span>03</span><h2>Reporte de videojuegos más vendidos</h2></div></div>
        <div class="report-ranking">
            @forelse($masVendidos as $index => $juego)
                <div class="report-rank-item">
                    <b>#{{ $index + 1 }}</b>
                    <img src="{{ $juego->imagen ?? 'https://picsum.photos/seed/rank'.$juego->id.'/80/80' }}" alt="{{ $juego->nombre }}">
                    <div><strong>{{ $juego->nombre }}</strong><small>{{ $juego->categoria }} · {{ $juego->consola }}</small></div>
                    <span>{{ $juego->detalles_count }} ventas</span>
                </div>
            @empty
                <p class="report-empty">Aún no existen ventas registradas.</p>
            @endforelse
        </div>
    </section>


    <section id="menos-vendidos" class="report-section">
        <div class="report-section-title">
            <div><span>03B</span><h2>Reporte de videojuegos menos vendidos</h2></div>
            <small>Incluye juegos sin ventas para identificar los que requieren mayor impulso.</small>
        </div>
        <div class="report-ranking report-ranking-low">
            @forelse($menosVendidos as $index => $juego)
                <div class="report-rank-item report-rank-item-low">
                    <b>#{{ $index + 1 }}</b>
                    <img src="{{ $juego->imagen ?? 'https://picsum.photos/seed/low'.$juego->id.'/80/80' }}" alt="{{ $juego->nombre }}">
                    <div><strong>{{ $juego->nombre }}</strong><small>{{ $juego->categoria }} · {{ $juego->consola }}</small></div>
                    <span>{{ $juego->detalles_count }} {{ $juego->detalles_count === 1 ? 'venta' : 'ventas' }}</span>
                </div>
            @empty
                <p class="report-empty">No existen videojuegos registrados.</p>
            @endforelse
        </div>
    </section>

    <section id="clientes" class="report-section">
        <div class="report-section-title"><div><span>04</span><h2>Reporte de compras por cliente</h2></div></div>
        <div class="table-responsive">
            <table class="tabla report-table">
                <thead><tr><th>Cliente</th><th>Correo</th><th>Compras</th><th>Total gastado</th></tr></thead>
                <tbody>
                    @forelse($comprasPorCliente as $cliente)
                        <tr><td>{{ $cliente->name }}</td><td>{{ $cliente->email }}</td><td>{{ $cliente->compras_count }}</td><td>Bs {{ number_format($cliente->compras_sum_total ?? 0, 2, ',', '.') }}</td></tr>
                    @empty
                        <tr><td colspan="4">No hay clientes registrados.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <section id="general" class="report-section">
        <div class="report-section-title"><div><span>05</span><h2>Reporte general de compras</h2></div><small>{{ $comprasGenerales->count() }} compras acumuladas</small></div>
        <div class="table-responsive">
            <table class="tabla report-table">
                <thead><tr><th>#</th><th>Fecha</th><th>Cliente</th><th>Total</th><th>Pago</th></tr></thead>
                <tbody>
                    @forelse($comprasGenerales as $compra)
                        <tr><td>{{ $compra->id }}</td><td>{{ optional($compra->fecha_compra)->format('d/m/Y H:i') }}</td><td>{{ $compra->user->name ?? '-' }}</td><td>Bs {{ number_format($compra->total, 2, ',', '.') }}</td><td>{{ $compra->pago->estado ?? 'Sin registro' }}</td></tr>
                    @empty
                        <tr><td colspan="5">No hay compras registradas.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <section id="segmentos" class="report-section">
        <div class="report-section-title"><div><span>+</span><h2>Reportes adicionales de rendimiento</h2></div><small>Agregados para completar el análisis de la tienda</small></div>
        <div class="report-two-columns">
            <div class="mini-report-card">
                <h3>Ventas por categoría</h3>
                @forelse($ventasPorCategoria as $fila)
                    <div class="mini-report-row"><span>{{ $fila->categoria }}</span><b>{{ $fila->ventas }} ventas · Bs {{ number_format($fila->ingresos, 2, ',', '.') }}</b></div>
                @empty <p>Sin datos.</p> @endforelse
            </div>
            <div class="mini-report-card">
                <h3>Ventas por consola</h3>
                @forelse($ventasPorConsola as $fila)
                    <div class="mini-report-row"><span>{{ $fila->consola }}</span><b>{{ $fila->ventas }} ventas · Bs {{ number_format($fila->ingresos, 2, ',', '.') }}</b></div>
                @empty <p>Sin datos.</p> @endforelse
            </div>
            <div class="mini-report-card">
                <h3>Stock bajo</h3>
                @forelse($stockBajo as $juego)
                    <div class="mini-report-row stock-report-row">
                        <span>{{ $juego->nombre }}</span>
                        <div class="stock-report-actions">
                            <b class="report-warning">Stock: {{ $juego->stock }}</b>
                            <a href="{{ route('juegos.edit', $juego->id) }}#stock" class="btn-stock-edit">Editar stock</a>
                        </div>
                    </div>
                @empty <p>Todo el stock está en niveles normales.</p> @endforelse
            </div>
            <div class="mini-report-card">
                <h3>⛔ Juegos sin stock</h3>
                @forelse($sinStock as $juego)
                    <div class="mini-report-row stock-report-row">
                        <span>{{ $juego->nombre }}</span>
                        <div class="stock-report-actions">
                            <b class="report-danger">SIN STOCK</b>
                            <a href="{{ route('juegos.edit', $juego->id) }}#stock" class="btn-stock-edit">Añadir stock</a>
                        </div>
                    </div>
                @empty <p>No existen juegos agotados.</p> @endforelse
            </div>
        </div>
    </section>

    <section id="metodos" class="report-section">
        <div class="report-section-title"><div><span>+</span><h2>Ingresos por método de pago</h2></div></div>
        <div class="payment-report-grid">
            @forelse($ingresosPorMetodo as $metodo)
                <div class="payment-report-card"><span>{{ $metodo->nombre }}</span><strong>Bs {{ number_format($metodo->ingresos, 2, ',', '.') }}</strong><small>{{ $metodo->pagos }} pagos aprobados</small></div>
            @empty
                <p class="report-empty">No existen pagos aprobados.</p>
            @endforelse
        </div>
    </section>
</div>
@endsection
