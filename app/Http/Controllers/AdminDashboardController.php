<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Facades\DB;


class AdminDashboardController extends Controller
{
    public function index()
    {
        $totalProducts = Product::count();
        $totalOrders = Order::count();
        $totalRevenue = Order::where('status', 'completed')->sum('total');
        $pendingOrders = Order::where('status', 'pending')->count();

        $completedOrders = Order::where('status', 'completed')->count();
        $cancelledOrders = Order::where('status', 'cancelled')->count();

        $recentOrders = Order::with('user')
                            ->latest()
                            ->limit(10)
                            ->get();

        $todayRevenue = Order::where('status', 'completed')
            ->whereDate('created_at', today())
            ->sum('total');

        $todayOrders = Order::whereDate('created_at', today())->count();

        $lowStockCount = Product::where('is_active', true)
            ->where('stock', '<=', 5)
            ->count();

        $weeklyRevenue = Order::where('status', 'completed')
            ->where('created_at', '>=', now()->subDays(7))
            ->selectRaw("DATE_FORMAT(created_at, '%Y-%m-%d') as date")
            ->selectRaw('SUM(total) as total')
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        $topProducts = OrderItem::whereHas('order', function ($q) {
                $q->where('status', 'completed');
            })
            ->join('products', 'order_items.product_id', '=', 'products.id')
            ->selectRaw('products.name')
            ->selectRaw('SUM(order_items.quantity) as total')
            ->groupBy('products.id', 'products.name')
            ->orderByDesc('total')
            ->limit(5)
            ->get();

        $revenueByStatus = Order::selectRaw('status')
            ->selectRaw('SUM(total) as total')
            ->groupBy('status')
            ->get();

        return view('admin.dashboard', compact(
            'totalProducts',
            'totalOrders',
            'totalRevenue',
            'pendingOrders',
            'completedOrders',
            'cancelledOrders',
            'recentOrders',
            'todayRevenue',
            'todayOrders',
            'lowStockCount',
            'weeklyRevenue',
            'topProducts',
            'revenueByStatus',
        ));
    }
}
