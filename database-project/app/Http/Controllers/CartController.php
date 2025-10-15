<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CartController extends Controller
{
    public function addToCart(Request $request, $id)
    {
        $games = [
            1 => ['title' => 'Elden Ring', 'price' => 1599],
            2 => ['title' => 'Cyberpunk 2077', 'price' => 1399],
            3 => ['title' => 'Baldur’s Gate 3', 'price' => 1799],
            4 => ['title' => 'God of War Ragnarök', 'price' => 1690],
            5 => ['title' => 'Red Dead Redemption 2', 'price' => 1590],
            6 => ['title' => 'Hogwarts Legacy', 'price' => 1890],
        ];

        $cart = session()->get('cart', []);

        if (isset($games[$id])) {
            $item = $games[$id];
            if (isset($cart[$id])) {
                $cart[$id]['quantity']++;
            } else {
                $cart[$id] = [
                    'id' => $id,
                    'title' => $item['title'],
                    'price' => $item['price'],
                    'quantity' => 1
                ];
            }
        }

        session()->put('cart', $cart);
        return redirect()->back();
    }

    public function increaseQuantity($id)
    {
        $cart = session()->get('cart', []);
        if (isset($cart[$id])) {
            $cart[$id]['quantity']++;
            session()->put('cart', $cart);
        }
        return redirect()->back();
    }

    public function decreaseQuantity($id)
    {
        $cart = session()->get('cart', []);
        if (isset($cart[$id])) {
            $cart[$id]['quantity']--;
            if ($cart[$id]['quantity'] <= 0) {
                unset($cart[$id]);
            }
            session()->put('cart', $cart);
        }
        return redirect()->back();
    }

    public function removeFromCart($id)
    {
        $cart = session()->get('cart', []);
        if (isset($cart[$id])) {
            unset($cart[$id]);
            session()->put('cart', $cart);
        }
        return redirect()->back();
    }

    public function showCart()
    {
        $cart = session()->get('cart', []);
        return view('cart.index', compact('cart'));
    }
}
