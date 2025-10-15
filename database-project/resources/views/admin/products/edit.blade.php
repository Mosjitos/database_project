<x-app-layout>
    <div class="max-w-4xl mx-auto p-8 bg-white dark:bg-gray-800 rounded-xl shadow-md space-y-8">
        <!-- Header -->
        <div class="flex justify-between items-center border-b border-[#DBE2EF] pb-4">
            <h1 class="text-3xl font-bold text-[#112D4E] dark:text-[#DBE2EF]">
                ✏️ Edit Product
            </h1>
            <a href="{{ route('admin.products.index') }}"
                class="text-sm text-[#3F72AF] hover:text-[#112D4E] font-semibold transition">← Back</a>
        </div>

        <!-- Product Info Card -->
        <div class="bg-[#F9F7F7] dark:bg-gray-900 p-6 rounded-lg border border-[#DBE2EF] dark:border-gray-700">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Product Image -->
                <div class="flex flex-col items-center justify-center">
                    @if($product->image_url)
                        <img src="{{ $product->image_url }}" alt="{{ $product->name }}"
                            class="w-32 h-32 rounded-lg object-cover mb-4 shadow-md">
                    @else
                        <div class="w-32 h-32 bg-gray-200 dark:bg-gray-700 rounded-lg flex items-center justify-center mb-4">
                            <span class="text-4xl">🎮</span>
                        </div>
                    @endif
                    <p class="text-sm text-gray-500 dark:text-gray-400 text-center">
                        Product ID: <span class="font-mono text-gray-700 dark:text-gray-300">#{{ $product->id }}</span>
                    </p>
                </div>

                <!-- Quick Info -->
                <div class="col-span-2">
                    <h2 class="text-2xl font-bold text-[#112D4E] dark:text-[#DBE2EF] mb-4">{{ $product->name }}</h2>
                    
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <p class="text-xs text-gray-500 dark:text-gray-400 uppercase font-semibold">Platform</p>
                            <p class="text-lg text-gray-700 dark:text-gray-300">{{ $product->platform ?? '-' }}</p>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500 dark:text-gray-400 uppercase font-semibold">Price</p>
                            <p class="text-lg font-bold text-[#3F72AF]">${{ number_format($product->price, 2) }}</p>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500 dark:text-gray-400 uppercase font-semibold">Stock</p>
                            <p class="text-lg text-gray-700 dark:text-gray-300">{{ $product->stock }}</p>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500 dark:text-gray-400 uppercase font-semibold">Product Keys</p>
                            <p class="text-lg text-gray-700 dark:text-gray-300">{{ $availableKeys }}/{{ $totalKeys }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Edit Form -->
        <form action="{{ route('admin.products.update', $product->id) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')

            <!-- Basic Info -->
            <div class="bg-white dark:bg-gray-900 p-6 rounded-lg border border-[#DBE2EF] dark:border-gray-700 space-y-4">
                <h3 class="text-lg font-semibold text-[#112D4E] dark:text-[#DBE2EF] pb-2 border-b border-[#DBE2EF] dark:border-gray-700">
                    Basic Information
                </h3>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-[#112D4E] dark:text-[#DBE2EF] mb-2">
                            Product Name *
                        </label>
                        <input type="text" name="name" value="{{ $product->name }}" required
                            class="w-full border border-[#DBE2EF] rounded-md px-3 py-2 text-[#112D4E] dark:bg-gray-800 dark:text-white dark:border-gray-600 @error('name') border-red-500 @enderror"
                            placeholder="e.g., Cyberpunk 2077">
                        @error('name') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>

                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-[#112D4E] dark:text-[#DBE2EF] mb-2">
                            Description
                        </label>
                        <textarea name="description" rows="4"
                            class="w-full border border-[#DBE2EF] rounded-md px-3 py-2 text-[#112D4E] dark:bg-gray-800 dark:text-white dark:border-gray-600"
                            placeholder="Product description...">{{ $product->description }}</textarea>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-[#112D4E] dark:text-[#DBE2EF] mb-2">
                            Platform
                        </label>
                        <input type="text" name="platform" value="{{ $product->platform }}" list="platform-list"
                            class="w-full border border-[#DBE2EF] rounded-md px-3 py-2 text-[#112D4E] dark:bg-gray-800 dark:text-white dark:border-gray-600 @error('platform') border-red-500 @enderror"
                            placeholder="Steam, Epic, PSN...">
                        <datalist id="platform-list">
                            <option value="Steam">
                            <option value="Epic Games">
                            <option value="PlayStation">
                            <option value="Xbox">
                            <option value="Nintendo Switch">
                            <option value="GOG">
                            <option value="Origin">
                            <option value="Battle.net">
                        </datalist>
                        @error('platform') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-[#112D4E] dark:text-[#DBE2EF] mb-2">
                            Price ($) *
                        </label>
                        <input type="number" name="price" value="{{ $product->price }}" step="0.01" min="0" required
                            class="w-full border border-[#DBE2EF] rounded-md px-3 py-2 text-[#112D4E] dark:bg-gray-800 dark:text-white dark:border-gray-600 @error('price') border-red-500 @enderror"
                            placeholder="0.00">
                        @error('price') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>
                </div>
            </div>

            <!-- Stock & Discount -->
            <div class="bg-white dark:bg-gray-900 p-6 rounded-lg border border-[#DBE2EF] dark:border-gray-700 space-y-4">
                <h3 class="text-lg font-semibold text-[#112D4E] dark:text-[#DBE2EF] pb-2 border-b border-[#DBE2EF] dark:border-gray-700">
                    Stock & Pricing
                </h3>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-[#112D4E] dark:text-[#DBE2EF] mb-2">
                            Manual Stock
                        </label>
                        <input type="number" name="stock" value="{{ $product->stock }}" min="0"
                            class="w-full border border-[#DBE2EF] rounded-md px-3 py-2 text-[#112D4E] dark:bg-gray-800 dark:text-white dark:border-gray-600"
                            placeholder="0">
                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                            💡 Auto-synced with available product keys
                        </p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-[#112D4E] dark:text-[#DBE2EF] mb-2">
                            Discount (%)
                        </label>
                        <select name="discount_id"
                            class="w-full border border-[#DBE2EF] rounded-md px-3 py-2 text-[#112D4E] dark:bg-gray-800 dark:text-white dark:border-gray-600">
                            <option value="">No Discount</option>
                            @foreach($discounts as $discount)
                                <option value="{{ $discount->id }}" {{ $product->discount_id === $discount->id ? 'selected' : '' }}>
                                    {{ $discount->discount_percent }}% Off
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                @if($totalKeys > 0)
                <div class="mt-4 p-4 bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 rounded-lg">
                    <p class="text-sm text-blue-800 dark:text-blue-300">
                        <strong>Product Keys Info:</strong> {{ $availableKeys }} available / {{ $totalKeys }} total keys
                    </p>
                    <a href="{{ route('admin.product-keys.index', $product->id) }}"
                        class="text-blue-600 dark:text-blue-400 hover:underline text-sm font-semibold inline-block mt-2">
                        🔑 Manage Keys →
                    </a>
                </div>
                @endif
            </div>

            <!-- Image -->
            <div class="bg-white dark:bg-gray-900 p-6 rounded-lg border border-[#DBE2EF] dark:border-gray-700 space-y-4">
                <h3 class="text-lg font-semibold text-[#112D4E] dark:text-[#DBE2EF] pb-2 border-b border-[#DBE2EF] dark:border-gray-700">
                    Product Image
                </h3>

                <div>
                    <label class="block text-sm font-medium text-[#112D4E] dark:text-[#DBE2EF] mb-2">
                        Image URL
                    </label>
                    <input type="url" name="image_url" value="{{ $product->image_url }}"
                        class="w-full border border-[#DBE2EF] rounded-md px-3 py-2 text-[#112D4E] dark:bg-gray-800 dark:text-white dark:border-gray-600 @error('image_url') border-red-500 @enderror"
                        placeholder="https://example.com/image.jpg">
                    @error('image_url') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                        Enter a valid image URL (JPG, PNG, etc.)
                    </p>
                </div>

                @if($product->image_url)
                <div class="mt-4">
                    <p class="text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Preview:</p>
                    <img src="{{ $product->image_url }}" alt="{{ $product->name }}"
                        class="h-40 rounded-lg object-cover shadow-md" onerror="this.style.display='none'; document.getElementById('image-error').style.display='block'">
                    <div id="image-error" class="h-40 bg-gray-200 dark:bg-gray-700 rounded-lg flex items-center justify-center hidden">
                        <p class="text-gray-500 dark:text-gray-400">Image failed to load</p>
                    </div>
                </div>
                @endif
            </div>

            <!-- Action Buttons -->
            <div class="flex gap-3 border-t border-[#DBE2EF] dark:border-gray-700 pt-6">
                <a href="{{ route('admin.products.index') }}"
                    class="border border-[#3F72AF] text-[#3F72AF] hover:bg-[#3F72AF] hover:text-white transition px-6 py-2 rounded-md font-semibold flex-1 text-center">
                    Cancel
                </a>
                <button type="submit"
                    class="bg-[#3F72AF] hover:bg-[#112D4E] text-white font-semibold px-6 py-2 rounded-lg shadow-md transition flex-1">
                    💾 Save Changes
                </button>
            </div>
        </form>

        <!-- Danger Zone -->
        <div class="bg-red-50 dark:bg-red-900/20 border-2 border-red-300 dark:border-red-800 p-6 rounded-lg">
            <h3 class="text-lg font-semibold text-red-800 dark:text-red-300 mb-4">
                ⚠️ Danger Zone
            </h3>
            
            <p class="text-sm text-red-700 dark:text-red-400 mb-4">
                Deleting a product is permanent and cannot be undone. Make sure there are no associated orders.
            </p>

            <form action="{{ route('admin.products.destroy', $product->id) }}" method="POST" class="inline"
                onsubmit="return confirm('Are you sure you want to delete {{ $product->name }}? This cannot be undone!')">
                @csrf
                @method('DELETE')
                <button type="submit"
                    class="bg-red-500 hover:bg-red-600 text-white font-semibold px-6 py-2 rounded-lg transition">
                    🗑️ Delete Product
                </button>
            </form>
        </div>
    </div>
</x-app-layout>