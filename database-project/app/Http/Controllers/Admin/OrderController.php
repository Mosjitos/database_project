<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\User;
use App\Models\Product;
use App\Models\ProductKey;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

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

        $order = Order::with('orderItems.productKey', 'orderItems.product')->findOrFail($id);
        $oldStatus = $order->status;
        $newStatus = $validated['status'];

        // ตรวจสอบ: ถ้าเปลี่ยนจากสถานะอื่น → cancel
        if ($newStatus === 'cancel' && $oldStatus !== 'cancel') {
            foreach ($order->orderItems as $item) {
                // คืน key กลับ (ถ้ามี)
                if ($item->productKey) {
                    $item->productKey->update([
                        'is_used' => false,
                        'assigned_to_order_item_id' => null,
                    ]);
                }

                // คืน stock ของสินค้านั้น
                $item->product->increment('stock', $item->quantity);
            }
        }

        // ✏️ อัปเดตสถานะคำสั่งซื้อ
        $order->update(['status' => $newStatus]);

        return back()->with('success', "✅ Order #{$order->id} status updated from '{$oldStatus}' → '{$newStatus}'.");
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

    public function create()
    {
        $users = User::orderBy('name')->get();
        $products = Product::where('stock', '>', 0)->orderBy('name')->get();
        
        return response()->json([
            'users' => $users,
            'products' => $products
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'products' => 'required|array|min:1',
            'products.*.product_id' => 'required|exists:products,id',
            'products.*.quantity' => 'required|integer|min:1',
            'status' => 'required|in:pending,paid,complete,cancel',
        ]);

        try {
            DB::beginTransaction();

            $user = User::findOrFail($request->user_id);
            $products = $request->products;
            $total = 0;
            $orderItems = [];

            // คำนวณราคารวมและตรวจสอบสินค้า + stock
            foreach ($products as $productData) {
                $product = Product::findOrFail($productData['product_id']);
                $quantity = (int)$productData['quantity'];
                
                // ตรวจสอบ stock เพียงพอหรือไม่
                if ($product->stock < $quantity) {
                    throw new \Exception("Product '{$product->name}' has insufficient stock! Available: {$product->stock}, Requested: {$quantity}");
                }

                $itemTotal = $product->price * $quantity;
                $total += $itemTotal;
                
                $orderItems[] = [
                    'product_id' => $product->id,
                    'product' => $product,
                    'unit_price' => $product->price,
                    'quantity' => $quantity,
                ];
            }

            // สร้าง Order
            $order = Order::create([
                'user_id' => $user->id,
                'status' => $request->status,
                'total' => $total,
            ]);

            // สร้าง Order Items และ assign Product Keys
            foreach ($orderItems as $itemData) {
                $product = $itemData['product'];
                $quantity = $itemData['quantity'];

                // หาคีย์ที่ยังไม่ใช้ตามจำนวนที่ต้องการ
                $availableKeys = ProductKey::where('product_id', $product->id)
                    ->where('is_used', false)
                    ->limit($quantity)
                    ->get();

                if ($availableKeys->count() < $quantity) {
                    throw new \Exception("Not enough product keys available for '{$product->name}'. Need: {$quantity}, Available: {$availableKeys->count()}");
                }

                // สร้าง OrderItem สำหรับแต่ละ key
                foreach ($availableKeys as $key) {
                    $key->update(['is_used' => true]);
                    
                    $orderItem = OrderItem::create([
                        'order_id' => $order->id,
                        'product_id' => $product->id,
                        'product_key_id' => $key->id,
                        'unit_price' => $itemData['unit_price'],
                        'quantity' => 1, // แต่ละ OrderItem = 1 key
                    ]);
                    // ผูก ProductKey กับ OrderItem ที่สร้างใหม่
                    $key->update(['assigned_to_order_item_id' => $orderItem->id]);
                }

                // ลด stock
                $product->decrement('stock', $quantity);
            }

            DB::commit();

            return redirect()->route('admin.orders.index')
                ->with('success', "✅ Order #{$order->id} created successfully for {$user->name}! Total: ฿" . number_format($total, 2));

        } catch (\Exception $e) {
            DB::rollBack();
            return back()
                ->with('error', 'Failed to create order: ' . $e->getMessage())
                ->withInput();
        }
    }
}