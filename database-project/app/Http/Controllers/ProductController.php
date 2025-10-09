<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class ProductController extends Controller
{
    public function search(Request $request)
    {
        $query = $request->input('q');

        // ถ้าไม่ได้พิมพ์อะไรเลย → redirect กลับ
        if (!$query) {
            return redirect()->back();
        }

        // ค้นหาชื่อเกม (products.name)
        $products = Product::where('name', 'LIKE', '%' . $query . '%')
            ->orWhere('description', 'LIKE', '%' . $query . '%')
            ->get();

        return view('products.search-results', compact('products', 'query'));
    }
}
