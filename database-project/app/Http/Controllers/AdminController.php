<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Order;
use App\Models\User;

class AdminController extends Controller
{
    public function index()
    {
        // ดึงสถิติ
        $productsCount = Product::count();
        $completedOrdersCount = Order::where('status', 'complete')->count();
        $totalRevenue = Order::where('status', 'complete')->sum('total');
        
        // Top selling products
        $topProducts = Product::withCount('orderItems')
            ->orderBy('order_items_count', 'desc')
            ->take(5)
            ->get();
        // ดึง order ล่าสุด 5 รายการ
        $recentOrders = Order::with('user')
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        $lowStockProducts = Product::where('stock', '>', 0)
        ->where('stock', '<=', 5)
        ->get();


        return view('admin.dashboard', compact(
            'productsCount',
            'completedOrdersCount',
            'totalRevenue',
            'topProducts',
            'recentOrders',
            'lowStockProducts',
        ));
    }
}
