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
                        <th class="px-4 py-3 text-left text-sm font-semibold text-[#112D4E] uppercase">Status</th>
                        <th class="px-4 py-3 text-center text-sm font-semibold text-[#112D4E] uppercase">Action</th>
                    </tr>
                </thead>
                <tbody class="bg-white dark:bg-gray-800 divide-y divide-[#DBE2EF] dark:divide-gray-700">
                    @foreach ($products as $p)
                        <tr class="hover:bg-[#F9F7F7] dark:hover:bg-gray-700 transition">
                            <td class="px-4 py-3 text-sm text-gray-700 dark:text-gray-300">{{ $p['id'] }}</td>
                            <td class="px-4 py-3 text-sm text-gray-700 dark:text-gray-300 font-semibold">{{ $p['name'] }}</td>
                            <td class="px-4 py-3 text-sm text-gray-700 dark:text-gray-300">{{ $p['platform'] }}</td>
                            <td class="px-4 py-3 text-sm text-gray-700 dark:text-gray-300">${{ number_format($p['price'], 2) }}</td>
                            <td class="px-4 py-3 text-sm text-gray-700 dark:text-gray-300">{{ $p['stock'] }}</td>
                            <td class="px-4 py-3 text-sm">
                                @if ($p['status'] === 'active')
                                    <span class="px-2.5 py-1 text-green-800 bg-green-100 dark:bg-green-700/30 dark:text-green-300 rounded-full text-xs font-semibold">
                                        Active
                                    </span>
                                @else
                                    <span class="px-2.5 py-1 text-red-800 bg-red-100 dark:bg-red-700/30 dark:text-red-300 rounded-full text-xs font-semibold">
                                        Out of Stock
                                    </span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-center">
                                <button class="bg-yellow-400 hover:bg-yellow-500 text-white text-xs font-semibold px-3 py-1.5 rounded-md mx-1">
                                    Edit
                                </button>
                                <button class="bg-red-500 hover:bg-red-600 text-white text-xs font-semibold px-3 py-1.5 rounded-md mx-1">
                                    Delete
                                </button>
                            </td>
                        </tr>
                    @endforeach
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
            <form class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-[#112D4E] dark:text-[#DBE2EF] mb-1">Product Name</label>
                    <input type="text" class="w-full border border-[#DBE2EF] rounded-md px-3 py-2 text-[#112D4E]" placeholder="Game name...">
                </div>
                <div>
                    <label class="block text-sm font-medium text-[#112D4E] dark:text-[#DBE2EF] mb-1">Platform</label>
                    <input type="text" class="w-full border border-[#DBE2EF] rounded-md px-3 py-2 text-[#112D4E]" placeholder="Steam, Epic...">
                </div>
                <div class="flex gap-3">
                    <div class="flex-1">
                        <label class="block text-sm font-medium text-[#112D4E] dark:text-[#DBE2EF] mb-1">Price ($)</label>
                        <input type="number" step="0.01" class="w-full border border-[#DBE2EF] rounded-md px-3 py-2 text-[#112D4E]">
                    </div>
                    <div class="flex-1">
                        <label class="block text-sm font-medium text-[#112D4E] dark:text-[#DBE2EF] mb-1">Stock</label>
                        <input type="number" class="w-full border border-[#DBE2EF] rounded-md px-3 py-2 text-[#112D4E]">
                    </div>
                </div>

                <div class="mt-6 flex justify-end gap-3">
                    <x-secondary-button x-on:click="$dispatch('close')"
                        class="border border-[#3F72AF] text-[#3F72AF] hover:bg-[#3F72AF] hover:text-white transition">
                        Cancel
                    </x-secondary-button>
                    <x-primary-button class="bg-[#3F72AF] hover:bg-[#112D4E] text-white font-semibold px-5 py-2 rounded-lg shadow-md">
                        Save Product
                    </x-primary-button>
                </div>
            </form>
        </div>
    </x-modal>
</x-app-layout>

