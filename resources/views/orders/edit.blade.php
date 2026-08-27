@extends('layouts.app')

@section('title', 'Editar Orden')

@section('content')
<h1>Editar Orden #{{ $order->id }}</h1>

<div class="card" style="max-width: 800px;">
    <form action="{{ route('orders.update', $order) }}" method="POST">
        @csrf
        @method('PUT')

        <h2 style="margin-bottom: 20px;">Items de la Orden</h2>

        <table style="margin-bottom: 20px;">
            <thead>
                <tr>
                    <th>Producto</th>
                    <th style="text-align: center;">Cantidad</th>
                    <th style="text-align: right;">Precio</th>
                    <th style="text-align: right;">Subtotal</th>
                    <th style="text-align: center;">Acción</th>
                </tr>
            </thead>
            <tbody>
                @forelse($order->orderItems as $item)
                    <tr>
                        <td>{{ $item->product->name }}</td>
                        <td style="text-align: center;">
                            <input type="number" name="items[{{ $item->id }}][quantity]" value="{{ $item->quantity }}" min="1" style="width: 60px; padding: 5px;">
                        </td>
                        <td style="text-align: right;">${{ number_format($item->unit_price, 0, ',', '.') }}</td>
                        <td style="text-align: right; font-weight: 700;">$<span class="subtotal">{{ number_format($item->subtotal, 0, ',', '.') }}</span></td>
                        <td style="text-align: center;">
                            <button type="button" class="btn btn-danger" style="padding: 5px 10px; font-size: 0.85rem;" onclick="removeItem(this)">Eliminar</button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="text-align: center; color: #8A9AB5;">No hay items</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div style="background: #F4F6FB; padding: 15px; border-radius: 8px; margin-bottom: 20px;">
            <p style="color: #8A9AB5; font-size: 0.85rem; margin-bottom: 5px;">TOTAL</p>
            <p style="font-size: 2rem; font-weight: 900; color: #0039A6; margin: 0;">$<span id="orderTotal">{{ number_format($order->total, 0, ',', '.') }}</span></p>
        </div>

        <div style="display: flex; gap: 10px;">
            <button type="submit" class="btn">Guardar Cambios</button>
            <a href="{{ route('orders.show', $order) }}" class="btn btn-secondary">Cancelar</a>
        </div>
    </form>
</div>

<script>
function removeItem(btn) {
    if (confirm('¿Eliminar este item?')) {
        btn.closest('tr').remove();
    }
}
</script>
@endsection
