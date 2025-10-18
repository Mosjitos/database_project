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

        if ($product->stock < 1) {
            return redirect()->back()->with('error', 'Product is out of stock.');
        }

        $user = Auth::user();
        
        // ดึง Cart ของ user
        $cart = Cart::firstOrCreate(['user_id' => $user->id]);

        // ตรวจสอบว่าสินค้านี้มีใน cart แล้วหรือไม่
        $cartItem = CartItem::where('cart_id', $cart->id)
            ->where('product_id', $id)
            ->first();

        if ($cartItem) {
            // ถ้ามีแล้ว เพิ่มจำนวน
            if ($cartItem->quantity < $product->stock) {
                $cartItem->increment('quantity');
            } else {
                return redirect()->back()->with('error', 'Not enough stock for this product.');
            }
        } else {
            // ถ้าไม่มี สร้างใหม่
            CartItem::create([
                'cart_id' => $cart->id,
                'product_id' => $product->id,
                'quantity' => 1,
            ]);
        }

        // เก็บใน session ด้วย (สำหรับแสดง sidebar)
        $sessionCart = session()->get('cart', []);
        
        $exists = false;
        foreach ($sessionCart as &$item) {
            if ($item['id'] == $product->id) {
                $item['quantity']++;
                $exists = true;
                break;
            }
        }

        if (!$exists) {
            $sessionCart[] = [
                'id' => $product->id,
                'title' => $product->name,
                'price' => $product->price,
                'image_url' => $product->image_url,
                'original_price' => $product->original_price ?? null,
                'discount' => $product->discount ?? null,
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
            return response()->json(['success' => false], 404);
        }

        $cart = Cart::where('user_id', $user->id)->first();
        
        if ($cart) {
            $cartItem = CartItem::where('cart_id', $cart->id)
                ->where('product_id', $id)
                ->first();

            if ($cartItem && $cartItem->quantity < $product->stock) {
                $cartItem->increment('quantity');
            }
        }

        // เพิ่มใน session ด้วย
        $sessionCart = session()->get('cart', []);
        foreach ($sessionCart as &$item) {
            if ($item['id'] == $id && $item['quantity'] < $product->stock) {
                $item['quantity']++;
                break;
            }
        }
        session()->put('cart', $sessionCart);

        return response()->json(['success' => true, 'cart' => $sessionCart]);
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

        // ลดใน session ด้วย
        $sessionCart = session()->get('cart', []);
        foreach ($sessionCart as $key => &$item) {
            if ($item['id'] == $id) {
                if ($item['quantity'] > 1) {
                    $item['quantity']--;
                } else {
                    unset($sessionCart[$key]);
                }
                break;
            }
        }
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

        // ลบจาก session ด้วย
        $sessionCart = session()->get('cart', []);
        $sessionCart = array_filter($sessionCart, function ($item) use ($id) {
            return $item['id'] != $id;
        });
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
            if ($product && $product->stock < $item['quantity']) {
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