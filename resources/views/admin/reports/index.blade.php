@extends('layouts.app')

@section('title', 'Reportes y Analytics')

@section('content')
<div class="page-header">
    <h1>Reportes y Analytics</h1>
    <div class="page-header-actions">
        <span style="color:#8A9AB5;font-size:0.85rem;">{{ now()->format('d/m/Y') }}</span>
        <a href="{{ route('admin.reports.export') }}" class="btn btn-success btn-sm">📥 Descargar Excel</a>
        <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary btn-sm">Dashboard</a>
    </div>
</div>

<div class="stat-grid">
    <div class="stat-card blue">
        <div class="stat-card-icon">
            <svg viewBox="0 0 24 24"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
        </div>
        <p class="stat-card-label">Ingresos este mes</p>
        <p class="stat-card-value">${{ number_format($revenueThisMonth, 0, ',', '.') }}</p>
        @if($revenueChange != 0)
            <p style="font-size:0.75rem;color:{{ $revenueChange >= 0 ? '#2E7D32' : '#DC2626' }};margin-top:4px;">
                {{ $revenueChange >= 0 ? '▲' : '▼' }} {{ abs($revenueChange) }}% vs mes anterior
            </p>
        @endif
    </div>
    <div class="stat-card indigo">
        <div class="stat-card-icon">
            <svg viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
        </div>
        <p class="stat-card-label">Órdenes este mes</p>
        <p class="stat-card-value">{{ $ordersThisMonth }}</p>
    </div>
    <div class="stat-card accent">
        <div class="stat-card-icon">
            <svg viewBox="0 0 24 24"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>
        </div>
        <p class="stat-card-label">Productos vendidos</p>
        <p class="stat-card-value">{{ $productsSoldThisMonth }}</p>
    </div>
    <div class="stat-card green">
        <div class="stat-card-icon">
            <svg viewBox="0 0 24 24"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>
        </div>
        <p class="stat-card-label">Ticket promedio</p>
        <p class="stat-card-value">${{ number_format($avgOrderValue, 0, ',', '.') }}</p>
    </div>
</div>

<div class="grid-2" style="margin-bottom: 1.5rem;">
    <div class="card">
        <div class="card-header">
            <h2>Ingresos Mensuales (12 meses)</h2>
        </div>
        <canvas id="revenueChart" height="250"></canvas>
    </div>
    <div class="card">
        <div class="card-header">
            <h2>Órdenes por Estado</h2>
        </div>
        <canvas id="statusChart" height="250"></canvas>
    </div>
</div>

<div class="grid-2" style="margin-bottom: 1.5rem;">
    <div class="card">
        <div class="card-header">
            <h2>Top 10 Productos Más Vendidos</h2>
        </div>
        <canvas id="topProductsChart" height="250"></canvas>
    </div>
    <div class="card">
        <div class="card-header">
            <h2>Ingresos Diarios (30 días)</h2>
        </div>
        <canvas id="dailyRevenueChart" height="250"></canvas>
    </div>
</div>

<div class="grid-2" style="margin-bottom: 1.5rem;">
    <div class="card">
        <div class="card-header">
            <h2>Ingresos por Categoría</h2>
        </div>
        <canvas id="categoryChart" height="250"></canvas>
    </div>
    <div class="card">
        <div class="card-header">
            <h2>Ingresos por Marca</h2>
        </div>
        <canvas id="brandChart" height="250"></canvas>
    </div>
</div>

<div class="grid-2" style="margin-bottom: 1.5rem;">
    <div class="card">
        <div class="card-header">
            <h2>Productos con Stock Bajo</h2>
        </div>
        @if($lowStockProducts->isEmpty())
            <div class="empty-state">
                <p>No hay productos con stock bajo.</p>
            </div>
        @else
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Producto</th>
                            <th>Stock</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($lowStockProducts as $product)
                            <tr>
                                <td>{{ $product->name }}</td>
                                <td style="font-weight:700;color:{{ $product->stock == 0 ? '#DC2626' : '#E65100' }};">
                                    {{ $product->stock }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
    <div class="card">
        <div class="card-header">
            <h2>Desglose Mensual</h2>
        </div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Mes</th>
                        <th class="text-right">Órdenes</th>
                        <th class="text-right">Ingresos</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($monthlyRevenue as $month)
                        <tr>
                            <td>{{ \Carbon\Carbon::parse($month->month . '-01')->translatedFormat('M Y') }}</td>
                            <td class="text-right">{{ $month->orders }}</td>
                            <td class="text-right" style="font-weight:700;">
                                ${{ number_format($month->total, 0, ',', '.') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="text-center" style="color:#8A9AB5;">Sin datos</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    // Color palette
    const colors = ['#0039A6','#0051D4','#4DA3FF','#0DB860','#D84040','#E65100','#8A9AB5','#001F6D','#D6E4FF','#080C14'];
    const statusColors = { pending: '#FEE2E2', completed: '#E8F5E9', cancelled: '#FFEBEE' };
    const statusBorder = { pending: '#DC2626', completed: '#2E7D32', cancelled: '#C62828' };

    // 1. Monthly Revenue Line Chart
    const monthlyCtx = document.getElementById('revenueChart')?.getContext('2d');
    if (monthlyCtx) {
        new Chart(monthlyCtx, {
            type: 'line',
            data: {
                labels: @json($monthlyRevenue->pluck('month')->map(fn($m) => \Carbon\Carbon::parse($m . '-01')->translatedFormat('M Y'))),
                datasets: [{
                    label: 'Ingresos',
                    data: @json($monthlyRevenue->pluck('total')),
                    borderColor: '#0039A6',
                    backgroundColor: 'rgba(0,57,166,0.1)',
                    fill: true,
                    tension: 0.3,
                    pointBackgroundColor: '#0039A6',
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    y: {
                        ticks: {
                            callback: v => '$' + v.toLocaleString('es-CL')
                        }
                    }
                }
            }
        });
    }

    // 2. Orders by Status Doughnut Chart
    const statusCtx = document.getElementById('statusChart')?.getContext('2d');
    if (statusCtx) {
        new Chart(statusCtx, {
            type: 'doughnut',
            data: {
                labels: @json($ordersByStatus->pluck('status')->map(fn($s) => ucfirst($s))),
                datasets: [{
                    data: @json($ordersByStatus->pluck('count')),
                    backgroundColor: @json($ordersByStatus->pluck('status')->map(fn($s) => $statusColors[$s] ?? '#D6E4FF')),
                    borderColor: @json($ordersByStatus->pluck('status')->map(fn($s) => $statusBorder[$s] ?? '#0039A6')),
                    borderWidth: 2,
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: { font: { family: 'Outfit' } }
                    }
                }
            }
        });
    }

    // 3. Top Products Bar Chart
    const topCtx = document.getElementById('topProductsChart')?.getContext('2d');
    if (topCtx) {
        new Chart(topCtx, {
            type: 'bar',
            data: {
                labels: @json($topProducts->pluck('product_name')->map(fn($n) => \Illuminate\Support\Str::limit($n, 20))),
                datasets: [{
                    label: 'Unidades vendidas',
                    data: @json($topProducts->pluck('total_sold')),
                    backgroundColor: colors.slice(0, @json($topProducts->count())),
                    borderRadius: 4,
                }]
            },
            options: {
                responsive: true,
                indexAxis: 'y',
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    x: {
                        ticks: { stepSize: 1 }
                    }
                }
            }
        });
    }

    // 4. Daily Revenue (last 30 days)
    const dailyCtx = document.getElementById('dailyRevenueChart')?.getContext('2d');
    if (dailyCtx) {
        new Chart(dailyCtx, {
            type: 'bar',
            data: {
                labels: @json($dailyRevenue->pluck('date')),
                datasets: [{
                    label: 'Ingresos',
                    data: @json($dailyRevenue->pluck('total')),
                    backgroundColor: 'rgba(0,81,212,0.6)',
                    borderColor: '#0051D4',
                    borderWidth: 1,
                    borderRadius: 2,
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    y: {
                        ticks: {
                            callback: v => '$' + v.toLocaleString('es-CL')
                        }
                    }
                }
            }
        });
    }

    // 5. Revenue by Category Doughnut
    const catCtx = document.getElementById('categoryChart')?.getContext('2d');
    if (catCtx) {
        new Chart(catCtx, {
            type: 'doughnut',
            data: {
                labels: @json($revenueByCategory->pluck('category')),
                datasets: [{
                    data: @json($revenueByCategory->pluck('total')),
                    backgroundColor: colors,
                    borderWidth: 2,
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: { font: { family: 'Outfit' }, boxWidth: 12 }
                    }
                }
            }
        });
    }

    // 6. Revenue by Brand Horizontal Bar
    const brandCtx = document.getElementById('brandChart')?.getContext('2d');
    if (brandCtx) {
        new Chart(brandCtx, {
            type: 'bar',
            data: {
                labels: @json($revenueByBrand->pluck('brand')),
                datasets: [{
                    label: 'Ingresos',
                    data: @json($revenueByBrand->pluck('total')),
                    backgroundColor: colors.slice(0, @json($revenueByBrand->count())),
                    borderRadius: 4,
                }]
            },
            options: {
                responsive: true,
                indexAxis: 'y',
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    x: {
                        ticks: {
                            callback: v => '$' + v.toLocaleString('es-CL')
                        }
                    }
                }
            }
        });
    }
});
</script>
@endsection
