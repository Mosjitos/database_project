<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProductKey;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductKeyController extends Controller
{
    public function index(Request $request, $productId)
    {
        $product = Product::findOrFail($productId);
        $query = ProductKey::where('product_id', $productId);

        if ($request->filled('search')) {
            $query->where('key_code', 'like', "%{$request->search}%");
        }

        if ($request->filled('status')) {
            if ($request->status === 'available') {
                $query->where('is_used', false);
            } elseif ($request->status === 'used') {
                $query->where('is_used', true);
            }
        }

        $keys = $query->orderBy('id', 'desc')->paginate(30);
        
        $stats = [
            'total' => ProductKey::where('product_id', $productId)->count(),
            'available' => ProductKey::where('product_id', $productId)->where('is_used', false)->count(),
            'used' => ProductKey::where('product_id', $productId)->where('is_used', true)->count(),
        ];
        
        return view('admin.products.product-keys', compact('product', 'keys', 'stats'));
    }

    /**
     * Generate unique product key codes
     */
    public function generateKeys(Request $request, $productId)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1|max:1000',
        ]);

        $product = Product::findOrFail($productId);
        $quantity = $request->quantity;
        $added = 0;

        for ($i = 0; $i < $quantity; $i++) {
            $keyCode = $this->generateUniqueKey();
            
            // Make sure it's unique
            while (ProductKey::where('key_code', $keyCode)->exists()) {
                $keyCode = $this->generateUniqueKey();
            }
            
            ProductKey::create([
                'product_id' => $productId,
                'key_code' => $keyCode,
                'is_used' => false,
            ]);
            $added++;
        }
        
        // Update product stock
        $product->stock = ProductKey::where('product_id', $productId)
            ->where('is_used', false)
            ->count();
        $product->save();

        return back()->with('success', "{$added} keys generated successfully!");
    }

    /**
     * Generate a unique key code format: XXXX-XXXX-XXXX-XXXX
     */
    private function generateUniqueKey()
    {
        $characters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
        $parts = [];
        
        for ($i = 0; $i < 4; $i++) {
            $part = '';
            for ($j = 0; $j < 4; $j++) {
                $part .= $characters[rand(0, strlen($characters) - 1)];
            }
            $parts[] = $part;
        }
        
        return implode('-', $parts);
    }

    public function store(Request $request, $productId)
    {
        $request->validate([
            'key_codes' => 'required|string',
        ]);

        $product = Product::findOrFail($productId);
        $codes = array_filter(
            array_map('trim', explode("\n", $request->key_codes))
        );

        $added = 0;
        $duplicates = 0;
        $invalid = 0;

        foreach ($codes as $code) {
            if (empty($code)) {
                continue;
            }
            
            if (strlen($code) < 5) {
                $invalid++;
                continue;
            }
            
            if (ProductKey::where('key_code', $code)->exists()) {
                $duplicates++;
                continue;
            }
            
            ProductKey::create([
                'product_id' => $productId,
                'key_code' => $code,
                'is_used' => false,
            ]);
            $added++;
        }
        
        $product->stock = ProductKey::where('product_id', $productId)
            ->where('is_used', false)
            ->count();
        $product->save();

        $message = "{$added} keys added successfully!";
        if ($duplicates > 0) $message .= " {$duplicates} duplicates skipped.";
        if ($invalid > 0) $message .= " {$invalid} invalid keys skipped.";

        return back()->with('success', $message);
    }

    public function destroy($id)
    {
        $key = ProductKey::findOrFail($id);
        $productId = $key->product_id;
        $product = Product::find($productId);

        if ($key->is_used) {
            return back()->with('error', 'Cannot delete used key! Once used, it cannot be deleted or reused.');
        }

        $key->delete();

        if ($product) {
            $product->stock = ProductKey::where('product_id', $productId)
                ->where('is_used', false)
                ->count();
            $product->save();
        }

        return back()->with('success', 'Key deleted successfully!');
    }

    public function export($productId)
    {
        $product = Product::findOrFail($productId);
        $keys = ProductKey::where('product_id', $productId)
            ->where('is_used', false)
            ->orderBy('id', 'asc')
            ->get();

        $csv = "Game: {$product->name}\n";
        $csv .= "Platform: {$product->platform}\n";
        $csv .= "Generated: " . now()->format('Y-m-d H:i:s') . "\n";
        $csv .= "Available Keys: " . $keys->count() . "\n\n";
        $csv .= "Key Code\n";

        foreach ($keys as $key) {
            $csv .= "{$key->key_code}\n";
        }

        return response($csv, 200, [
            'Content-Type' => 'text/csv; charset=utf-8',
            'Content-Disposition' => "attachment; filename=\"{$product->name}_keys_" . now()->format('Y-m-d') . ".csv\"",
        ]);
    }
}