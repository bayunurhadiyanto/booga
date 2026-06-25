<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Order;
use App\Models\User;
use Carbon\Carbon;

class AdminDashboardController extends Controller
{
    public function index()
    {
        // Stats
        $totalOrders = Order::count();
        $totalCustomers = User::count();
        $totalProducts = Product::count();
        $totalRevenue = Order::whereIn('status', ['completed', 'delivered'])->sum('total');

        // Semua produk
        $products = Product::all();

        // Orders terbaru 10
        $orders = Order::with('user')->latest()->take(10)->get();

        // Pendapatan hari/minggu/bulan
        $today = Carbon::today();
        $startOfWeek = Carbon::now()->startOfWeek();
        $startOfMonth = Carbon::now()->startOfMonth();

        $revenueToday = Order::where('status', 'completed')->whereDate('created_at', $today)->sum('total');
        $revenueWeek = Order::where('status', 'completed')->whereBetween('created_at', [$startOfWeek, Carbon::now()])->sum('total');
        $revenueMonth = Order::where('status', 'completed')->whereBetween('created_at', [$startOfMonth, Carbon::now()])->sum('total');

        // Pendapatan 12 bulan terakhir untuk chart
        $monthlyRevenue = [];
        $labels = [];

        for ($i = 11; $i >= 0; $i--) {
            $month = Carbon::now()->subMonths($i);
            $labels[] = $month->format('M Y');
            $monthlyRevenue[] = Order::where('status', 'completed')
                ->whereYear('created_at', $month->year)
                ->whereMonth('created_at', $month->month)
                ->sum('total');
        }

        return view('admin.dashboard', compact(
            'totalOrders',
            'totalCustomers',
            'totalProducts',
            'totalRevenue',
            'revenueToday',
            'revenueWeek',
            'revenueMonth',
            'monthlyRevenue',
            'labels',
            'products',
            'orders'
        ));
    }

    // Halaman laporan pengeluaran harian + pendapatan
    public function reports()
    {
        // Pendapatan
        $todayRevenue = Order::whereDate('created_at', today())
            ->where('status', 'delivered')
            ->sum('total');

        $weekRevenue = Order::whereBetween('created_at', [Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()])
            ->where('status', 'delivered')
            ->sum('total');

        $monthRevenue = Order::whereMonth('created_at', now()->month)
            ->where('status', 'delivered')
            ->sum('total');

        // Chart pendapatan per bulan (12 bulan terakhir)
        $monthlyRevenue = [];
        $labels = []; // 
        for ($i = 11; $i >= 0; $i--) {
            $month = now()->subMonths($i);
            $labels[] = $month->format('M Y'); // 🔹
            $monthlyRevenue[] = Order::whereYear('created_at', $month->year)
                ->whereMonth('created_at', $month->month)
                ->where('status', 'delivered')
                ->sum('total');
        }

        return view('admin.reports', compact(
            'todayRevenue',
            'weekRevenue',
            'monthRevenue',
            'monthlyRevenue',
            'labels' // 
        ));
    }

}