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
                            <p class="text-lg font-bold text-[#3F72AF]">฿{{ number_format($product->price, 2) }}</p>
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
        {{-- ⚠️ สำคัญ: เพิ่ม enctype="multipart/form-data" --}}
        <form action="{{ route('admin.products.update', $product->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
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
                            Price (฿) *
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

            <!-- Image Section -->
            <div class="bg-white dark:bg-gray-900 p-6 rounded-lg border border-[#DBE2EF] dark:border-gray-700 space-y-4">
                <h3 class="text-lg font-semibold text-[#112D4E] dark:text-[#DBE2EF] pb-2 border-b border-[#DBE2EF] dark:border-gray-700">
                    🖼️ Product Image
                </h3>

                {{-- Current Image --}}
                @if($product->image_url)
                <div class="mb-4">
                    <p class="text-xs font-semibold text-gray-600 dark:text-gray-400 mb-2">Current Image:</p>
                    <img src="{{ $product->image_url }}" 
                         alt="{{ $product->name }}" 
                         class="w-40 h-40 object-cover rounded-lg border-2 border-[#DBE2EF] shadow-md"
                         onerror="this.style.display='none'; document.getElementById('current-image-error').style.display='block'">
                    <div id="current-image-error" class="w-40 h-40 bg-gray-200 dark:bg-gray-700 rounded-lg flex items-center justify-center hidden">
                        <p class="text-gray-500 dark:text-gray-400 text-sm">Failed to load</p>
                    </div>
                </div>
                @endif

                {{-- Option 1: Upload New Image --}}
                <div>
                    <label class="block text-sm font-medium text-[#112D4E] dark:text-[#DBE2EF] mb-2">
                        📤 Upload New Image (Max: 5MB)
                    </label>
                    <input type="file" 
                           name="image_file" 
                           id="image_file_edit"
                           accept="image/jpeg,image/jpg,image/png,image/gif,image/webp"
                           class="block w-full text-sm text-gray-900 border border-[#DBE2EF] rounded-lg cursor-pointer bg-gray-50 dark:text-gray-400 focus:outline-none dark:bg-gray-700 dark:border-gray-600 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-[#3F72AF] file:text-white hover:file:bg-[#112D4E] transition"
                           onchange="previewEditImage(event)">
                    @error('image_file')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                        Supported: JPG, PNG, GIF, WEBP
                    </p>
                </div>
                
                <div class="text-center text-sm text-gray-500 dark:text-gray-400 my-2">OR</div>
                
                {{-- Option 2: Image URL --}}
                <div>
                    <label class="block text-sm font-medium text-[#112D4E] dark:text-[#DBE2EF] mb-2">
                        🔗 Image URL
                    </label>
                    <input type="url" 
                           name="image_url" 
                           value="{{ $product->image_url }}"
                           class="w-full border border-[#DBE2EF] rounded-md px-3 py-2 text-[#112D4E] dark:bg-gray-800 dark:text-white dark:border-gray-600 @error('image_url') border-red-500 @enderror"
                           placeholder="https://example.com/image.jpg">
                    @error('image_url') 
                        <span class="text-red-500 text-sm">{{ $message }}</span> 
                    @enderror
                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                        Enter a valid image URL or upload a file above
                    </p>
                </div>

                {{-- New Image Preview --}}
                <div id="newImagePreview" class="hidden">
                    <p class="text-xs font-semibold text-gray-600 dark:text-gray-400 mb-2">New Image Preview:</p>
                    <img id="previewEdit" src="" alt="New Preview" 
                         class="w-40 h-40 object-cover rounded-lg border-2 border-green-400 shadow-md">
                </div>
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

{{-- JavaScript สำหรับ Edit Page --}}
@push('scripts')
<script>
function previewEditImage(event) {
    const file = event.target.files[0];
    const preview = document.getElementById('previewEdit');
    const previewContainer = document.getElementById('newImagePreview');
    
    if (file) {
        // Check file size (5MB)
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