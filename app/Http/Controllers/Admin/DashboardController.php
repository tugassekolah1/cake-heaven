<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // 1. Ambil 10 Pesanan Terbaru + Relasi Produk (PENTING!)
        $recentOrders = Order::with(['items.product'])->latest()->take(10)->get();

        // 2. Statistik
        $todayOrdersCount = Order::whereDate('created_at', Carbon::today())->count();
        $todayRevenue = Order::whereDate('created_at', Carbon::today())
            ->where('status', 'completed')
            ->sum('total_price');

        $weekRevenue = Order::whereBetween('created_at', [Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()])
            ->where('status', 'completed')
            ->sum('total_price');

        $monthRevenue = Order::whereMonth('created_at', Carbon::now()->month)
            ->whereYear('created_at', Carbon::now()->year)
            ->where('status', 'completed')
            ->sum('total_price');

        // 3. Produk
        $products = Product::all();

        // 4. Return
        return view('admin.dashboard', compact(
            'recentOrders', 
            'todayOrdersCount', 
            'todayRevenue', 
            'weekRevenue', 
            'monthRevenue', 
            'products'
        ));
    }
}