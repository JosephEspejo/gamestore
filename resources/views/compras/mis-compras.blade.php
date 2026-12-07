@extends('layouts.app')
@section('title', 'Mis compras')
@section('content')
<section class="container store-history">
    <div class="store-page-heading"><span class="store-eyebrow">Mi biblioteca</span><h1>Mis juegos comprados</h1><p>Consulta tus pedidos, métodos de pago y códigos de acceso.</p></div>
    @forelse($compras as $compra)
        <article class="store-panel purchase-card">
            <header class="purchase-header"><div><h2>Compra #{{ $compra->id }}</h2><p>{{ \Carbon\Carbon::parse($compra->fecha_compra)->format('d/m/Y H:i') }}</p></div><div class="purchase-total"><small>Total</small><strong>Bs {{ number_format($compra->total, 2, ',', '.') }}</strong></div></header>
            @if($compra->pago)
                <div class="purchase-payment"><span>{{ $compra->pago->metodoPago->nombre ?? 'Método no disponible' }}</span><span class="payment-status {{ $compra->pago->estado === 'aprobado' ? 'is-approved' : '' }}">{{ ucfirst($compra->pago->estado) }}</span><span>Referencia: {{ $compra->pago->referencia ?? '—' }}</span></div>
            @endif
            <div class="purchase-items">
                @foreach($compra->detalles as $detalle)
                    <div class="purchase-item"><img src="{{ $detalle->juego->imagen ?? asset('images/game-fallback.svg') }}" alt="{{ $detalle->juego->nombre ?? 'Videojuego' }}" data-game-cover><div class="purchase-item-info"><h3>{{ $detalle->juego->nombre ?? 'Juego no disponible' }}</h3><p>{{ $detalle->juego->consola ?? '—' }} · {{ $detalle->juego->anio_lanzamiento ?? '—' }}</p><strong>Bs {{ number_format($detalle->precio, 2, ',', '.') }}</strong><div class="purchase-code"><span>Código de acceso</span><code>{{ $detalle->codigo_entregado ?? 'No disponible' }}</code></div></div></div>
                @endforeach
            </div>
        </article>
    @empty
        <div class="store-panel store-empty"><h2>Todavía no tienes compras</h2><p>Descubre tu próximo juego en el catálogo.</p><a class="store-primary" href="{{ route('juegos.index') }}">Ver catálogo</a></div>
    @endforelse
    @if($compras->total() > 0)<x-store-pagination :paginator="$compras" label="compras" />@endif
</section>
@endsection
