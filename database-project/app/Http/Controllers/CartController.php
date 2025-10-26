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
        
        $cart = Cart::firstOrCreate(['user_id' => $user->id]);

        $cartItem = CartItem::where('cart_id', $cart->id)
            ->where('product_id', $id)
            ->first();

        if ($cartItem) {
            if ($cartItem->quantity < $product->stock) {
                $cartItem->increment('quantity');
            } else {
                return redirect()->back()->with('error', 'Not enough stock for this product.');
            }
        } else {
            CartItem::create([
                'cart_id' => $cart->id,
                'product_id' => $product->id,
                'quantity' => 1,
                'image_url' => $product->image_url,
            ]);
        }

        $sessionCart = session()->get('cart', []);
        
        $exists = false;
        foreach ($sessionCart as &$item) {
            if ($item['id'] == $product->id) {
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

        $cart = Cart::where('user_id', $user->id)->first();
        
        if ($cart) {
            $cartItem = CartItem::where('cart_id', $cart->id)
                ->where('product_id', $id)
                ->first();

            if ($cartItem && $cartItem->quantity < $product->stock) {
                $cartItem->increment('quantity');
            }
        }

        $sessionCart = session()->get('cart', []);
        foreach ($sessionCart as &$item) {
            if ($item['id'] == $id && (int)$item['quantity'] < $product->stock) {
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