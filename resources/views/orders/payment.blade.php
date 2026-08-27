@extends('layouts.app')

@section('title', 'Realizar Pago')

@section('content')
<a href="{{ route('orders.show', $order) }}" style="color: #0039A6; text-decoration: none; margin-bottom: 20px; display: inline-block;">← Volver</a>

<div style="display: grid; grid-template-columns: 2fr 1fr; gap: 30px; margin-top: 20px;">
    <!-- Formulario de Pago -->
    <div class="card">
        <h1 style="margin-bottom: 30px;">Realizar Pago</h1>

        @if($errors->any())
            <div style="background: #FEE2E2; color: #B91C1C; padding: 15px; border-radius: 8px; margin-bottom: 20px;">
                <strong>Error:</strong>
                <ul style="margin-top: 10px;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('orders.process-payment', $order) }}" method="POST">
            @csrf

            <div>
                <label>Número de Tarjeta (16 dígitos) *</label>
                <input type="text" name="card_number" placeholder="1234567890123456" maxlength="16" value="{{ old('card_number') }}" required>
                <small style="color: #8A9AB5;">Prueba: 4532015112830366</small>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                <div>
                    <label>Vencimiento (MM/YY) *</label>
                    <input type="text" name="expiry" placeholder="12/26" maxlength="5" value="{{ old('expiry') }}" required>
                </div>
                <div>
                    <label>CVV (3 dígitos) *</label>
                    <input type="text" name="cvv" placeholder="123" maxlength="3" value="{{ old('cvv') }}" required>
                </div>
            </div>

            <div style="background: #E3F2FD; padding: 15px; border-radius: 8px; margin: 20px 0;">
                <p style="color: #0039A6; font-weight: 600; margin-bottom: 5px;">⚠️ SIMULADOR DE PAGO</p>
                <p style="color: #0039A6; font-size: 0.9rem;">
                    Este es un simulador. 90% de los intentos son exitosos, 10% fallan.<br>
                    Usa cualquier número de tarjeta válido.
                </p>
            </div>

            <button type="submit" class="btn" style="width: 100%; padding: 15px; font-size: 1rem;">
                Procesar Pago - ${{ number_format($order->total, 0, ',', '.') }}
            </button>
        </form>
    </div>

    <!-- Resumen -->
    <div class="card">
        <h2 style="margin-bottom: 20px;">Resumen de Pago</h2>

        <div style="background: #F4F6FB; padding: 15px; border-radius: 8px; margin-bottom: 20px;">
            <p style="color: #8A9AB5; font-size: 0.85rem; margin-bottom: 10px;">ORDEN #{{ $order->id }}</p>

            <div style="margin-bottom: 15px;">
                <p style="color: #8A9AB5; font-size: 0.9rem; margin-bottom: 5px;">Items:</p>
                @foreach($order->orderItems as $item)
                    <p style="color: #080C14; margin-bottom: 5px;">
                        {{ $item->product->name }} x{{ $item->quantity }}
                    </p>
                @endforeach
            </div>

            <div style="border-top: 1px solid white; padding-top: 15px;">
                <div style="display: flex; justify-content: space-between; margin-bottom: 10px;">
                    <span style="color: #8A9AB5;">Subtotal</span>
                    <span style="font-weight: 700;">${{ number_format($order->total, 0, ',', '.') }}</span>
                </div>
                <div style="display: flex; justify-content: space-between;">
                    <span style="color: #8A9AB5;">Total</span>
                    <span style="font-size: 1.5rem; font-weight: 900; color: #0039A6;">${{ number_format($order->total, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
