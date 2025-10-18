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
        $totalOrders = Order::count(); // ✅ เพิ่มบรรทัดนี้
        $totalRevenue = Order::where('status', 'complete')->sum('total');

        $repeatCustomers = DB::table('orders')
            ->select('user_id', DB::raw('COUNT(*) as order_count'))
            ->groupBy('user_id')
            ->having('order_count', '>', 1)
            ->count();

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

        // ---------- Order ล่าสุด ----------
        $recentOrders = Order::with('user')->latest()->take(5)->get();

        return view('admin.dashboard', compact(
            'productsCount',
            'completedOrdersCount',
            'totalOrders',       // ✅ ต้องมี
            'totalRevenue',
            'repeatCustomers',
            'recentOrders',
            'salesMonths',
            'salesTotals'
        ));
    }
}
