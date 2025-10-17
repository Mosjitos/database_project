<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    /**
     * แสดงรายการคำสั่งซื้อทั้งหมด (พร้อมค้นหา + กรอง)
     */
    public function index(Request $request)
    {
        $query = Order::with('user');

        // 🔍 ค้นหา
        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                $q->where('id', $search)
                  ->orWhereHas('user', function ($q2) use ($search) {
                      $q2->where('name', 'like', "%{$search}%")
                         ->orWhere('email', 'like', "%{$search}%");
                  });
            });
        }

        // 📦 กรองตามสถานะ
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // 📅 เรียงตามวันที่ล่าสุด
        $orders = $query->orderByDesc('created_at')->paginate(20);

        return view('admin.orders.index', compact('orders'));
    }

    /**
     * อัปเดตสถานะคำสั่งซื้อ
     */
    public function updateStatus(Request $request, $id)
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,paid,complete,cancel',
        ]);

        $order = Order::findOrFail($id);
        $oldStatus = $order->status;
        $order->update(['status' => $validated['status']]);

        return back()->with('success', "✅ Order #{$order->id} status updated from '{$oldStatus}' → '{$order->status}'.");
    }

    /**
     * แสดงรายละเอียดคำสั่งซื้อ (หน้า View Details)
     */
    public function show($id)
    {
        $order = Order::with([
            'user:id,name,email',
            'orderItems.product:id,name,price',
            'orderItems.productKey:id,key_code'
        ])->findOrFail($id);

        return view('admin.orders.show', compact('order'));
    }

    public function destroy($id)
    {
        $order = Order::findOrFail($id);
        $order->delete();

        return back()->with('success', "🗑️ Order #{$order->id} has been deleted successfully.");
    }

    public function edit($id)
    {
        $order = Order::with(['user', 'orderItems.product'])->findOrFail($id);
        return view('admin.orders.edit', compact('order'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:pending,paid,complete,cancel',
            'total' => 'required|numeric|min:0',
        ]);

        $order = Order::findOrFail($id);
        $order->update([
            'status' => $request->status,
            'total' => $request->total,
        ]);

        return redirect()->route('admin.orders.index')->with('success', "✅ Order #{$order->id} updated successfully!");
    }


}
