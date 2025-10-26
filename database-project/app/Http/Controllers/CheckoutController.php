<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\PaymentMethod;
use App\Models\Product;
use App\Models\ProductKey;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Crypt;

class CheckoutController extends Controller
{
    public function create()
    {
        return view('checkout.index');
    }

    public function store(Request $request)
    {
        $user = Auth::user();
        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return response()->json(['error' => 'Your cart is empty'], 400);
        }

        try {
            DB::beginTransaction();

            $paymentMethodId = null;
            $deleteCardAfter = false;

            // Handle payment method
            if ($request->has('payment_method_id') && $request->payment_method_id !== 'new') {
                $paymentMethodId = $request->payment_method_id;
                
                $paymentMethod = PaymentMethod::where('id', $paymentMethodId)
                    ->where('user_id', $user->id)
                    ->first();
                    
                if (!$paymentMethod) {
                    throw new \Exception('Invalid payment method');
                }
            } else {
                $validated = $request->validate([
                    'cardholder_name' => 'required|string|max:255',
                    'card_number' => 'required|string|regex:/^\d{13,19}$/',
                    'expiry' => 'required|string|regex:/^\d{2}\/\d{2}$/',
                    'cvv' => 'required|string|regex:/^\d{3,4}$/',
                ]);

                  // ตรวจประเภทบัตรอัตโนมัติ (Visa, MasterCard)
                    $cardNumber = $validated['card_number'];
                    $cardType = match (true) {
                        str_starts_with($cardNumber, '4') => 'Visa',
                        str_starts_with($cardNumber, '5') => 'MasterCard',
                        str_starts_with($cardNumber, '3') => 'American Express',
                        default => 'Unknown',
                    };

                $paymentMethod = PaymentMethod::create([
                    'user_id' => $user->id,
                    'cardholder_name' => $validated['cardholder_name'],
                    'card_number' => Crypt::encryptString($validated['card_number']),
                    'expiry_date' => Crypt::encryptString($validated['expiry']),
                    'cvv' => Crypt::encryptString($validated['cvv']),
                    'card_type' => $cardType,
                ]);

                $paymentMethodId = $paymentMethod->id;

                if (!$request->has('save_card')) {
                    $deleteCardAfter = true;
                }
            }

            $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|email|max:255',
            ]);

            // Calculate totals
            $subtotal = collect($cart)->sum(fn($i) => ($i['price'] ?? 0) * ($i['quantity'] ?? 1));
            $tax = $subtotal * 0.03;
            $total = $subtotal + $tax;

            // Create Order
            $order = Order::create([
                'user_id' => $user->id,
                'payment_method_id' => $paymentMethodId,
                'subtotal' => $subtotal,
                'tax' => $tax,
                'total' => $total,
                'status' => 'paid',
            ]);

            // Add items to order - CREATE INDIVIDUAL ORDER ITEMS
            foreach ($cart as $item) {
                $product = Product::find($item['id']);
                
                if (!$product || $product->stock < $item['quantity']) {
                    throw new \Exception('Product out of stock: ' . ($product->name ?? 'Unknown'));
                }

                // Create single OrderItem with full quantity
                $orderItem = OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item['id'],
                    'quantity' => $item['quantity'],
                    'price' => $item['price'],
                ]);

                // Reserve keys (assign แต่ยัง is_used = false)
                 $availableKeys = ProductKey::where('product_id', $product->id)
                    ->whereNull('assigned_to_order_item_id')
                    ->where('is_used', false)
                    ->limit($item['quantity'])
                    ->get();

                    if ($availableKeys->count() < $item['quantity']) {
                        throw new \Exception('Not enough keys for: ' . $product->name);
                    }

                    // ✅ Assign keys to order item
                    foreach ($availableKeys as $key) {
                        $key->update([
                            'assigned_to_order_item_id' => $orderItem->id,
                            // is_used ยังเป็น false (ลูกค้ายังไม่ได้รับ)
                        ]);
                }
            }

            session()->forget('cart');

            if ($deleteCardAfter) {
                PaymentMethod::find($paymentMethodId)->delete();
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'order_id' => $order->id,
                'message' => 'Order placed successfully!'
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => 'Error creating order: ' . $e->getMessage()], 500);
        }
    }

    public function show($orderId)
    {
        $order = Order::with('orderItems.product')->findOrFail($orderId);
        
        if ($order->user_id !== Auth::id()) {
            abort(403);
        }

        return view('order-confirmed', ['order' => $order]);
    }
}