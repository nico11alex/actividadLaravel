<?php

namespace App\Http\Controllers;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $totalOrders = $user->orders()->count();
        $pendingOrders = $user->orders()->where('status', 'pending')->count();
        $completedOrders = $user->orders()->where('status', 'completed')->count();
        $cancelledOrders = $user->orders()->where('status','cancelled')->count();
        $totalSpent = $user->orders()->sum('total');
        $recentOrders = $user->orders()->latest()->limit(5)->get();

        return view('dashboard', compact(
            'totalOrders', 'pendingOrders', 'completedOrders', 'totalSpent', 'recentOrders', 'cancelledOrders'
        ));
    }
}
