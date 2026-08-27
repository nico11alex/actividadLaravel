@extends('layouts.app')

@section('title', 'Orden #' . $order->id)

@section('content')
<a href="{{ route('orders.index') }}" class="back-link">← Volver a mis órdenes</a>

<div class="grid-2" style="margin-top: 1.25rem;">
    <div class="card">
        <div class="card-header">
            <h2>Orden</h2>
        </div>

        <div class="product-availability">
            <div class="summary-row">
                <span class="summary-label">Fecha</span>
                <span style="font-weight: 700;">{{ $order->created_at->format('d/m/Y H:i') }}</span>
            </div>
            <div class="summary-row" style="border-bottom: none;">
                <span class="summary-label">Estado</span>
                <span class="badge @if($order->status == 'pending') badge-pending @else badge-completed @endif">
                    {{ $order->status }}
                </span>
            </div>
        </div>

        <h3 style="font-family: var(--font-head); font-size: 1.1rem; font-weight: 700; margin-bottom: 1rem;">Items de la Orden</h3>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Producto</th>
                        <th class="text-center">Cantidad</th>
                        <th class="text-right">Precio</th>
                        <th class="text-right">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($order->orderItems as $item)
                        <tr>
                            <td>{{ $item->product->name }}</td>
                            <td class="text-center">{{ $item->quantity }}</td>
                            <td class="text-right">${{ number_format($item->unit_price, 0, ',', '.') }}</td>
                            <td class="text-right" style="font-weight: 700;">${{ number_format($item->subtotal, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center" style="color: #8A9AB5;">No hay items</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($order->status == 'pending')
            <div class="card-footer-actions">
                <a href="{{ route('orders.edit', $order) }}" class="btn">Editar</a>
                <form action="{{ route('orders.destroy', $order) }}" method="POST" style="flex: 1;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger" style="width: 100%;" onclick="return confirm('¿Deseas cancelar la orden?')">Cancelar</button>
                </form>
            </div>
        @endif
    </div>

    <div class="card">
        <div class="card-header">
            <h2>Resumen</h2>
        </div>
        <div class="product-price-box">
            <div class="summary-row">
                <span class="summary-label">Subtotal</span>
                <span style="font-weight: 700;">${{ number_format($order->total, 0, ',', '.') }}</span>
            </div>
            <div class="summary-row">
                <span class="summary-label">Envío</span>
                <span style="font-weight: 700;">$0</span>
            </div>
            <div class="summary-row" style="border-top: 2px solid var(--white); padding-top: 0.75rem; border-bottom: none;">
                <span style="font-weight: 700; font-size: 1rem;">Total</span>
                <span style="font-size: 1.5rem; font-weight: 900; color: var(--blue);">${{ number_format($order->total, 0, ',', '.') }}</span>
            </div>
        </div>

        @if($order->status == 'pending')
            <a href="{{ route('orders.payment', $order) }}" class="btn btn-lg" style="width: 100%; text-align: center; margin-top: 0.5rem;">
                Ir a Pagar
            </a>
        @else
            <div class="alert-success" style="text-align: center; padding: 1rem; border-radius: 8px; font-weight: 600;">
                Orden Confirmada
            </div>
        @endif
    </div>
</div>
@endsection
