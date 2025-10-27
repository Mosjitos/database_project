<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Cart;
use App\Models\CartItem;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    public function addToCart(Request $request, $id)
    {
        $product = Product::find($id);

        if (!$product) {
            return redirect()->back()->with('error', 'Product not found.');
        }

        // เช็ค stock ตั้งแต่แรก
        if ($product->stock <= 0) {
            return redirect()->back()->with('error', 'Product is out of stock.');
        }

        $user = Auth::user();
        
        // เช็ค quantity ปัจจุบันใน session cart (แก้ไข: ใช้ == แทน ===)
        $sessionCart = session()->get('cart', []);
        $currentQuantityInSession = 0;
        
        foreach ($sessionCart as $item) {
            // ใช้ == เพื่อเปรียบเทียบแบบ loose (ไม่สน type)
            if ($item['id'] == $id) {
                $currentQuantityInSession = (int)$item['quantity'];
                break;
            }
        }
        
        // เช็คว่า quantity ปัจจุบัน + 1 เกิน stock หรือไม่
        if (($currentQuantityInSession + 1) > $product->stock) {
            return redirect()->back()->with('error', 'Not enough stock. Only ' . $product->stock . ' available, you already have ' . $currentQuantityInSession . ' in cart.');
        }

        $cart = Cart::firstOrCreate(['user_id' => $user->id]);

        $cartItem = CartItem::where('cart_id', $cart->id)
            ->where('product_id', $id)
            ->first();

        if ($cartItem) {
            $cartItem->increment('quantity');
        } else {
            // สร้าง item ใหม่
            CartItem::create([
                'cart_id' => $cart->id,
                'product_id' => $product->id,
                'quantity' => 1,
                'image_url' => $product->image_url,
            ]);
        }

        // อัพเดท session cart
        $exists = false;
        foreach ($sessionCart as &$item) {
            // ใช้ == แทน ===
            if ($item['id'] == $id) {
                $item['quantity'] = (int)$item['quantity'] + 1;
                $exists = true;
                break;
            }
        }

        if (!$exists) {
            // คำนวณราคาหลังส่วนลด
            $discountPercent = $product->discount ? $product->discount->discount_percent : 0;
            $finalPrice = $product->price * (1 - $discountPercent / 100);
            
            // จัดการ image_url ให้เป็น absolute path
            $imageUrl = $product->image_url;
            if ($imageUrl && !str_starts_with($imageUrl, '/') && !str_starts_with($imageUrl, 'http')) {
                $imageUrl = '/' . $imageUrl;
            }
            
            $sessionCart[] = [
                'id' => $product->id,
                'title' => $product->name,
                'price' => round($finalPrice, 2),
                'original_price' => round($product->original_price ?? $product->price, 2),
                'image_url' => $imageUrl,
                'discount' => $discountPercent,
                'quantity' => 1,
            ];
        }

        session()->put('cart', $sessionCart);
        return redirect()->back()->with('success', 'Added to cart!');
    }

    public function increaseQuantity($id)
    {
        $user = Auth::user();
        $product = Product::find($id);

        if (!$product) {
            return response()->json(['success' => false, 'message' => 'Product not found'], 404);
        }

        // เช็ค quantity ปัจจุบันใน session
        $sessionCart = session()->get('cart', []);
        $currentQuantity = 0;
        
        foreach ($sessionCart as $item) {
            if ($item['id'] == $id) {
                $currentQuantity = (int)$item['quantity'];
                break;
            }
        }
        
        // เช็คว่า quantity + 1 เกิน stock หรือไม่
        if (($currentQuantity + 1) > $product->stock) {
            return response()->json([
                'success' => false, 
                'message' => 'Not enough stock. Only ' . $product->stock . ' available.'
            ], 400);
        }

        $cart = Cart::where('user_id', $user->id)->first();
        
        if ($cart) {
            $cartItem = CartItem::where('cart_id', $cart->id)
                ->where('product_id', $id)
                ->first();

            if ($cartItem) {
                $cartItem->increment('quantity');
            }
        }

        // อัพเดท session cart
        foreach ($sessionCart as &$item) {
            if ($item['id'] == $id) {
                $item['quantity'] = (int)$item['quantity'] + 1;
                break;
            }
        }
        
        session()->put('cart', $sessionCart);

        return response()->json(['success' => true, 'cart' => array_values($sessionCart)]);
    }

    public function decreaseQuantity($id)
    {
        $user = Auth::user();
        $cart = Cart::where('user_id', $user->id)->first();

        if ($cart) {
            $cartItem = CartItem::where('cart_id', $cart->id)
                ->where('product_id', $id)
                ->first();

            if ($cartItem) {
                if ($cartItem->quantity > 1) {
                    $cartItem->decrement('quantity');
                } else {
                    $cartItem->delete();
                }
            }
        }

        $sessionCart = session()->get('cart', []);
        foreach ($sessionCart as $key => &$item) {
            if ($item['id'] == $id) {
                if ((int)$item['quantity'] > 1) {
                    $item['quantity'] = (int)$item['quantity'] - 1;
                } else {
                    unset($sessionCart[$key]);
                }
                break;
            }
        }
        
        $sessionCart = array_values($sessionCart);
        session()->put('cart', $sessionCart);

        return response()->json(['success' => true, 'cart' => $sessionCart]);
    }

    public function removeFromCart($id)
    {
        $user = Auth::user();
        $cart = Cart::where('user_id', $user->id)->first();

        if ($cart) {
            CartItem::where('cart_id', $cart->id)
                ->where('product_id', $id)
                ->delete();
        }

        $sessionCart = session()->get('cart', []);
        $sessionCart = array_filter($sessionCart, function ($item) use ($id) {
            return $item['id'] != $id;
        });
        
        $sessionCart = array_values($sessionCart);
        session()->put('cart', $sessionCart);

        return response()->json(['success' => true, 'cart' => $sessionCart]);
    }

    public function showCart()
    {
        $cart = session()->get('cart', []);
        return view('cart.index', compact('cart'));
    }

    public function checkCartStock()
    {
        $sessionCart = session()->get('cart', []);
        foreach ($sessionCart as $item) {
            $product = Product::find($item['id']);
            if ($product && $product->stock < (int)$item['quantity']) {
                return redirect()->back()->with('error', 'One or more products in your cart are out of stock.');
            }
        }

        return true;
    }

    public function checkout()
    {
        return view('checkout.index');
    }
}