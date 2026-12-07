<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Order;
use App\Models\User;
use App\Models\ProductVariant;
use App\Models\OrderStatusHistory;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $totalProducts = Product::count();

        $totalCustomers = User::whereHas('role', function ($query) {
            $query->where('name', 'customer');
        })->count();

        $totalOrders = Order::count();

        $totalRevenue = Order::where('payment_status', 'paid')
            ->sum('total_amount');

        $pendingOrders = Order::where('order_status', 'pending')
            ->count();

        $lowStock = ProductVariant::where('stock', '<=', 5)
            ->where('is_active', true)
            ->count();

        $recentOrders = Order::with('user')
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalProducts',
            'totalCustomers',
            'totalOrders',
            'totalRevenue',
            'pendingOrders',
            'lowStock',
            'recentOrders'
        ));
    }
}
