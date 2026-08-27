<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\OrderItem;
use App\Models\Category;
use App\Models\Brand;
use App\Exports\FullReportExport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index()
    {
        
        $currentMonth = now()->startOfMonth();
        $prevMonth = now()->subMonth()->startOfMonth();

        $revenueThisMonth = Order::where('status', 'completed')
            ->where('created_at', '>=', $currentMonth)
            ->sum('total');

        $revenueLastMonth = Order::where('status', 'completed')
            ->whereBetween('created_at', [$prevMonth, $currentMonth])
            ->sum('total');

        $ordersThisMonth = Order::where('created_at', '>=', $currentMonth)->count();
        $productsSoldThisMonth = OrderItem::whereHas('order', function ($q) use ($currentMonth) {
            $q->where('created_at', '>=', $currentMonth);
        })->sum('quantity');

        $avgOrderValue = $ordersThisMonth > 0
            ? Order::where('created_at', '>=', $currentMonth)->avg('total')
            : 0;

        $revenueChange = $revenueLastMonth > 0
            ? round((($revenueThisMonth - $revenueLastMonth) / $revenueLastMonth) * 100, 1)
            : 0;

        $monthlyRevenue = Order::where('status', 'completed')
            ->where('created_at', '>=', now()->subMonths(12))
            ->selectRaw("DATE_FORMAT(created_at, '%Y-%m') as month")
            ->selectRaw('SUM(total) as total')
            ->selectRaw('COUNT(*) as orders')
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        $revenueByCategory = OrderItem::whereHas('order', function ($q) {
                $q->where('status', 'completed');
            })
            ->join('products', 'order_items.product_id', '=', 'products.id')
            ->join('categories', 'products.category_id', '=', 'categories.id')
            ->selectRaw('categories.name as category')
            ->selectRaw('SUM(order_items.subtotal) as total')
            ->selectRaw('SUM(order_items.quantity) as quantity')
            ->groupBy('categories.id', 'categories.name')
            ->orderByDesc('total')
            ->get();

        $topProducts = OrderItem::whereHas('order', function ($q) {
                $q->where('status', 'completed');
            })
            ->join('products', 'order_items.product_id', '=', 'products.id')
            ->selectRaw('products.name as product_name')
            ->selectRaw('SUM(order_items.quantity) as total_sold')
            ->selectRaw('SUM(order_items.subtotal) as total_revenue')
            ->groupBy('products.id', 'products.name')
            ->orderByDesc('total_sold')
            ->limit(10)
            ->get();

        $ordersByStatus = Order::selectRaw('status')
            ->selectRaw('COUNT(*) as count')
            ->groupBy('status')
            ->get();

        $dailyRevenue = Order::where('status', 'completed')
            ->where('created_at', '>=', now()->subDays(30))
            ->selectRaw("DATE_FORMAT(created_at, '%Y-%m-%d') as date")
            ->selectRaw('SUM(total) as total')
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        $lowStockProducts = Product::where('is_active', true)
            ->where('stock', '<=', 5)
            ->orderBy('stock')
            ->get();

        $productsByCategory = Category::withCount('products')
            ->orderByDesc('products_count')
            ->get();

        $revenueByBrand = OrderItem::whereHas('order', function ($q) {
                $q->where('status', 'completed');
            })
            ->join('products', 'order_items.product_id', '=', 'products.id')
            ->join('brands', 'products.brand_id', '=', 'brands.id')
            ->selectRaw('brands.name as brand')
            ->selectRaw('SUM(order_items.subtotal) as total')
            ->selectRaw('SUM(order_items.quantity) as quantity')
            ->groupBy('brands.id', 'brands.name')
            ->orderByDesc('total')
            ->get();

        return view('admin.reports.index', compact(
            'revenueThisMonth',
            'revenueLastMonth',
            'revenueChange',
            'ordersThisMonth',
            'productsSoldThisMonth',
            'avgOrderValue',
            'monthlyRevenue',
            'revenueByCategory',
            'topProducts',
            'ordersByStatus',
            'dailyRevenue',
            'lowStockProducts',
            'productsByCategory',
            'revenueByBrand',
        ));
    }

    public function exportExcel()
    {
        return Excel::download(new FullReportExport, 'reporte-completo.xlsx');
    }
}
