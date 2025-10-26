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
use Illuminate\Support\Facades\Mail;
use App\Mail\OrderCompleteMail;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $query = Order::with('user');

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

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $orders = $query->orderByDesc('created_at')->paginate(20);

        return view('admin.orders.index', compact('orders'));
    }

    public function show($id)
    {
        $order = Order::with([
            'user:id,name,email',
            'orderItems.product:id,name,price,platform,image_url',
            'orderItems.productKeys:id,key_code,assigned_to_order_item_id', // ✅ เพิ่ม foreign key ด้วย
        ])->findOrFail($id);

        return view('admin.orders.show', compact('order'));
    }

    public function edit($id)
    {
        $order = Order::with(['user', 'orderItems.product', 'orderItems.productKeys'])->findOrFail($id);
        return view('admin.orders.edit', compact('order'));
    }

    public function update(Request $request, $id)
    {
        $order = Order::with('orderItems.product')->findOrFail($id);

        $oldStatus = $order->status; // ← เก็บ status เก่า
        $order->status = $request->input('status');
        $order->save();

        // Assign product keys อัตโนมัติเมื่อ complete
        if ($order->status === 'complete' && $oldStatus !== 'complete') {
            DB::beginTransaction();
            
            try {
                foreach ($order->orderItems as $item) {
                    // ดึง keys ที่ assign ไว้แล้ว (จาก checkout)
                    $assignedKeys = ProductKey::where('assigned_to_order_item_id', $item->id)
                        ->where('is_used', false)
                        ->get();

                    // ถ้ามี keys ที่ assign ไว้แล้ว ให้ mark เป็น used
                    if ($assignedKeys->count() > 0) {
                        foreach ($assignedKeys as $key) {
                            $key->is_used = true;
                            $key->save();
                        }
                    } else {
                        // ถ้ายังไม่มี keys (กรณีสร้าง order จาก admin) ให้ assign ใหม่
                        $availableKeys = ProductKey::where('product_id', $item->product_id)
                            ->whereNull('assigned_to_order_item_id')
                            ->where('is_used', false)
                            ->limit($item->quantity)
                            ->get();

                        if ($availableKeys->count() < $item->quantity) {
                            throw new \Exception("Not enough keys for {$item->product->name}");
                        }

                        foreach ($availableKeys as $key) {
                            $key->assigned_to_order_item_id = $item->id;
                            $key->is_used = true;
                            $key->save();
                        }
                    }
                }

                DB::commit();

                // ส่ง Email พร้อม Keys
                try {
                    // Load ข้อมูลที่จำเป็นสำหรับ email
                    $order->load(['user', 'orderItems.product', 'orderItems.productKeys']);
                    
                    Mail::to($order->user->email)->send(new OrderCompleteMail($order));
                    
                    return redirect()->route('admin.orders.show', $order->id)
                        ->with('success', '✅ Order completed! Keys sent to ' . $order->user->email);
                        
                } catch (\Exception $e) {
                    return redirect()->route('admin.orders.show', $order->id)
                        ->with('warning', '⚠️ Order completed but failed to send email: ' . $e->getMessage());
                }

            } catch (\Exception $e) {
                DB::rollBack();
                return redirect()->back()
                    ->with('error', 'Error completing order: ' . $e->getMessage());
            }
        }

        return redirect()->route('admin.orders.show', $order->id)
            ->with('success', 'Order status updated successfully!');
    }

    public function destroy($id)
    {
        try {
            $order = Order::with('orderItems')->findOrFail($id);

            DB::beginTransaction();

            // Return product keys assigned to this order
            foreach ($order->orderItems as $item) {
                ProductKey::where('assigned_to_order_item_id', $item->id)
                    ->update([
                        'is_used' => false,
                        'assigned_to_order_item_id' => null
                    ]);
                
                // Return stock if not cancelled
                if ($order->status !== 'cancel') {
                    $item->product->increment('stock', $item->quantity);
                }
            }

            $order->orderItems()->delete();
            $order->delete();

            DB::commit();

            return redirect()->route('admin.orders.index')
                ->with('success', "Order #{$order->id} has been deleted successfully.");

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'Error deleting order: ' . $e->getMessage());
        }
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

            foreach ($products as $productData) {
                $product = Product::findOrFail($productData['product_id']);
                $quantity = (int)$productData['quantity'];
                
                if ($request->status !== 'cancel' && $product->stock < $quantity) {
                    throw new \Exception("Product '{$product->name}' has insufficient stock! Available: {$product->stock}, Requested: {$quantity}");
                }

                $itemTotal = $product->price * $quantity;
                $total += $itemTotal;
                
                $orderItems[] = [
                    'product_id' => $product->id,
                    'product' => $product,
                    'price' => $product->price,
                    'quantity' => $quantity,
                ];
            }

            $subtotal = $total / 1.03;
            $tax = $total - $subtotal;

            $order = Order::create([
                'user_id' => $user->id,
                'payment_method_id' => null,
                'subtotal' => $subtotal,
                'tax' => $tax,
                'total' => $total,
                'status' => $request->status,
            ]);

            foreach ($orderItems as $itemData) {
                $product = $itemData['product'];
                $quantity = $itemData['quantity'];

                // Create OrderItem with full quantity
                $orderItem = OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'quantity' => $quantity,
                    'price' => $itemData['price'],
                ]);

                // Reserve keys ก่อน (assign แต่ยัง is_used = false)
                if ($request->status !== 'cancel') {
                    $availableKeys = ProductKey::where('product_id', $product->id)
                        ->whereNull('assigned_to_order_item_id')
                        ->where('is_used', false)
                        ->limit($quantity)
                        ->get();

                    if ($availableKeys->count() < $quantity) {
                        throw new \Exception("Not enough product keys for {$product->name}");
                    }

                    foreach ($availableKeys as $key) {
                        $key->assigned_to_order_item_id = $orderItem->id;
                        
                        // ถ้า status = complete ให้ mark เป็น used ทันที
                        if ($request->status === 'complete') {
                            $key->is_used = true;
                        }
                        
                        $key->save();
                    }
                }
            }

            DB::commit();

            // ถ้าสร้าง order แล้ว complete เลย ให้ส่ง email ทันที
            if ($request->status === 'complete') {
                try {
                    $order->load(['user', 'orderItems.product', 'orderItems.productKeys']);
                    Mail::to($order->user->email)->send(new OrderCompleteMail($order));
                    
                    return redirect()->route('admin.orders.index')
                        ->with('success', "✅ Order #{$order->id} created and keys sent to {$user->email}! Total: ฿" . number_format($total, 2));
                        
                } catch (\Exception $e) {
                    return redirect()->route('admin.orders.index')
                        ->with('warning', "Order #{$order->id} created but failed to send email: " . $e->getMessage());
                }
            }

            return redirect()->route('admin.orders.index')
                ->with('success', "Order #{$order->id} created successfully for {$user->name}! Total: ฿" . number_format($total, 2));

        } catch (\Exception $e) {
            DB::rollBack();
            return back()
                ->with('error', 'Failed to create order: ' . $e->getMessage())
                ->withInput();
        }
    }
}