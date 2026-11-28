<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Report;
use App\Models\User;

class OwnerController extends Controller
{
    public function dashboard()
    {
        $totalRevenue = Order::where('status', 'completed')->sum('total');
        $totalOrders = Order::count();
        $totalCustomers = User::where('role', 'customer')->count();
        $totalProducts = Product::count();

        $monthlyRevenue = Order::where('status', 'completed')
            ->whereMonth('created_at', now()->month)
            ->sum('total');

        $dailyRevenue = Order::where('status', 'completed')
            ->whereDate('created_at', now())
            ->sum('total');

        $yearlyRevenue = Order::where('status', 'completed')
            ->whereYear('created_at', now()->year)
            ->sum('total');

        $weeklyThis = Order::where('status', 'completed')
            ->whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()])
            ->sum('total');

        $weeklyLast = Order::where('status', 'completed')
            ->whereBetween('created_at', [now()->subWeek()->startOfWeek(), now()->subWeek()->endOfWeek()])
            ->sum('total');

        $weeklyGrowth = $weeklyLast > 0 ? (($weeklyThis - $weeklyLast) / $weeklyLast) * 100 : ($weeklyThis > 0 ? 100 : 0);

        $recentOrders = Order::with('user', 'items')
            ->latest()
            ->limit(5)
            ->get();

        return view('owner.dashboard', compact(
            'totalRevenue',
            'totalOrders',
            'totalCustomers',
            'totalProducts',
            'monthlyRevenue',
            'dailyRevenue',
            'yearlyRevenue',
            'weeklyGrowth',
            'recentOrders'
        ));
    }

    public function revenue()
    {
        $baseQuery = Order::where('status', 'completed');

        $totalRevenue = (clone $baseQuery)->sum('total');
        $totalOrders = (clone $baseQuery)->count();
        $totalCustomers = User::where('role', 'customer')->count();
        $totalProducts = Product::count();

        $todayRevenue = (clone $baseQuery)->whereDate('created_at', now())->sum('total');
        $weeklyRevenue = (clone $baseQuery)->whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()])->sum('total');
        $monthlyRevenue = (clone $baseQuery)->whereMonth('created_at', now()->month)->sum('total');
        $yearlyRevenue = (clone $baseQuery)->whereYear('created_at', now()->year)->sum('total');

        $dailyRevenues = (clone $baseQuery)
            ->whereBetween('created_at', [now()->subDays(29)->startOfDay(), now()->endOfDay()])
            ->selectRaw('DATE(created_at) as date, SUM(total) as total')
            ->groupBy('date')
            ->pluck('total', 'date');

        $dailyRevenue = collect(range(29, 0))->map(function ($day) use ($dailyRevenues) {
            $date = now()->subDays($day);
            return [
                'label' => $date->format('d M'),
                'total' => (int) ($dailyRevenues[$date->format('Y-m-d')] ?? 0),
            ];
        });

        $monthlyRevenues = (clone $baseQuery)
            ->whereBetween('created_at', [now()->subMonths(11)->startOfMonth(), now()->endOfMonth()])
            ->selectRaw("DATE_FORMAT(created_at, '%Y-%m') as month, SUM(total) as total")
            ->groupBy('month')
            ->pluck('total', 'month');

        $monthlyRevenueChart = collect(range(11, 0))->map(function ($i) use ($monthlyRevenues) {
            $date = now()->subMonths($i);
            $key = $date->format('Y-m');
            return [
                'label' => $date->format('M Y'),
                'total' => (int) ($monthlyRevenues[$key] ?? 0),
            ];
        });

        $paymentMethodStats = (clone $baseQuery)
            ->selectRaw('payment_method, COUNT(*) as total, SUM(total) as revenue')
            ->whereNotNull('payment_method')
            ->groupBy('payment_method')
            ->get();

        $topProducts = OrderItem::selectRaw('product_id, SUM(quantity) as total_qty, SUM(price * quantity) as total_revenue')
            ->whereHas('order', fn($q) => $q->where('status', 'completed'))
            ->groupBy('product_id')
            ->orderByDesc('total_revenue')
            ->with('product')
            ->limit(5)
            ->get();

        $avgOrderValue = $totalOrders > 0 ? $totalRevenue / $totalOrders : 0;

        $recentTransactions = Order::with('user', 'items.product')
            ->latest()
            ->limit(5)
            ->get();

        return view('owner.revenue', compact(
            'totalRevenue', 'totalOrders', 'totalCustomers', 'totalProducts',
            'todayRevenue', 'weeklyRevenue', 'monthlyRevenue', 'yearlyRevenue',
            'dailyRevenue', 'monthlyRevenueChart', 'paymentMethodStats',
            'topProducts', 'avgOrderValue', 'recentTransactions'
        ));
    }

    public function laporan()
    {
        $totalRevenue = Order::where('status', 'completed')->sum('total');
        $totalOrders = Order::count();
        $totalCustomers = User::where('role', 'customer')->count();
        $totalProducts = Product::count();

        $monthlyRevenue = Order::where('status', 'completed')
            ->whereMonth('created_at', now()->month)
            ->sum('total');

        $weeklyRevenue = Order::where('status', 'completed')
            ->whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()])
            ->sum('total');

        $yearlyRevenue = Order::where('status', 'completed')
            ->whereYear('created_at', now()->year)
            ->sum('total');

        $recentTransactions = Order::with('user', 'items.product')
            ->latest()
            ->limit(4)
            ->get();

        $dailyRevenues = Order::where('status', 'completed')
            ->whereBetween('created_at', [now()->subDays(6)->startOfDay(), now()->endOfDay()])
            ->selectRaw('DATE(created_at) as date, SUM(total) as total')
            ->groupBy('date')
            ->pluck('total', 'date');

        $dailyRevenue = collect(range(6, 0))->map(function ($day) use ($dailyRevenues) {
            $date = now()->subDays($day);
            return [
                'date' => $date->format('D'),
                'total' => (int) ($dailyRevenues[$date->format('Y-m-d')] ?? 0),
            ];
        });

        $sentReports = Report::with('sender')
            ->latest()
            ->get();

        $activeReport = request('report')
            ? $sentReports->firstWhere('id', request('report'))
            : $sentReports->first();

        return view('owner.laporan', compact(
            'totalRevenue', 'totalOrders', 'totalCustomers', 'totalProducts',
            'monthlyRevenue', 'weeklyRevenue', 'yearlyRevenue',
            'recentTransactions', 'dailyRevenue', 'sentReports', 'activeReport'
        ));
    }
}
