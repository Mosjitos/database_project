<x-app-layout>
    <div class="max-w-7xl mx-auto p-6 bg-white dark:bg-gray-800 rounded-xl shadow-md space-y-6">
        {{-- Header --}}
        <div class="flex justify-between items-center border-b border-[#DBE2EF] pb-4">
            <h1 class="text-3xl font-semibold text-[#112D4E] dark:text-[#DBE2EF] flex items-center gap-2">
                🎮 Manage Products
            </h1>
            <button
                x-data
                @click="$dispatch('open-modal', 'add-product')"
                class="bg-[#3F72AF] hover:bg-[#112D4E] text-white px-4 py-2 rounded-lg font-semibold shadow-md transition">
                + Add Product
            </button>
        </div>

        {{-- Success Message --}}
        @if (session('success'))
            <div class="bg-green-100 text-green-700 px-4 py-3 rounded-md shadow">{{ session('success') }}</div>
        @endif

        {{-- Table --}}
        <div class="overflow-x-auto">
            <table class="min-w-full border border-[#DBE2EF] dark:border-gray-700 rounded-lg overflow-hidden">
                <thead class="bg-[#DBE2EF] dark:bg-gray-900">
                    <tr>
                        <th class="px-4 py-3 text-left text-sm font-semibold text-[#112D4E] uppercase">ID</th>
                        <th class="px-4 py-3 text-left text-sm font-semibold text-[#112D4E] uppercase">Name</th>
                        <th class="px-4 py-3 text-left text-sm font-semibold text-[#112D4E] uppercase">Platform</th>
                        <th class="px-4 py-3 text-left text-sm font-semibold text-[#112D4E] uppercase">Price</th>
                        <th class="px-4 py-3 text-left text-sm font-semibold text-[#112D4E] uppercase">Stock</th>
                        <th class="px-4 py-3 text-left text-sm font-semibold text-[#112D4E] uppercase">Keys</th>
                        <th class="px-4 py-3 text-center text-sm font-semibold text-[#112D4E] uppercase">Action</th>
                    </tr>
                </thead>
                <tbody class="bg-white dark:bg-gray-800 divide-y divide-[#DBE2EF] dark:divide-gray-700">
                    @forelse ($products as $product)
                        <tr class="hover:bg-[#F9F7F7] dark:hover:bg-gray-700 transition">
                            <td class="px-4 py-3 text-sm text-gray-700 dark:text-gray-300">{{ $product->id }}</td>
                            <td class="px-4 py-3 text-sm text-gray-700 dark:text-gray-300 font-semibold">{{ $product->name }}</td>
                            <td class="px-4 py-3 text-sm text-gray-700 dark:text-gray-300">{{ $product->platform ?? '-' }}</td>
                            <td class="px-4 py-3 text-sm text-gray-700 dark:text-gray-300">${{ number_format($product->price, 2) }}</td>
                            <td class="px-4 py-3 text-sm">
                                @if ($product->stock > 0)
                                    <span class="px-2.5 py-1 text-green-800 bg-green-100 dark:bg-green-700/30 dark:text-green-300 rounded-full text-xs font-semibold">
                                        {{ $product->stock }}
                                    </span>
                                @else
                                    <span class="px-2.5 py-1 text-red-800 bg-red-100 dark:bg-red-700/30 dark:text-red-300 rounded-full text-xs font-semibold">
                                        Out of Stock
                                    </span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-sm">
                                @php
                                    $totalKeys = $product->productKeys()->count();
                                    $usedKeys = $product->productKeys()->where('is_used', true)->count();
                                    $availableKeys = $totalKeys - $usedKeys;
                                @endphp
                                <span class="px-2.5 py-1 text-blue-800 bg-blue-100 dark:bg-blue-700/30 dark:text-blue-300 rounded-full text-xs font-semibold">
                                    {{ $availableKeys }}/{{ $totalKeys }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-center space-x-1">
                                <a href="{{ route('admin.product-keys.index', $product->id) }}"
                                    class="bg-purple-500 hover:bg-purple-600 text-white text-xs font-semibold px-2.5 py-1.5 rounded-md inline-block">
                                    🔑 Keys
                                </a>
                                <a href="{{ route('admin.products.edit', $product->id) }}"
                                    class="bg-blue-500 hover:bg-blue-600 text-white text-xs font-semibold px-2.5 py-1.5 rounded-md inline-block">
                                    ✏️ Edit
                                </a>
                                <form action="{{ route('admin.products.destroy', $product->id) }}" method="POST" class="inline"
                                    onsubmit="return confirm('Delete {{ $product->name }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        class="bg-red-500 hover:bg-red-600 text-white text-xs font-semibold px-2.5 py-1.5 rounded-md">
                                        Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-6 text-gray-500 dark:text-gray-400">
                                No products found. Create one to get started.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Modal: Add Product --}}
    <x-modal name="add-product" focusable>
        <div class="p-6 bg-white dark:bg-gray-800 rounded-xl w-full max-w-md mx-auto">
            <h2 class="text-xl font-semibold text-[#112D4E] dark:text-[#DBE2EF] mb-4">
                ➕ Add New Product
            </h2>
            <form action="{{ route('admin.products.store') }}" method="POST" class="space-y-4">
                @csrf
                
                <div>
                    <label class="block text-sm font-medium text-[#112D4E] dark:text-[#DBE2EF] mb-1">Product Name *</label>
                    <input type="text" name="name" required
                        class="w-full border border-[#DBE2EF] rounded-md px-3 py-2 text-[#112D4E] dark:bg-gray-700 dark:text-white @error('name') border-red-500 @enderror"
                        placeholder="Game name...">
                    @error('name') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-[#112D4E] dark:text-[#DBE2EF] mb-1">Description</label>
                    <textarea name="description" rows="3"
                        class="w-full border border-[#DBE2EF] rounded-md px-3 py-2 text-[#112D4E] dark:bg-gray-700 dark:text-white"
                        placeholder="Product description..."></textarea>
                </div>

                <div>
                    <label class="block text-sm font-medium text-[#112D4E] dark:text-[#DBE2EF] mb-1">Platform</label>
                    <input type="text" name="platform"
                        class="w-full border border-[#DBE2EF] rounded-md px-3 py-2 text-[#112D4E] dark:bg-gray-700 dark:text-white"
                        placeholder="Steam, Epic, PSN...">
                </div>

                <div class="flex gap-3">
                    <div class="flex-1">
                        <label class="block text-sm font-medium text-[#112D4E] dark:text-[#DBE2EF] mb-1">Price ($) *</label>
                        <input type="number" name="price" step="0.01" required
                            class="w-full border border-[#DBE2EF] rounded-md px-3 py-2 text-[#112D4E] dark:bg-gray-700 dark:text-white @error('price') border-red-500 @enderror"
                            placeholder="0.00">
                        @error('price') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                    </div>
                    <div class="flex-1">
                        <label class="block text-sm font-medium text-[#112D4E] dark:text-[#DBE2EF] mb-1">Stock</label>
                        <input type="number" name="stock" min="0"
                            class="w-full border border-[#DBE2EF] rounded-md px-3 py-2 text-[#112D4E] dark:bg-gray-700 dark:text-white"
                            placeholder="0">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-[#112D4E] dark:text-[#DBE2EF] mb-1">Image URL</label>
                    <input type="text" name="image_url"
                        class="w-full border border-[#DBE2EF] rounded-md px-3 py-2 text-[#112D4E] dark:bg-gray-700 dark:text-white"
                        placeholder="https://...">
                </div>

                <div class="mt-6 flex justify-end gap-3">
                    <button type="button" x-on:click="$dispatch('close')"
                        class="border border-[#3F72AF] text-[#3F72AF] hover:bg-[#3F72AF] hover:text-white transition px-4 py-2 rounded-md font-semibold">
                        Cancel
                    </button>
                    <button type="submit"
                        class="bg-[#3F72AF] hover:bg-[#112D4E] text-white font-semibold px-5 py-2 rounded-lg shadow-md transition">
                        Save Product
                    </button>
                </div>
            </form>
        </div>
    </x-modal>
</x-app-layout>