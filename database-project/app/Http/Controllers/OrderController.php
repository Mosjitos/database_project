<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    // แสดงเฉพาะ order ของผู้ใช้ที่ล็อกอินอยู่
    public function index()
    {
        $userId = Auth::id();

        // ดึงออเดอร์พร้อมข้อมูล order_items และ product
        $orders = Order::with(['items.product'])
            ->where('user_id', $userId)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('orders-list', compact('orders'));
    }
}
