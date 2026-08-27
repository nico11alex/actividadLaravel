@extends('layouts.app')

@section('title', 'Mis Órdenes')

@section('content')
<div class="page-header">
    <h1>Mis Órdenes</h1>
    <a href="{{ route('catalog.index') }}" class="btn">+ Comprar</a>
</div>

@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

<div class="card">
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Orden</th>
                    <th>Fecha</th>
                    <th class="text-right">Total</th>
                    <th>Estado</th>
                    <th class="text-center">Acciones</th>
                </tr>
            </thead>
            <tbody>
                <div hidden>{{$orden=0}}</div>
                @forelse($orders as $order)
                    <tr>
                        <td><strong>#{{$orden += 1}}</strong></td>
                        <td>{{ $order->created_at->format('d/m/Y') }}</td>
                        <td class="text-right" style="font-weight: 700;">${{ number_format($order->total, 0, ',', '.') }}</td>
                        <td>
                            <span class="badge @if($order->status == 'pending') badge-pending @else badge-completed @endif">
                                {{ $order->status }}
                            </span>
                        </td>
                        <td class="text-center">
                            <a href="{{ route('orders.show', $order) }}" class="btn btn-sm">Ver</a>
                            @if($order->status == 'pending')
                                <a href="{{ route('orders.edit', $order) }}" class="btn btn-secondary btn-sm">Editar</a>
                                <form action="{{ route('orders.destroy', $order) }}" method="POST" style="display: inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('¿Deseas cancelar la orden?')">Cancelar</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center" style="color: #8A9AB5; padding: 2rem;">
                            No hay órdenes aún. <a href="{{ route('catalog.index') }}" class="link-primary">Compra ahora</a>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer-actions">
        {{ $orders->links() }}
    </div>
</div>
@endsection
