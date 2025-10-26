<x-app-layout>
    <div class="max-w-7xl mx-auto p-8 bg-white dark:bg-gray-800 rounded-xl shadow-md space-y-8">
        <!-- Header -->
        <div class="flex justify-between items-center border-b border-[#DBE2EF] pb-4">
            <div>
                <h1 class="text-3xl font-bold text-[#112D4E] dark:text-[#DBE2EF]">
                    🔑 Keys: {{ $product->name }}
                </h1>
                <p class="text-sm text-gray-500 dark:text-gray-400 mt-2">
                    Total: <span class="font-bold">{{ $stats['total'] }}</span> | 
                    Available: <span class="text-green-600 font-bold">{{ $stats['available'] }}</span> | 
                    Used: <span class="text-red-600 font-bold">{{ $stats['used'] }}</span>
                </p>
            </div>
            <a href="{{ route('admin.products.index') }}"
                class="text-sm text-[#3F72AF] hover:text-[#112D4E] font-semibold transition">← Back</a>
        </div>

        <!-- Messages -->
        @if (session('success'))
            <div class="bg-green-100 text-green-700 px-4 py-3 rounded-md shadow flex items-center justify-between">
                <span>{{ session('success') }}</span>
                <button onclick="this.parentElement.remove()" class="font-bold">×</button>
            </div>
        @endif

        @if (session('error'))
            <div class="bg-red-100 text-red-700 px-4 py-3 rounded-md shadow flex items-center justify-between">
                <span>{{ session('error') }}</span>
                <button onclick="this.parentElement.remove()" class="font-bold">×</button>
            </div>
        @endif

        <!-- Two Tabs Section -->
        <div x-data="{ tab: 'generate' }" class="space-y-6">
            
            <!-- Tab Buttons -->
            <div class="flex gap-2 border-b border-[#DBE2EF]">
                <button @click="tab = 'generate'" 
                    :class="tab === 'generate' ? 'border-b-2 border-[#3F72AF] text-[#3F72AF]' : 'text-gray-500'"
                    class="px-4 py-2 font-semibold transition">
                    🤖 Auto Generate Keys
                </button>
                <button @click="tab = 'manual'" 
                    :class="tab === 'manual' ? 'border-b-2 border-[#3F72AF] text-[#3F72AF]' : 'text-gray-500'"
                    class="px-4 py-2 font-semibold transition">
                    ✏️ Manual Add Keys
                </button>
            </div>

            <!-- Tab 1: Auto Generate -->
            <div x-show="tab === 'generate'" class="bg-[#F9F7F7] dark:bg-gray-900 p-6 rounded-lg shadow-md border border-[#DBE2EF] dark:border-gray-700">
                <h2 class="text-xl font-semibold text-[#112D4E] dark:text-[#DBE2EF] mb-4">
                    ➕ Auto Generate Keys for {{ $product->name }}
                </h2>
                
                <form action="{{ route('admin.product-keys.generate', $product->id) }}" method="POST" class="space-y-4">
                    @csrf
                    
                    <div>
                        <label class="block text-sm font-medium text-[#112D4E] dark:text-[#DBE2EF] mb-2">
                            Quantity *
                        </label>
                        <div class="flex gap-2">
                            <input type="number" name="quantity" min="1" max="1000" value="10" required
                                class="flex-1 border border-[#DBE2EF] rounded-md px-3 py-2 text-[#112D4E] dark:bg-gray-800 dark:text-white dark:border-gray-600"
                                placeholder="How many keys to generate?">
                            <button type="submit" class="bg-[#3F72AF] hover:bg-[#112D4E] text-white font-semibold px-6 py-2 rounded-lg transition whitespace-nowrap">
                                🤖 Generate
                            </button>
                        </div>
                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-2">
                            💡 System will auto-generate unique key codes in format: XXXX-XXXX-XXXX-XXXX
                        </p>
                    </div>
                </form>
            </div>

            <!-- Tab 2: Manual Add -->
            <div x-show="tab === 'manual'" class="bg-[#F9F7F7] dark:bg-gray-900 p-6 rounded-lg shadow-md border border-[#DBE2EF] dark:border-gray-700">
                <h2 class="text-xl font-semibold text-[#112D4E] dark:text-[#DBE2EF] mb-4">
                    ➕ Add Keys Manually for {{ $product->name }}
                </h2>
                
                <form action="{{ route('admin.product-keys.store', $product->id) }}" method="POST" class="space-y-4">
                    @csrf
                    
                    <div>
                        <label class="block text-sm font-medium text-[#112D4E] dark:text-[#DBE2EF] mb-2">
                            Key Codes (one per line) *
                        </label>
                        <textarea name="key_codes" rows="8" required placeholder="XXXX-XXXX-XXXX-XXXX&#10;YYYY-YYYY-YYYY-YYYY&#10;ZZZZ-ZZZZ-ZZZZ-ZZZZ"
                            class="w-full border border-[#DBE2EF] rounded-md px-3 py-2 text-[#112D4E] dark:bg-gray-800 dark:text-white dark:border-gray-600 font-mono @error('key_codes') border-red-500 @enderror"></textarea>
                        @error('key_codes') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-2">
                            💡 Paste your own keys. Duplicates will be automatically skipped.
                        </p>
                    </div>

                    <button type="submit" class="bg-[#3F72AF] hover:bg-[#112D4E] text-white font-semibold px-6 py-2 rounded-lg transition">
                        💾 Add Keys
                    </button>
                </form>
            </div>
        </div>

        <!-- Filter Section -->
        <form method="GET" class="bg-[#F9F7F7] dark:bg-gray-900 p-4 rounded-lg flex gap-3 flex-wrap">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search key code..."
                class="flex-1 min-w-[200px] border border-[#DBE2EF] rounded-md px-3 py-2 text-sm dark:bg-gray-800 dark:border-gray-600 dark:text-white">
            
            <select name="status" class="border border-[#DBE2EF] rounded-md px-3 py-2 text-sm dark:bg-gray-800 dark:border-gray-600 dark:text-white">
                <option value="">All Status</option>
                <option value="available" {{ request('status') === 'available' ? 'selected' : '' }}>Available</option>
                <option value="used" {{ request('status') === 'used' ? 'selected' : '' }}>Used</option>
            </select>

            <button type="submit" class="bg-[#3F72AF] hover:bg-[#112D4E] text-white px-4 py-2 rounded-md font-semibold transition">
                🔍 Filter
            </button>
            
            <a href="{{ route('admin.product-keys.index', $product->id) }}" class="bg-gray-400 hover:bg-gray-500 text-white px-4 py-2 rounded-md font-semibold transition">
                Clear
            </a>
        </form>

        <!-- Keys Table -->
        <div class="overflow-x-auto">
            <table class="min-w-full border border-[#DBE2EF] dark:border-gray-700 rounded-lg overflow-hidden">
                <thead class="bg-[#DBE2EF] dark:bg-gray-900">
                    <tr>
                        <th class="px-4 py-3 text-left text-sm font-semibold text-[#112D4E] uppercase">ID</th>
                        <th class="px-4 py-3 text-left text-sm font-semibold text-[#112D4E] uppercase">Key Code</th>
                        <th class="px-4 py-3 text-left text-sm font-semibold text-[#112D4E] uppercase">Game</th>
                        <th class="px-4 py-3 text-left text-sm font-semibold text-[#112D4E] uppercase">Status</th>
                        <th class="px-4 py-3 text-left text-sm font-semibold text-[#112D4E] uppercase">Added</th>
                        <th class="px-4 py-3 text-center text-sm font-semibold text-[#112D4E] uppercase">Action</th>
                    </tr>
                </thead>

                <tbody class="bg-white dark:bg-gray-800 divide-y divide-[#DBE2EF] dark:divide-gray-700">
                    @forelse ($keys as $key)
                        <tr class="hover:bg-[#F9F7F7] dark:hover:bg-gray-700 transition">
                            <td class="px-4 py-3 text-sm text-gray-700 dark:text-gray-300">{{ $key->id }}</td>
                            <td class="px-4 py-3 text-sm font-mono bg-gray-50 dark:bg-gray-700 px-2 py-1 rounded text-gray-900 dark:text-gray-100">
                                {{ $key->key_code }}
                            </td>
                            <td class="px-4 py-3 text-sm text-gray-700 dark:text-gray-300">
                                {{ $product->name }}
                            </td>
                            <td class="px-4 py-3 text-sm">
                                @if ($key->is_used)
                                    <span class="px-2.5 py-1 text-red-800 bg-red-100 rounded-full text-xs font-semibold">
                                        ✓ Used
                                    </span>
                                @elseif ($key->assigned_to_order_item_id)
                                    <span class="px-2.5 py-1 text-yellow-800 bg-yellow-100 rounded-full text-xs font-semibold">
                                        ⏳ Reserved
                                    </span>
                                @else
                                    <span class="px-2.5 py-1 text-green-800 bg-green-100 rounded-full text-xs font-semibold">
                                        ○ Available
                                    </span>
                                @endif

                            </td>
                            <td class="px-4 py-3 text-sm text-gray-500 dark:text-gray-400">
                                {{ $key->created_at->format('M d, Y') }}
                            </td>
                            <td class="px-4 py-3 text-center">
                                @if (!$key->is_used)
                                    <form action="{{ route('admin.product-keys.destroy', $key->id) }}" method="POST" class="inline"
                                        onsubmit="return confirm('Delete this key? This cannot be undone!')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="bg-red-500 hover:bg-red-600 text-white text-xs font-semibold px-3 py-1.5 rounded-md">
                                            Delete
                                        </button>
                                    </form>
                                @else
                                    <span class="text-gray-400 text-xs font-semibold px-3 py-1.5">Locked</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-8 text-gray-500 dark:text-gray-400">
                                <p class="text-lg mb-2">🔑 No keys found</p>
                                <p class="text-sm">Add your first key to get started</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($keys->hasPages())
            <div class="mt-4">
                {{ $keys->links() }}
            </div>
        @endif

        <!-- Export Section -->
        <div class="bg-[#F9F7F7] dark:bg-gray-900 p-6 rounded-lg border border-[#DBE2EF] dark:border-gray-700">
            <h3 class="text-lg font-semibold text-[#112D4E] dark:text-[#DBE2EF] mb-4">📥 Export Available Keys</h3>
            <a href="{{ route('admin.product-keys.export', $product->id) }}"
                class="inline-block bg-green-500 hover:bg-green-600 text-white font-semibold px-6 py-2 rounded-lg transition">
                📥 Export CSV
            </a>
            <p class="text-xs text-gray-500 dark:text-gray-400 mt-2">Only available keys (not used yet)</p>
        </div>
    </div>
</x-app-layout>