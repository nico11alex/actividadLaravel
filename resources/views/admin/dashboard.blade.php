@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
<div class="page-header">
    <h1>Panel de Administración</h1>
    <div class="page-header-actions">
        <a href="{{ route('admin.reports') }}" class="btn btn-secondary btn-sm">Ver Reportes</a>
        <a href="{{ route('admin.products.create') }}" class="btn btn-sm">Crear Producto</a>
    </div>
</div>

<div class="stat-grid">
    <div class="stat-card blue">
        <div class="stat-card-icon">
            <svg viewBox="0 0 24 24"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
        </div>
        <p class="stat-card-label">Ingresos hoy</p>
        <p class="stat-card-value">${{ number_format($todayRevenue, 0, ',', '.') }}</p>
    </div>
    <div class="stat-card indigo">
        <div class="stat-card-icon">
            <svg viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
        </div>
        <p class="stat-card-label">Órdenes hoy</p>
        <p class="stat-card-value">{{ $todayOrders }}</p>
    </div>
    <div class="stat-card accent">
        <div class="stat-card-icon">
            <svg viewBox="0 0 24 24"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>
        </div>
        <p class="stat-card-label">Total Productos</p>
        <p class="stat-card-value">{{ $totalProducts }}</p>
    </div>
    <div class="stat-card green">
        <div class="stat-card-icon">
            <svg viewBox="0 0 24 24"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>
        </div>
        <p class="stat-card-label">Ingresos totales</p>
        <p class="stat-card-value">${{ number_format($totalRevenue, 0, ',', '.') }}</p>
    </div>
    <div class="stat-card orange">
        <div class="stat-card-icon">
            <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
        </div>
        <p class="stat-card-label">Pendientes</p>
        <p class="stat-card-value">{{ $pendingOrders }}</p>
    </div>
    <div class="stat-card red">
        <div class="stat-card-icon">
            <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>
        </div>
        <p class="stat-card-label">Stock bajo</p>
        <p class="stat-card-value">{{ $lowStockCount }}</p>
    </div>
</div>

<div class="grid-2" style="margin-bottom: 1.5rem;">
    <div class="card">
        <div class="card-header">
            <h2>Ingresos Últimos 7 Días</h2>
        </div>
        <canvas id="weeklyChart" height="200"></canvas>
    </div>
    <div class="card">
        <div class="card-header">
            <h2>Top 5 Productos</h2>
        </div>
        <canvas id="topChart" height="200"></canvas>
    </div>
</div>

<div class="grid-2" style="margin-bottom: 1.5rem;">
    <div class="card">
        <div class="card-header">
            <h2>Órdenes Recientes</h2>
        </div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Orden</th>
                        <th>Cliente</th>
                        <th class="text-right">Total</th>
                        <th class="text-center">Estado</th>
                    </tr>
                </thead>
                <tbody>
                    <div hidden>{{$orden=0}}</div>
                    @forelse($recentOrders as $order)
                        <tr>
                            <td>#{{$orden += 1}}</td>
                            <td>{{ $order->user->name }}</td>
                            <td class="text-right" style="font-weight: 700;">${{ number_format($order->total, 0, ',', '.') }}</td>
                            <td class="text-center">
                                <span class="badge @if($order->status == 'pending') badge-pending @elseif($order->status == 'completed') badge-completed @else badge-cancelled @endif">
                                    {{ $order->status }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center" style="color: #8A9AB5; padding: 2rem;">No hay órdenes</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="card">
        <div class="card-header">
            <h2>Resumen</h2>
        </div>
        <div style="display:flex;flex-direction:column;gap:0;">
            <div class="summary-row">
                <span class="summary-label">Total Órdenes</span>
                <span class="summary-value">{{ $totalOrders }}</span>
            </div>
            <div class="summary-row">
                <span class="summary-label">Completadas</span>
                <span class="summary-value" style="color:#2E7D32;">{{ $completedOrders }}</span>
            </div>
            <div class="summary-row">
                <span class="summary-label">Pendientes</span>
                <span class="summary-value" style="color:#E65100;">{{ $pendingOrders }}</span>
            </div>
            <div class="summary-row">
                <span class="summary-label">Canceladas</span>
                <span class="summary-value" style="color:#DC2626;">{{ $cancelledOrders }}</span>
            </div>
            <div class="summary-row" style="border-bottom: none;">
                <span class="summary-label">Stock bajo</span>
                <span class="summary-value" style="color:#DC2626;">{{ $lowStockCount }}</span>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const weeklyCtx = document.getElementById('weeklyChart')?.getContext('2d');
    if (weeklyCtx) {
        new Chart(weeklyCtx, {
            type: 'line',
            data: {
                labels: @json($weeklyRevenue->pluck('date')->map(fn($d) => \Carbon\Carbon::parse($d)->translatedFormat('D d'))),
                datasets: [{
                    label: 'Ingresos',
                    data: @json($weeklyRevenue->pluck('total')),
                    borderColor: '#0039A6',
                    backgroundColor: 'rgba(0,57,166,0.08)',
                    fill: true,
                    tension: 0.3,
                    pointBackgroundColor: '#0039A6',
                }]
            },
            options: {
                responsive: true,
                plugins: { legend: { display: false } },
                scales: {
                    y: {
                        ticks: { callback: v => '$' + v.toLocaleString('es-CL') }
                    }
                }
            }
        });
    }

    const topCtx = document.getElementById('topChart')?.getContext('2d');
    if (topCtx) {
        new Chart(topCtx, {
            type: 'bar',
            data: {
                labels: @json($topProducts->pluck('name')->map(fn($n) => \Illuminate\Support\Str::limit($n, 15))),
                datasets: [{
                    label: 'Vendidos',
                    data: @json($topProducts->pluck('total')),
                    backgroundColor: ['#0039A6','#0051D4','#4DA3FF','#0DB860','#D84040'],
                    borderRadius: 4,
                }]
            },
            options: {
                responsive: true,
                indexAxis: 'y',
                plugins: { legend: { display: false } },
            }
        });
    }
});
</script>
@endsection
