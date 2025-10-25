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
            'orderItems.productKeys:id,key_code'
        ])->findOrFail($id);

        return view('admin.orders.show', compact('order'));
    }

    public function edit($id)
    {
        $order = Order::with(['user', 'orderItems.product', 'orderItems.productKey'])->findOrFail($id);
        return view('admin.orders.edit', compact('order'));
    }

    public function update(Request $request, $id)
    {
        $order = Order::with('orderItems.product')->findOrFail($id);

        // อัปเดตสถานะออเดอร์ตามที่แอดมินเลือก
        $order->status = $request->input('status');
        $order->save();

        // ถ้าออเดอร์ถูกทำเป็น complete → assign key ให้อัตโนมัติ
        if ($order->status === 'complete') {
            foreach ($order->orderItems as $item) {
                $availableKeys = \App\Models\ProductKey::where('product_id', $item->product_id)
                    ->whereNull('assigned_to_order_item_id')
                    ->where('is_used', false)
                    ->limit($item->quantity)
                    ->get();

                if ($availableKeys->count() < $item->quantity) {
                    \Log::warning("Not enough product keys for product_id: {$item->product_id}");
                    continue;
                }

                foreach ($availableKeys as $key) {
                    $key->assigned_to_order_item_id = $item->id;
                    $key->is_used = true;
                    $key->save();
                }
            }
        }



        return redirect()->route('admin.orders.index')
            ->with('success', 'Order updated successfully!');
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

                if ($request->status !== 'cancel') {
                    $product->decrement('stock', $quantity);
                }

                // Create OrderItem with full quantity
                $orderItem = OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'quantity' => $quantity,
                    'price' => $itemData['price'],
                ]);

                // Assign keys if status is complete
                if ($request->status === 'complete') {
                    for ($i = 0; $i < $quantity; $i++) {
                        $productKey = ProductKey::where('product_id', $product->id)
                            ->where('is_used', false)
                            ->whereNull('assigned_to_order_item_id')
                            ->first();

                        if ($productKey) {
                            $productKey->update([
                                'is_used' => true,
                                'assigned_to_order_item_id' => $orderItem->id
                            ]);
                        } else {
                            throw new \Exception("Not enough product keys for {$product->name}");
                        }
                    }
                }
            }

            DB::commit();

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