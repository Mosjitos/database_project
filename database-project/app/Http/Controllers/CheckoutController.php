<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\PaymentMethod;
use Illuminate\Support\Facades\Auth;

class CheckoutController extends Controller
{
    // แสดงหน้า checkout
    public function create()
    {
        return view('checkout.index');
    }

    // บันทึกคำสั่งซื้อ
    public function store(Request $request)
    {
        // Validate input
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'cardholder_name' => 'required|string|max:255',
            'card_number' => 'required|string|regex:/^\d{16}$/',
            'expiry' => 'required|string|regex:/^\d{2}\/\d{2}$/',
            'cvv' => 'required|string|regex:/^\d{3}$/',
        ], [
            'card_number.regex' => 'Card number must be 16 digits',
            'expiry.regex' => 'Expiry must be in MM/YY format',
            'cvv.regex' => 'CVV must be 3 digits',
        ]);

        $user = Auth::user();
        $cart = session()->get('cart', []);

        // Check if cart is empty
        if (empty($cart)) {
            return response()->json(['error' => 'Your cart is empty'], 400);
        }

        try {
            // Create Payment Method Record
            $paymentMethod = PaymentMethod::create([
                'user_id' => $user->id,
                'cardholder_name' => $validated['cardholder_name'],
                'card_number' => encrypt($validated['card_number']),
                'expiry_date' => $validated['expiry'],
                'cvv' => encrypt($validated['cvv']),
            ]);

            // Calculate totals
            $subtotal = collect($cart)->sum(fn($i) => ($i['price'] ?? 0) * ($i['quantity'] ?? 1));
            $tax = $subtotal * 0.03;
            $total = $subtotal + $tax;

            // Create Order
            $order = Order::create([
                'user_id' => $user->id,
                'payment_method_id' => $paymentMethod->id,
                'name' => $validated['name'],
                'email' => $validated['email'],
                'subtotal' => $subtotal,
                'tax' => $tax,
                'total' => $total,
                'status' => 'pending',
            ]);

            // Add items to order
            foreach ($cart as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item['id'],
                    'quantity' => $item['quantity'],
                    'price' => $item['price'],
                ]);
            }

            // Clear cart after successful order
            session()->forget('cart');

            // Return JSON response for modal
            return response()->json([
                'success' => true,
                'order_id' => $order->id,
                'message' => 'Order placed successfully!'
            ]);

        } catch (\Exception $e) {
            return response()->json(['error' => 'Error creating order: ' . $e->getMessage()], 500);
        }
    }

    public function show($orderId)
    {
        $order = Order::with('items.product')->findOrFail($orderId);
        
        // ตรวจสอบว่าเป็นเจ้าของคำสั่งซื้อ
        if ($order->user_id !== Auth::id()) {
            abort(403);
        }

        return view('order-confirmed', ['order' => $order]);
    }
}