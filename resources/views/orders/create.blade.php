@extends('layouts.app')

@section('title', 'Nueva Orden')

@section('content')
<div class="page-header">
    <h1>Nueva Orden</h1>
</div>

<div class="card" style="max-width: 560px;">
    <form action="{{ route('orders.store') }}" method="POST">
        @csrf

        <input type="hidden" name="product_id" value="{{ $product?->id }}">

        <div class="form-group">
            <label class="form-label">Producto</label>
            <div style="display: flex; align-items: center; justify-content: space-between; gap: 1rem;">
                <span style="font-weight: 700; font-size: 1rem;">
                    {{ $product?->name ?? 'Sin producto seleccionado' }}
                    <span style="font-weight: 400; color: var(--blue);">${{ number_format($product?->price ?? 0, 0, ',', '.') }}</span>
                </span>
                <a href="{{ route('catalog.index') }}" class="btn btn-secondary btn-sm">Cambiar</a>
            </div>
            @error('product_id') <span class="form-error">{{ $message }}</span> @enderror
        </div>

        <div class="form-group">
            <label class="form-label">Cantidad *</label>
            <input type="number" name="quantity" min="1" max="{{ $product?->stock ?? 1 }}" value="{{ old('quantity', 1) }}" required class="form-control" onchange="updatePrice()" oninput="updatePrice()">
            @error('quantity') <span class="form-error">{{ $message }}</span> @enderror
        </div>

        <div class="product-price-box" style="margin: 1.5rem 0;">
            <p class="availability-label">TOTAL</p>
            <p style="font-size: 2rem; font-weight: 900; color: var(--blue); margin: 0;">$<span id="totalPrice">0</span></p>
        </div>

        <div class="card-footer-actions" style="margin-top: 0;">
            <button type="submit" class="btn">Crear Orden</button>
            <a href="{{ route('orders.index') }}" class="btn btn-secondary">Cancelar</a>
        </div>
    </form>
</div>

<script>
function updatePrice() {
    const price = {{ $product?->price ?? 0 }};
    const quantity = parseInt(document.querySelector('input[name="quantity"]').value) || 1;
    const total = price * quantity;
    document.getElementById('totalPrice').textContent = new Intl.NumberFormat('es-CO', {
        minimumFractionDigits: 0,
        maximumFractionDigits: 0
    }).format(Math.round(total));
}
document.addEventListener('DOMContentLoaded', updatePrice);
</script>
@endsection
