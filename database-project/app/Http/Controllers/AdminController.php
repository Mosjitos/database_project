<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Order;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    public function index()
    {
        // -------- สถิติภาพรวม --------
        $productsCount = Product::count();
        $completedOrdersCount = Order::where('status', 'complete')->count();
        $totalOrders = Order::count();
        $totalRevenue = Order::where('status', 'complete')->sum('total');

        // -------- ลูกค้าซื้อซ้ำ --------
        $repeatCustomers = DB::table('orders')
            ->select('user_id', DB::raw('COUNT(*) as order_count'))
            ->groupBy('user_id')
            ->having('order_count', '>', 1)
            ->count();

        // -------- Top 5 สินค้าขายดี --------
        $topProducts = Product::withCount('orderItems')
            ->orderBy('order_items_count', 'desc')
            ->take(5)
            ->get();

        // -------- ออเดอร์ล่าสุด 5 รายการ --------
        $recentOrders = Order::with('user')
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        // -------- สินค้าคงเหลือน้อย (<=5) --------
        $lowStockProducts = Product::where('stock', '>', 0)
            ->where('stock', '<=', 5)
            ->get();

        // -------- ส่งทั้งหมดไปยัง view --------
        return view('admin.dashboard', compact(
            'productsCount',
            'completedOrdersCount',
            'totalOrders',
            'totalRevenue',
            'repeatCustomers',
            'topProducts',
            'recentOrders',
            'lowStockProducts'
        ));
    }
}
