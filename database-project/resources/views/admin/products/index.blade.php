<x-app-layout>
    <div class="max-w-7xl mx-auto p-6 bg-white dark:bg-gray-800 rounded-xl shadow-md space-y-6">
        {{-- Header --}}
        <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-4 border-b border-[#DBE2EF] pb-4">
            <div>
                <h1 class="text-3xl font-semibold text-[#112D4E] dark:text-[#DBE2EF] flex items-center gap-2">
                    🎮 Manage Products
                </h1>
                <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                    Total: {{ $products->total() }} products
                </p>
            </div>
            <div class="flex gap-2">
                <a href="{{ route('admin.dashboard') }}"
                    class="text-sm text-[#3F72AF] hover:text-[#112D4E] font-semibold transition px-3 py-2 border border-[#3F72AF] rounded">
                    ← Back
                </a>
                <a href="{{ route('admin.products.export') }}" 
                    class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded-lg font-semibold shadow-md transition">
                    📥 Export CSV
                </a>
                <button
                    x-data
                    @click="$dispatch('open-modal', 'add-product')"
                    class="bg-[#3F72AF] hover:bg-[#112D4E] text-white px-4 py-2 rounded-lg font-semibold shadow-md transition">
                    + Add Product
                </button>
            </div>
        </div>

        {{-- Success/Error Messages --}}
        @if (session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-md shadow flex items-center justify-between">
                <span>{{ session('success') }}</span>
                <button onclick="this.parentElement.remove()" class="text-green-700 hover:text-green-900 font-bold">×</button>
            </div>
        @endif

        @if (session('error'))
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-md shadow flex items-center justify-between">
                <span>{{ session('error') }}</span>
                <button onclick="this.parentElement.remove()" class="text-red-700 hover:text-red-900 font-bold">×</button>
            </div>
        @endif

        {{-- Filters --}}
        <form method="GET" class="bg-[#F9F7F7] dark:bg-gray-900 p-4 rounded-lg">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-[#112D4E] dark:text-gray-300 mb-1">Search</label>
                    <input type="text" name="search" value="{{ request('search') }}" 
                        placeholder="Name, platform, description..."
                        class="w-full border border-[#DBE2EF] rounded-md px-3 py-2 text-sm dark:bg-gray-800 dark:border-gray-600 dark:text-white">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-[#112D4E] dark:text-gray-300 mb-1">Platform</label>
                    <select name="platform" class="w-full border border-[#DBE2EF] rounded-md px-3 py-2 text-sm dark:bg-gray-800 dark:border-gray-600 dark:text-white">
                        <option value="">All Platforms</option>
                        @foreach($platforms as $platform)
                            <option value="{{ $platform }}" {{ request('platform') === $platform ? 'selected' : '' }}>
                                {{ $platform }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-[#112D4E] dark:text-gray-300 mb-1">Stock Status</label>
                    <select name="stock_status" class="w-full border border-[#DBE2EF] rounded-md px-3 py-2 text-sm dark:bg-gray-800 dark:border-gray-600 dark:text-white">
                        <option value="">All</option>
                        <option value="in_stock" {{ request('stock_status') === 'in_stock' ? 'selected' : '' }}>In Stock</option>
                        <option value="low_stock" {{ request('stock_status') === 'low_stock' ? 'selected' : '' }}>Low Stock (≤5)</option>
                        <option value="out_of_stock" {{ request('stock_status') === 'out_of_stock' ? 'selected' : '' }}>Out of Stock</option>
                    </select>
                </div>

                <div class="flex items-end gap-2">
                    <button type="submit" class="flex-1 bg-[#3F72AF] hover:bg-[#112D4E] text-white px-4 py-2 rounded-md font-semibold transition">
                        🔍 Filter
                    </button>
                    <a href="{{ route('admin.products.index') }}" class="bg-gray-400 hover:bg-gray-500 text-white px-4 py-2 rounded-md font-semibold transition">
                        Clear
                    </a>
                </div>
            </div>
        </form>

        {{-- Bulk Actions --}}
        <div x-data="{ selectedProducts: [], showBulkActions: false }" 
             @products-selected.window="selectedProducts = $event.detail; showBulkActions = selectedProducts.length > 0">
            
            <div x-show="showBulkActions" x-cloak class="bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 p-4 rounded-lg flex items-center justify-between">
                <span class="text-sm font-semibold text-blue-700 dark:text-blue-300">
                    <span x-text="selectedProducts.length"></span> product(s) selected
                </span>
                <form method="POST" action="{{ route('admin.products.bulk-destroy') }}" 
                      onsubmit="return confirm('Delete selected products?')" class="inline">
                    @csrf
                    @method('DELETE')
                    <input type="hidden" name="product_ids" :value="JSON.stringify(selectedProducts)">
                    <button type="submit" class="bg-red-500 hover:bg-red-600 text-white text-sm font-semibold px-4 py-2 rounded-md">
                        🗑️ Delete Selected
                    </button>
                </form>
            </div>
        </div>

        {{-- Table --}}
        <div class="overflow-x-auto">
            <table class="min-w-full border border-[#DBE2EF] dark:border-gray-700 rounded-lg overflow-hidden">
                <thead class="bg-[#DBE2EF] dark:bg-gray-900">
                    <tr>
                        <th class="px-4 py-3 text-center">
                            <input type="checkbox" id="select-all" 
                                class="rounded border-gray-300 text-[#3F72AF] focus:ring-[#3F72AF]">
                        </th>
                        <th class="px-4 py-3 text-left text-sm font-semibold text-[#112D4E] dark:text-gray-300 uppercase">ID</th>
                        <th class="px-4 py-3 text-left text-sm font-semibold text-[#112D4E] dark:text-gray-300 uppercase">Name</th>
                        <th class="px-4 py-3 text-left text-sm font-semibold text-[#112D4E] dark:text-gray-300 uppercase">Platform</th>
                        <th class="px-4 py-3 text-left text-sm font-semibold text-[#112D4E] dark:text-gray-300 uppercase">Price</th>
                        <th class="px-4 py-3 text-left text-sm font-semibold text-[#112D4E] dark:text-gray-300 uppercase">Stock</th>
                        <th class="px-4 py-3 text-left text-sm font-semibold text-[#112D4E] dark:text-gray-300 uppercase">Keys</th>
                        <th class="px-4 py-3 text-center text-sm font-semibold text-[#112D4E] dark:text-gray-300 uppercase">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white dark:bg-gray-800 divide-y divide-[#DBE2EF] dark:divide-gray-700">
                    @forelse ($products as $product)
                        <tr class="hover:bg-[#F9F7F7] dark:hover:bg-gray-700 transition">
                            <td class="px-4 py-3 text-center">
                                <input type="checkbox" class="product-checkbox rounded border-gray-300 text-[#3F72AF] focus:ring-[#3F72AF]" 
                                    value="{{ $product->id }}">
                            </td>
                            <td class="px-4 py-3 text-sm text-gray-700 dark:text-gray-300 font-medium">{{ $product->id }}</td>
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-3">
                                    @if($product->image_url)
                                        <img src="{{ asset($product->image_url) }}" alt="{{ $product->name }}" class="w-10 h-10 rounded object-cover" onerror="this.style.display='none'">
                                    @else
                                        <div class="w-10 h-10 bg-gray-200 dark:bg-gray-700 rounded flex items-center justify-center">
                                            <span class="text-xs text-gray-500">🎮</span>
                                        </div>
                                    @endif
                                    <div>
                                        <p class="text-sm font-semibold text-gray-700 dark:text-gray-300">{{ $product->name }}</p>
                                        @if($product->discount)
                                            <span class="text-xs bg-red-100 text-red-600 px-2 py-0.5 rounded">
                                                -{{ $product->discount->discount_percent }}% OFF
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-3 text-sm text-gray-700 dark:text-gray-300">
                                {{ $product->platform ?? '-' }}
                            </td>
                            <td class="px-4 py-3 text-sm text-gray-700 dark:text-gray-300 font-semibold">
                                ฿{{ number_format($product->price, 2) }}
                            </td>
                            <td class="px-4 py-3 text-sm">
                                @if ($product->stock > 5)
                                    <span class="px-2.5 py-1 text-green-800 bg-green-100 dark:bg-green-700/30 dark:text-green-300 rounded-full text-xs font-semibold">
                                        {{ $product->stock }}
                                    </span>
                                @elseif ($product->stock > 0)
                                    <span class="px-2.5 py-1 text-yellow-800 bg-yellow-100 dark:bg-yellow-700/30 dark:text-yellow-300 rounded-full text-xs font-semibold">
                                        {{ $product->stock }} Low
                                    </span>
                                @else
                                    <span class="px-2.5 py-1 text-red-800 bg-red-100 dark:bg-red-700/30 dark:text-red-300 rounded-full text-xs font-semibold">
                                        Out of Stock
                                    </span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-sm">
                                @if($product->productKeys()->count() > 0)
                                    @php
                                        $availableKeys = $product->productKeys()->where('is_used', false)->count();
                                        $totalKeys = $product->productKeys()->count();
                                    @endphp
                                    <span class="px-2.5 py-1 text-blue-800 bg-blue-100 dark:bg-blue-700/30 dark:text-blue-300 rounded-full text-xs font-semibold">
                                        {{ $availableKeys }}/{{ $totalKeys }} keys
                                    </span>
                                @else
                                    <span class="px-2.5 py-1 text-gray-600 bg-gray-100 dark:bg-gray-700/30 dark:text-gray-400 rounded-full text-xs font-semibold">
                                        No keys
                                    </span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-center">
                                <div class="flex items-center justify-center gap-1 flex-wrap">
                                    <a href="{{ route('admin.product-keys.index', $product->id) }}"
                                        class="bg-purple-500 hover:bg-purple-600 text-white text-xs font-semibold px-2.5 py-1.5 rounded-md inline-block"
                                        title="Manage Keys">
                                        🔑 Keys
                                    </a>
                                    
                                    <a href="{{ route('admin.products.edit', $product->id) }}"
                                        class="bg-blue-500 hover:bg-blue-600 text-white text-xs font-semibold px-2.5 py-1.5 rounded-md inline-block"
                                        title="Edit">
                                        ✏️ Edit
                                    </a>
                                    
                                    <form action="{{ route('admin.products.destroy', $product->id) }}" method="POST" class="inline"
                                        onsubmit="return confirm('Delete {{ $product->name }}? This cannot be undone!')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            class="bg-red-500 hover:bg-red-600 text-white text-xs font-semibold px-2.5 py-1.5 rounded-md"
                                            title="Delete">
                                            🗑️ Delete
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-8">
                                <div class="text-gray-500 dark:text-gray-400">
                                    <p class="text-lg mb-2">📦 No products found</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if($products->hasPages())
            <div class="mt-4">
                {{ $products->links() }}
            </div>
        @endif>
    </div>

    {{-- Modal: Add Product --}}
    <x-modal name="add-product" focusable>
        <div class="p-6 bg-white dark:bg-gray-800 rounded-xl w-full max-w-2xl mx-auto max-h-[90vh] overflow-y-auto">
            <h2 class="text-xl font-semibold text-[#112D4E] dark:text-[#DBE2EF] mb-4">
                ➕ Add New Product
            </h2>
            
            {{-- ⚠️ สำคัญ: ต้องมี enctype="multipart/form-data" --}}
            <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-[#112D4E] dark:text-[#DBE2EF] mb-1">
                            Product Name *
                        </label>
                        <input type="text" name="name" required
                            class="w-full border border-[#DBE2EF] rounded-md px-3 py-2 text-[#112D4E] dark:bg-gray-700 dark:text-white dark:border-gray-600 @error('name') border-red-500 @enderror"
                            placeholder="e.g., Cyberpunk 2077" value="{{ old('name') }}">
                        @error('name') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                    </div>

                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-[#112D4E] dark:text-[#DBE2EF] mb-1">
                            Description
                        </label>
                        <textarea name="description" rows="3"
                            class="w-full border border-[#DBE2EF] rounded-md px-3 py-2 text-[#112D4E] dark:bg-gray-700 dark:text-white dark:border-gray-600"
                            placeholder="Product description...">{{ old('description') }}</textarea>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-[#112D4E] dark:text-[#DBE2EF] mb-1">
                            Platform
                        </label>
                        <input type="text" name="platform" list="platform-list"
                            class="w-full border border-[#DBE2EF] rounded-md px-3 py-2 text-[#112D4E] dark:bg-gray-700 dark:text-white dark:border-gray-600"
                            placeholder="Steam, Epic, PSN..." value="{{ old('platform') }}">
                        <datalist id="platform-list">
                            <option value="Steam">
                            <option value="Epic Games">
                            <option value="Origin">
                            <option value="PlayStation">
                            <option value="Xbox">
                        </datalist>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-[#112D4E] dark:text-[#DBE2EF] mb-1">
                            Price (฿) *
                        </label>
                        <input type="number" name="price" step="0.01" min="0" required
                            class="w-full border border-[#DBE2EF] rounded-md px-3 py-2 text-[#112D4E] dark:bg-gray-700 dark:text-white dark:border-gray-600 @error('price') border-red-500 @enderror"
                            placeholder="0.00" value="{{ old('price') }}">
                        @error('price') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-[#112D4E] dark:text-[#DBE2EF] mb-1">
                            Discount
                        </label>
                        <select name="discount_id" 
                            class="w-full border border-[#DBE2EF] rounded-md px-3 py-2 text-[#112D4E] dark:bg-gray-700 dark:text-white dark:border-gray-600">
                            <option value="">No Discount</option>
                            @foreach($discounts as $discount)
                                <option value="{{ $discount->id }}" {{ old('discount_id') == $discount->id ? 'selected' : '' }}>
                                    {{ $discount->discount_percent }}% Off
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- 🎨 Product Image Section --}}
                    <div class="md:col-span-2 border-t border-[#DBE2EF] dark:border-gray-700 pt-4">
                        <label class="block text-sm font-medium text-[#112D4E] dark:text-[#DBE2EF] mb-2">
                            🖼️ Product Image
                        </label>
                        
                        {{-- Option 1: Upload File --}}
                        <div class="mb-3">
                            <label class="block text-xs text-gray-600 dark:text-gray-400 mb-1">
                                📤 Upload Image File (Max: 5MB)
                            </label>
                            <input type="file" 
                                name="image_file" 
                                id="image_file_upload"
                                accept="image/jpeg,image/jpg,image/png,image/gif,image/webp"
                                class="block w-full text-sm text-gray-900 border border-[#DBE2EF] rounded-lg cursor-pointer bg-gray-50 dark:text-gray-400 focus:outline-none dark:bg-gray-700 dark:border-gray-600 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-[#3F72AF] file:text-white hover:file:bg-[#112D4E] transition"
                                onchange="previewImageAdd(event)">
                            @error('image_file')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        
                        <div class="text-center text-sm text-gray-500 dark:text-gray-400 my-2">OR</div>
                        
                        {{-- Option 2: Image URL --}}
                        <div>
                            <label class="block text-xs text-gray-600 dark:text-gray-400 mb-1">
                                🔗 Image URL
                            </label>
                            <input type="url" 
                                name="image_url" 
                                placeholder="https://example.com/image.jpg"
                                class="w-full border border-[#DBE2EF] rounded-md px-3 py-2 text-sm text-[#112D4E] dark:bg-gray-700 dark:text-white dark:border-gray-600"
                                value="{{ old('image_url') }}">
                            @error('image_url')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        
                        {{-- Image Preview --}}
                        <div id="imagePreviewAdd" class="mt-3 hidden">
                            <p class="text-xs text-gray-600 dark:text-gray-400 mb-1">Preview:</p>
                            <img id="previewAdd" src="" alt="Preview" class="w-32 h-32 object-cover rounded-lg border-2 border-[#DBE2EF] shadow-md">
                        </div>
                    </div>

                    <div class="md:col-span-2 border-t border-[#DBE2EF] dark:border-gray-700 pt-4">
                        <label class="block text-sm font-medium text-[#112D4E] dark:text-[#DBE2EF] mb-1">
                            🤖 Auto Generate Product Keys (Optional)
                        </label>
                        <p class="text-xs text-gray-500 dark:text-gray-400 mb-2">
                            Leave empty to add keys manually later, or enter a number to generate keys automatically
                        </p>
                        <input type="number" name="generate_keys" min="0" max="1000" 
                            class="w-full border border-[#DBE2EF] rounded-md px-3 py-2 text-[#112D4E] dark:bg-gray-700 dark:text-white dark:border-gray-600"
                            placeholder="e.g., 50" value="{{ old('generate_keys') }}">
                        <p class="text-xs text-gray-400 dark:text-gray-500 mt-1">
                            💡 System will auto-generate unique key codes and set stock automatically
                        </p>
                    </div>
                </div>

                <div class="mt-6 flex justify-end gap-3 border-t border-[#DBE2EF] dark:border-gray-700 pt-4">
                    <button type="button" x-on:click="$dispatch('close')"
                        class="border border-[#3F72AF] text-[#3F72AF] hover:bg-[#3F72AF] hover:text-white transition px-4 py-2 rounded-md font-semibold">
                        Cancel
                    </button>
                    <button type="submit"
                        class="bg-[#3F72AF] hover:bg-[#112D4E] text-white font-semibold px-5 py-2 rounded-lg shadow-md transition">
                        💾 Save Product
                    </button>
                </div>
            </form>
        </div>
    </x-modal>

    {{-- JavaScript for Image Preview --}}
    @push('scripts')
    <script>
    function previewImageAdd(event) {
        const file = event.target.files[0];
        const preview = document.getElementById('previewAdd');
        const previewContainer = document.getElementById('imagePreviewAdd');
        
        if (file) {
            // Check file size (5MB = 5242880 bytes)
            if (file.size > 5242880) {
                alert('File size must be less than 5MB!');
                event.target.value = '';
                previewContainer.classList.add('hidden');
                return;
            }
            
            const reader = new FileReader();
            reader.onload = function(e) {
                preview.src = e.target.result;
                previewContainer.classList.remove('hidden');
            }
            reader.readAsDataURL(file);
        } else {
            previewContainer.classList.add('hidden');
        }
    }
    </script>
    @endpush
</x-app-layout>