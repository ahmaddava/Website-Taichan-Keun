<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Menu;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $todayOrders = Order::whereDate('created_at', today())->count();
        $todayRevenue = Order::whereDate('created_at', today())
            ->whereIn('status', ['confirmed', 'processing', 'completed'])
            ->sum('total_amount');
        $totalMenus = Menu::where('is_available', true)->count();
        $pendingOrders = Order::where('status', 'pending')
            ->orWhere('status', 'waiting_confirmation')
            ->count();
        $totalCustomers = User::where('role', 'user')->count();
        $recentOrders = Order::with('user')->latest()->take(10)->get();
        $monthlyRevenue = Order::whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->whereIn('status', ['confirmed', 'processing', 'completed'])
            ->sum('total_amount');

        return view('admin.dashboard', compact(
            'todayOrders', 'todayRevenue', 'totalMenus',
            'pendingOrders', 'totalCustomers', 'recentOrders', 'monthlyRevenue'
        ));
    }
}
