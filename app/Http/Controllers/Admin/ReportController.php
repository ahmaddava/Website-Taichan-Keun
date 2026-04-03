<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $startDate = $request->input('start_date', now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->input('end_date', now()->format('Y-m-d'));

        $orders = Order::whereBetween('created_at', [$startDate, $endDate . ' 23:59:59'])
            ->whereIn('status', ['confirmed', 'processing', 'completed'])
            ->latest()
            ->get();

        $totalRevenue = $orders->sum('total_amount');
        $totalOrders = $orders->count();
        $avgOrderValue = $totalOrders > 0 ? $totalRevenue / $totalOrders : 0;

        $bestSelling = OrderItem::whereHas('order', function ($q) use ($startDate, $endDate) {
                $q->whereBetween('created_at', [$startDate, $endDate . ' 23:59:59'])
                  ->whereIn('status', ['confirmed', 'processing', 'completed']);
            })
            ->selectRaw('menu_id, sum(quantity) as total_qty, sum(subtotal) as total_revenue')
            ->groupBy('menu_id')
            ->with('menu')
            ->orderByDesc('total_qty')
            ->take(10)
            ->get();

        $dailyRevenue = Order::whereBetween('created_at', [$startDate, $endDate . ' 23:59:59'])
            ->whereIn('status', ['confirmed', 'processing', 'completed'])
            ->selectRaw('DATE(created_at) as date, SUM(total_amount) as revenue, COUNT(*) as orders')
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        return view('admin.reports.index', compact(
            'startDate', 'endDate', 'orders', 'totalRevenue',
            'totalOrders', 'avgOrderValue', 'bestSelling', 'dailyRevenue'
        ));
    }
}
