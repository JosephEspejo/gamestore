@extends('layouts.app')
@section('title', 'Confirmar compra')
@section('content')
<section class="store-checkout container">
    <a class="store-back" href="{{ route('juegos.show', $juego->id) }}">← Volver al juego</a>
    <div class="store-page-heading"><span class="store-eyebrow">Proceso de compra</span><h1>Confirma tu compra</h1><p>Revisa el pedido y selecciona tu método de pago.</p></div>
    <ol class="checkout-steps"><li class="done"><span>✓</span> Juego</li><li class="current" aria-current="step"><span>2</span> Pago</li><li><span>3</span> Confirmación</li></ol>
    <div class="checkout-grid">
        <aside class="checkout-product store-panel">
            <img src="{{ $juego->imagen ?: asset('images/game-fallback.svg') }}" alt="{{ $juego->nombre }}" data-game-cover>
            <div class="checkout-product-body"><span class="store-eyebrow">{{ $juego->categoria }} / {{ $juego->consola }}</span><h2>{{ $juego->nombre }}</h2><p>{{ Str::limit($juego->descripcion, 200) }}</p><div class="store-line"><span>Disponibilidad</span><strong>{{ $juego->stock > 0 && $juego->en_venta ? 'Stock: ' . $juego->stock : 'No disponible' }}</strong></div></div>
        </aside>
        <div class="store-panel checkout-payment">
            <h2>Resumen del pedido</h2>
            <div class="checkout-summary"><div class="store-line"><span>Subtotal</span><strong>Bs {{ number_format($juego->precio, 2, ',', '.') }}</strong></div><div class="store-line checkout-total"><strong>Total a pagar</strong><strong>Bs {{ number_format($juego->precio, 2, ',', '.') }}</strong></div></div>
            <form method="POST" action="{{ route('comprar.store', $juego->id) }}">
                @csrf
                <fieldset class="payment-fieldset"><legend>Método de pago</legend>
                    @error('metodo_pago_id') <p class="field-error" role="alert">{{ $message }}</p> @enderror
                    @error('stock') <p class="field-error" role="alert">{{ $message }}</p> @enderror
                    <div class="checkout-methods">
                        @forelse($metodosPago as $metodo)
                            <label class="checkout-method"><input type="radio" name="metodo_pago_id" value="{{ $metodo->id }}" @checked(old('metodo_pago_id') == $metodo->id) required><span><strong>{{ $metodo->nombre }}</strong><small>{{ $metodo->descripcion }}</small></span></label>
                        @empty <p class="field-error">No hay métodos de pago disponibles.</p> @endforelse
                    </div>
                </fieldset>
                <div class="checkout-buyer"><h3>Datos del comprador</h3><strong>{{ auth()->user()->name }}</strong><p>{{ auth()->user()->email }}</p></div>
                <div class="checkout-actions"><button class="store-primary" type="submit" @disabled($metodosPago->isEmpty() || $juego->sin_stock || !$juego->en_venta)>Confirmar y pagar <span aria-hidden="true">→</span></button><a class="store-secondary" href="{{ route('juegos.show', $juego->id) }}">Volver</a></div>
            </form>
        </div>
    </div>
</section>
@endsection
