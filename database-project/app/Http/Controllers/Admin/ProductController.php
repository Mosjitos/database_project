<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductKey;
use App\Models\Discount;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with(['discount', 'productKeys']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('platform', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($request->filled('platform')) {
            $query->where('platform', $request->platform);
        }

        if ($request->filled('stock_status')) {
            if ($request->stock_status === 'in_stock') {
                $query->where('stock', '>', 0);
            } elseif ($request->stock_status === 'out_of_stock') {
                $query->where('stock', '<=', 0);
            } elseif ($request->stock_status === 'low_stock') {
                $query->where('stock', '>', 0)->where('stock', '<=', 5);
            }
        }

        $sortBy = $request->get('sort_by', 'id');
        $sortOrder = $request->get('sort_order', 'desc');
        $query->orderBy($sortBy, $sortOrder);

        $products = $query->paginate(20);
        $platforms = Product::distinct()->pluck('platform')->filter();
        $discounts = Discount::all();
        
        return view('admin.products.index', compact('products', 'platforms', 'discounts'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'platform' => 'nullable|string|max:255',
            'image_url' => 'nullable|url',
            'image_file' => 'nullable|image|mimes:jpeg,jpg,png,gif,webp|max:5120',
            'stock' => 'nullable|integer|min:0',
            'discount_id' => 'nullable|exists:discount,id',
            'generate_keys' => 'nullable|integer|min:0|max:1000',
        ]);

        try {
            DB::beginTransaction();

            // Handle image upload
            $imageUrl = $request->image_url;
            if ($request->hasFile('image_file')) {
                $file = $request->file('image_file');
                $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                $file->move(public_path('img'), $filename);
                $imageUrl = 'img/' . $filename;
            }

            $product = Product::create([
                'name' => $request->name,
                'description' => $request->description,
                'price' => $request->price,
                'platform' => $request->platform,
                'image_url' => $imageUrl,
                'stock' => $request->stock ?? 0,
                'discount_id' => $request->discount_id,
            ]);

            // Generate keys if quantity specified
            if ($request->filled('generate_keys') && $request->generate_keys > 0) {
                $quantity = $request->generate_keys;
                
                for ($i = 0; $i < $quantity; $i++) {
                    $keyCode = $this->generateUniqueKey();
                    
                    while (ProductKey::where('key_code', $keyCode)->exists()) {
                        $keyCode = $this->generateUniqueKey();
                    }
                    
                    ProductKey::create([
                        'product_id' => $product->id,
                        'key_code' => $keyCode,
                        'is_used' => false,
                    ]);
                }
                
                // Update stock with generated keys
                $product->stock = ProductKey::where('product_id', $product->id)
                    ->where('is_used', false)
                    ->count();
                $product->save();
                
                $message = "Product '{$product->name}' added successfully with {$quantity} keys generated!";
            } else {
                $message = "Product '{$product->name}' added successfully!";
            }

            DB::commit();
            return back()->with('success', $message);
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Failed to add product: ' . $e->getMessage());
        }
    }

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

    public function edit($id)
    {
        $product = Product::with('productKeys')->findOrFail($id);
        $discounts = Discount::all();
        
        $totalKeys = $product->productKeys()->count();
        $usedKeys = $product->productKeys()->where('is_used', true)->count();
        $availableKeys = $totalKeys - $usedKeys;
        
        return view('admin.products.edit', compact('product', 'discounts', 'totalKeys', 'usedKeys', 'availableKeys'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'platform' => 'nullable|string|max:255',
            'image_url' => 'nullable|url',
            'image_file' => 'nullable|image|mimes:jpeg,jpg,png,gif,webp|max:5120',
            'stock' => 'nullable|integer|min:0',
            'discount_id' => 'nullable|exists:discount,id',
        ]);

        try {
            $product = Product::findOrFail($id);
            
            // Handle image upload
            $imageUrl = $request->image_url;
            if ($request->hasFile('image_file')) {
                // Delete old image if exists and is local
                if ($product->image_url && strpos($product->image_url, asset('img/')) !== false) {
                    $oldImagePath = public_path('img/' . basename($product->image_url));
                    if (file_exists($oldImagePath)) {
                        unlink($oldImagePath);
                    }
                }
                
                // Upload new image
                $file = $request->file('image_file');
                $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                $file->move(public_path('img'), $filename);
                $imageUrl = asset('img/' . $filename);
            }
            
            $product->update([
                'name' => $request->name,
                'description' => $request->description,
                'price' => $request->price,
                'platform' => $request->platform,
                'image_url' => $imageUrl,
                'stock' => $request->stock,
                'discount_id' => $request->discount_id,
            ]);

            return redirect()->route('admin.products.index')
                ->with('success', "Product '{$product->name}' updated successfully!");
        } catch (\Exception $e) {
            return back()->with('error', 'Failed to update product: ' . $e->getMessage());
        }
    }

    public function destroy($id)
    {
        try {
            $product = Product::findOrFail($id);
            $productName = $product->name;

            if ($product->orderItems()->count() > 0) {
                return back()->with('error', "Cannot delete '{$productName}' because it has existing orders!");
            }

            // Delete image file if exists and is local
            if ($product->image_url && strpos($product->image_url, asset('img/')) !== false) {
                $imagePath = public_path('img/' . basename($product->image_url));
                if (file_exists($imagePath)) {
                    unlink($imagePath);
                }
            }

            $usedKeysCount = $product->productKeys()->where('is_used', true)->count();
            $product->productKeys()->where('is_used', false)->delete();
            $product->cartItems()->delete();
            $product->delete();

            $message = "Product '{$productName}' deleted successfully!";
            if ($usedKeysCount > 0) {
                $message .= " ($usedKeysCount used keys kept for records)";
            }

            return back()->with('success', $message);
        } catch (\Exception $e) {
            return back()->with('error', 'Failed to delete product: ' . $e->getMessage());
        }
    }

    public function bulkDestroy(Request $request)
    {
        $request->validate([
            'product_ids' => 'required|array',
            'product_ids.*' => 'exists:products,id',
        ]);

        try {
            DB::beginTransaction();

            $deletedCount = 0;
            $skippedCount = 0;
            $totalUsedKeys = 0;

            foreach ($request->product_ids as $productId) {
                $product = Product::find($productId);
                
                if ($product && $product->orderItems()->count() === 0) {
                    // Delete image
                    if ($product->image_url && strpos($product->image_url, asset('img/')) !== false) {
                        $imagePath = public_path('img/' . basename($product->image_url));
                        if (file_exists($imagePath)) {
                            unlink($imagePath);
                        }
                    }

                    $usedKeysCount = $product->productKeys()->where('is_used', true)->count();
                    $totalUsedKeys += $usedKeysCount;
                    
                    $product->productKeys()->where('is_used', false)->delete();
                    $product->cartItems()->delete();
                    $product->delete();
                    $deletedCount++;
                } else {
                    $skippedCount++;
                }
            }

            DB::commit();

            $message = "{$deletedCount} products deleted successfully!";
            if ($skippedCount > 0) {
                $message .= " {$skippedCount} products skipped (have existing orders).";
            }
            if ($totalUsedKeys > 0) {
                $message .= " {$totalUsedKeys} used keys kept for records.";
            }

            return back()->with('success', $message);
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Failed to delete products: ' . $e->getMessage());
        }
    }

    public function export()
    {
        $products = Product::with('discount')->get();

        $csv = "ID,Name,Platform,Price,Stock,Available Keys,Discount,Created At\n";

        foreach ($products as $product) {
            $availableKeys = $product->productKeys()->where('is_used', false)->count();
            $discount = $product->discount ? $product->discount->discount_percent . '%' : 'None';
            
            $csv .= implode(',', [
                $product->id,
                '"' . str_replace('"', '""', $product->name) . '"',
                $product->platform ?? '-',
                $product->price,
                $product->stock,
                $availableKeys,
                $discount,
                $product->created_at->format('Y-m-d H:i:s'),
            ]) . "\n";
        }

        return response($csv, 200, [
            'Content-Type' => 'text/csv; charset=utf-8',
            'Content-Disposition' => 'attachment; filename="products_' . now()->format('Y-m-d') . '.csv"',
        ]);
    }

    public function statistics()
    {
        $stats = [
            'total_products' => Product::count(),
            'in_stock' => Product::where('stock', '>', 0)->count(),
            'out_of_stock' => Product::where('stock', '<=', 0)->count(),
            'low_stock' => Product::where('stock', '>', 0)->where('stock', '<=', 5)->count(),
            'total_value' => Product::sum(DB::raw('price * stock')),
            'avg_price' => Product::avg('price'),
            'total_keys' => ProductKey::count(),
            'used_keys' => ProductKey::where('is_used', true)->count(),
        ];

        return response()->json($stats);
    }
}