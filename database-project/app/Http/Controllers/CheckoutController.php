<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\CartItem;
use App\Models\Cart;
use App\Models\Product;
use App\Models\ProductKey;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $cart = Cart::with('cartItems.product')->where('user_id', $user->id)->first();

        if (!$cart || $cart->cartItems->isEmpty()) {
            return redirect()->route('home')->with('error', 'Your cart is empty');
        }

        // ตรวจสอบ stock ก่อน checkout
        foreach ($cart->cartItems as $item) {
            if ($item->product->stock < $item->quantity) {
                return redirect()->route('cart.index')
                    ->with('error', "Product '{$item->product->name}' has insufficient stock. Available: {$item->product->stock}");
            }
        }

        return view('checkout.index', compact('cart'));
    }

    public function store(Request $request)
    {
        $user = Auth::user();
        
        $cart = Cart::with('cartItems.product')->where('user_id', $user->id)->first();

        if (!$cart || $cart->cartItems->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Cart is empty');
        }

        try {
            DB::beginTransaction();

            // คำนวณยอดรวม
            $subtotal = 0;
            foreach ($cart->cartItems as $item) {
                $subtotal += $item->product->price * $item->quantity;
            }
            
            $tax = $subtotal * 0.03;
            $total = $subtotal + $tax;

            // สร้าง Order
            $order = Order::create([
                'user_id' => $user->id,
                'status' => 'pending',
                'tax' => $tax,
                'total' => $total,
            ]);

            // สร้าง Order Items และ assign Product Keys
            foreach ($cart->cartItems as $cartItem) {
                $product = $cartItem->product;
                $quantity = $cartItem->quantity;

                // ตรวจสอบ stock
                if ($product->stock < $quantity) {
                    throw new \Exception("Product '{$product->name}' has insufficient stock!");
                }

                // หา Product Keys ที่ยังไม่ใช้
                $availableKeys = ProductKey::where('product_id', $product->id)
                    ->where('is_used', false)
                    ->limit($quantity)
                    ->get();

                if ($availableKeys->count() < $quantity) {
                    throw new \Exception("Not enough product keys for '{$product->name}'. Need: {$quantity}, Available: {$availableKeys->count()}");
                }

                // สร้าง OrderItem สำหรับแต่ละ key
                foreach ($availableKeys as $key) {
                    OrderItem::create([
                        'order_id' => $order->id,
                        'product_id' => $product->id,
                        'product_key_id' => $key->id,
                        'unit_price' => $product->price,
                        'quantity' => 1, // แต่ละ OrderItem = 1 key
                    ]);

                    // Mark key as used
                    $key->update(['is_used' => true]);
                }

                // ลด stock
                $product->decrement('stock', $quantity);
            }

            // ลบ cart items
            $cart->clear();

            // ลบ session cart ด้วย (ถ้ามี)
            session()->forget('cart');

            DB::commit();

            return redirect()->route('profile.edit', ['tab' => 'orders'])
                ->with('success', "Order #{$order->id} placed successfully! Check your orders for product keys.");

        } catch (\Exception $e) {
            DB::rollBack();
            
            return redirect()->route('cart.index')
                ->with('error', 'Checkout failed: ' . $e->getMessage());
        }
    }
}