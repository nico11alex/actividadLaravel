@extends('layouts.app')

@section('title', 'Mi Dashboard')

@section('content')
<div class="page-header">
    <h1>Bienvenido, {{ auth()->user()->name }}</h1>
</div>

<div class="stat-grid">
    <div class="stat-card blue">
        <div class="stat-card-icon">
            <svg viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
        </div>
        <p class="stat-card-label">Total Órdenes</p>
        <p class="stat-card-value">{{ $totalOrders }}</p>
    </div>
    <div class="stat-card orange">
        <div class="stat-card-icon">
            <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
        </div>
        <p class="stat-card-label">Pendientes</p>
        <p class="stat-card-value">{{ $pendingOrders }}</p>
    </div>
    <div class="stat-card green">
        <div class="stat-card-icon">
            <svg viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>
        </div>
        <p class="stat-card-label">Completadas</p>
        <p class="stat-card-value">{{ $completedOrders }}</p>
    </div>
    <div class="stat-card red">
        <div class="stat-card-icon">
            <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>
        </div>
        <p class="stat-card-label">Canceladas</p>
        <p class="stat-card-value">{{ $cancelledOrders }}</p>
    </div>
    <div class="stat-card indigo">
        <div class="stat-card-icon">
            <svg viewBox="0 0 24 24"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>
        </div>
        <p class="stat-card-label">Gasto Total</p>
        <p class="stat-card-value">${{ number_format($totalSpent, 0, ',', '.') }}</p>
    </div>
</div>

<div class="grid-2">
    <div class="card">
        <div class="card-header">
            <h2>Órdenes Recientes</h2>
        </div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Orden</th>
                        <th>Fecha</th>
                        <th class="text-right">Total</th>
                        <th class="text-center">Estado</th>
                    </tr>
                </thead>
                <tbody>
                    <div hidden>{{$orden=0}}</div>
                    @forelse($recentOrders as $order)
                        <tr>
                            <td><a href="{{ route('orders.show', $order) }}" class="link-primary">#{{$orden += 1}}</a></td>
                            <td>{{ $order->created_at->format('d/m/Y') }}</td>
                            <td class="text-right" style="font-weight: 700;">${{ number_format($order->total, 0, ',', '.') }}</td>
                            <td class="text-center">
                                <span class="badge @if($order->status == 'pending') badge-pending @elseif($order->status == 'completed') badge-completed @else badge-cancelled @endif">
                                    {{ $order->status }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center" style="color: #8A9AB5; padding: 2rem;">No hay órdenes aún</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="card-footer-actions">
            <a href="{{ route('orders.index') }}" class="btn btn-ghost btn-sm">Ver todas las órdenes</a>
        </div>
    </div>

    <div>
        <div class="card">
            <div class="card-header">
                <h2>Tu Perfil</h2>
            </div>
            <div class="form-group">
                <p class="form-label">Nombre</p>
                <p style="font-weight: 600; margin-bottom: 1rem;">{{ auth()->user()->name }}</p>
                <p class="form-label">Email</p>
                <p style="font-weight: 600; margin-bottom: 1.5rem;">{{ auth()->user()->email }}</p>
            </div>
            <a href="{{ route('profile.show') }}" class="btn" style="width: 100%; text-align: center;">Editar Perfil</a>
        </div>

        <div class="card">
            <div class="card-header">
                <h2>Acciones Rápidas</h2>
            </div>
            <div style="display:flex;flex-direction:column;gap:0.65rem;">
                <a href="{{ route('catalog.index') }}" class="btn btn-secondary">Ir al Catálogo</a>
                <a href="{{ route('orders.create') }}" class="btn">Comprar Ahora</a>
            </div>
        </div>
    </div>
</div>
@endsection