<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    public function index()
    {
        // ---------- สรุปสถิติ ----------
        $productsCount = Product::count();
        $completedOrdersCount = Order::where('status', 'complete')->count();
        $totalOrders = Order::count();
        $totalRevenue = Order::where('status', 'complete')->sum('total');

        // ---------- ลูกค้าซื้อซ้ำ ----------
        $repeatCustomers = DB::table('orders')
            ->select('user_id', DB::raw('COUNT(*) as order_count'))
            ->groupBy('user_id')
            ->having('order_count', '>', 1)
            ->count();

        // ---------- Top 5 สินค้าขายดี ----------
        $topProducts = Product::select('products.*')
        ->selectRaw('SUM(order_items.quantity) as total_units_sold')
        ->join('order_items', 'products.id', '=', 'order_items.product_id')
        ->join('orders', 'order_items.order_id', '=', 'orders.id')
        ->where('orders.status', 'complete') // นับเฉพาะออเดอร์ที่สำเร็จ
        ->groupBy('products.id')
        ->orderByDesc('total_units_sold')
        ->take(5)
        ->get();

        // ---------- ออเดอร์ล่าสุด 5 รายการ ----------
        $recentOrders = Order::with('user')
            ->latest()  // เทียบเท่า orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        // ---------- สินค้าคงเหลือน้อย (<=5) ----------
        $lowStockProducts = Product::where('stock', '>', 0)
            ->where('stock', '<=', 5)
            ->get();

        // ---------- สรุปยอดขาย 6 เดือนล่าสุด ----------
        $sales = Order::select(
                DB::raw('DATE_FORMAT(created_at, "%b %Y") as month'),
                DB::raw('SUM(total) as total')
            )
            ->where('status', 'complete')
            ->groupBy('month')
            ->orderBy(DB::raw('MIN(created_at)'), 'asc')
            ->limit(6)
            ->get();

        $salesMonths = $sales->pluck('month');
        $salesTotals = $sales->pluck('total');

        // ---------- ส่งข้อมูลไปยัง View ----------
        return view('admin.dashboard', compact(
            'productsCount',
            'completedOrdersCount',
            'totalOrders',
            'totalRevenue',
            'repeatCustomers',
            'topProducts',
            'recentOrders',
            'lowStockProducts',
            'salesMonths',
            'salesTotals'
        ));
    }
}