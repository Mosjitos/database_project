<x-app-layout>
    <div class="max-w-7xl mx-auto p-8 bg-white dark:bg-gray-800 rounded-xl shadow-md space-y-10">

        {{-- ---------- Header ---------- --}}
        <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-4 border-b border-[#DBE2EF] pb-4">
            <h1 class="text-3xl font-bold text-[#112D4E] dark:text-[#DBE2EF] flex items-center gap-2">
                👑 Admin Dashboard
            </h1>
        </div>

        {{-- ---------- 3 Manage Cards ---------- --}}
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
            <a href="{{ route('admin.products.index') }}" 
               class="block bg-[#F9F7F7] hover:bg-[#DBE2EF] dark:bg-gray-700/40 dark:hover:bg-gray-700/60 p-6 rounded-lg shadow transition">
                <h3 class="text-lg font-semibold text-[#112D4E] dark:text-[#DBE2EF]">📦 Total Products</h3>
                <p class="mt-2 text-4xl font-bold text-[#3F72AF]">{{ $productsCount }}</p>
                <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                    Go to product management
                </p>
            </a>

            <a href="{{ route('admin.orders.index') }}" 
               class="block bg-[#F9F7F7] hover:bg-[#DBE2EF] dark:bg-gray-700/40 dark:hover:bg-gray-700/60 p-6 rounded-lg shadow transition">
                <h3 class="text-lg font-semibold text-[#112D4E] dark:text-[#DBE2EF]">🛒 Total Orders</h3>
                <p class="mt-2 text-4xl font-bold text-green-600">{{ \App\Models\Order::count() }}</p>
                <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                    Go to order management
                </p>
            </a>

            <a href="{{ route('admin.users.index') }}" 
               class="block bg-[#F9F7F7] hover:bg-[#DBE2EF] dark:bg-gray-700/40 dark:hover:bg-gray-700/60 p-6 rounded-lg shadow transition">
                <h3 class="text-lg font-semibold text-[#112D4E] dark:text-[#DBE2EF]">👥 Total Users</h3>
                <p class="mt-2 text-4xl font-bold text-yellow-600">{{ \App\Models\User::count() }}</p>
                <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                    Go to user management
                </p>
            </a>
        </div>

        {{-- ---------- Quick Stats Grid ---------- --}}
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <div class="bg-gradient-to-br from-blue-50 to-blue-100 dark:from-blue-900/20 dark:to-blue-800/20 p-4 rounded-lg border border-blue-200 dark:border-blue-800">
                <p class="text-xs text-blue-600 dark:text-blue-400 font-semibold uppercase">Orders Completed</p>
                <p class="text-3xl font-bold text-blue-800 dark:text-blue-300 mt-1">{{ $completedOrdersCount }}</p>
            </div>
            <div class="bg-gradient-to-br from-green-50 to-green-100 dark:from-green-900/20 dark:to-green-800/20 p-4 rounded-lg border border-green-200 dark:border-green-800">
                <p class="text-xs text-green-600 dark:text-green-400 font-semibold uppercase">Pending Orders</p>
                <p class="text-3xl font-bold text-green-800 dark:text-green-300 mt-1">{{ \App\Models\Order::where('status', 'pending')->count() }}</p>
            </div>
            <div class="bg-gradient-to-br from-purple-50 to-purple-100 dark:from-purple-900/20 dark:to-purple-800/20 p-4 rounded-lg border border-purple-200 dark:border-purple-800">
                <p class="text-xs text-purple-600 dark:text-purple-400 font-semibold uppercase">Keys Available</p>
                <p class="text-3xl font-bold text-purple-800 dark:text-purple-300 mt-1">{{ \App\Models\ProductKey::where('is_used', false)->count() }}</p>
            </div>
            <div class="bg-gradient-to-br from-orange-50 to-orange-100 dark:from-orange-900/20 dark:to-orange-800/20 p-4 rounded-lg border border-orange-200 dark:border-orange-800">
                <p class="text-xs text-orange-600 dark:text-orange-400 font-semibold uppercase">Keys Used</p>
                <p class="text-3xl font-bold text-orange-800 dark:text-orange-300 mt-1">{{ \App\Models\ProductKey::where('is_used', true)->count() }}</p>
            </div>
        </div>

        {{-- ---------- 💰 Total Revenue (Separate Highlight Card) ---------- --}}
        <div class="bg-gradient-to-r from-[#3F72AF] to-[#112D4E] text-white p-8 rounded-xl shadow-md text-center">
            <h2 class="text-2xl font-semibold mb-2">💰 Total Revenue</h2>
            <p class="text-5xl font-bold tracking-wide">฿{{ number_format($totalRevenue, 2) }}</p>
            <p class="mt-2 text-sm opacity-90">Completed orders total revenue</p>
        </div>

        {{-- ---------- Recent Orders ---------- --}}
        <div class="bg-[#F9F7F7] dark:bg-gray-800 p-6 rounded-lg shadow-md">
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-2xl font-semibold text-[#112D4E] dark:text-[#DBE2EF] flex items-center gap-2">
                    🧾 Recent Orders
                </h2>
                <a href="{{ route('admin.orders.index') }}"
                   class="text-sm font-medium text-[#3F72AF] hover:text-[#112D4E] transition">
                    View all →
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full border border-[#DBE2EF] dark:border-gray-700 rounded-lg overflow-hidden">
                    <thead class="bg-[#DBE2EF] dark:bg-gray-900">
                        <tr>
                            <th class="px-4 py-2 text-left text-xs font-semibold text-[#112D4E] uppercase">Order ID</th>
                            <th class="px-4 py-2 text-left text-xs font-semibold text-[#112D4E] uppercase">Customer</th>
                            <th class="px-4 py-2 text-center text-xs font-semibold text-[#112D4E] uppercase">Items</th>
                            <th class="px-4 py-2 text-right text-xs font-semibold text-[#112D4E] uppercase">Total</th>
                            <th class="px-4 py-2 text-center text-xs font-semibold text-[#112D4E] uppercase">Status</th>
                            <th class="px-4 py-2 text-right text-xs font-semibold text-[#112D4E] uppercase">Date</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white dark:bg-gray-800 divide-y divide-[#DBE2EF] dark:divide-gray-700">
                        @forelse ($recentOrders as $order)
                            <tr class="hover:bg-[#F9F7F7] dark:hover:bg-gray-700 transition">
                                <td class="px-4 py-3 text-sm font-medium text-gray-700 dark:text-gray-300">
                                    <a href="{{ route('admin.orders.show', $order->id) }}" class="text-[#3F72AF] hover:underline">
                                        #{{ $order->id }}
                                    </a>
                                </td>
                                <td class="px-4 py-3 text-sm text-gray-700 dark:text-gray-300">{{ $order->user->name ?? 'Unknown' }}</td>
                                <td class="px-4 py-3 text-center">
                                    <span class="px-2 py-1 bg-blue-100 dark:bg-blue-900/30 text-blue-800 dark:text-blue-300 rounded text-xs font-semibold">
                                        {{ $order->orderItems->count() }} items
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-sm text-right font-semibold text-gray-700 dark:text-gray-300">฿{{ number_format($order->total, 2) }}</td>
                                <td class="px-4 py-3 text-sm text-center">
                                    @php
                                        $color = match($order->status) {
                                            'complete' => 'text-green-800 bg-green-100 dark:bg-green-700/30 dark:text-green-300',
                                            'pending' => 'text-yellow-800 bg-yellow-100 dark:bg-yellow-700/30 dark:text-yellow-300',
                                            'cancel' => 'text-red-800 bg-red-100 dark:bg-red-700/30 dark:text-red-300',
                                            default => 'text-gray-700 bg-gray-100 dark:bg-gray-700/30 dark:text-gray-300'
                                        };
                                    @endphp
                                    <span class="px-2.5 py-1 rounded-full text-xs font-semibold {{ $color }}">
                                        {{ ucfirst($order->status) }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-sm text-right text-gray-500 dark:text-gray-400">
                                    {{ $order->created_at->format('M d, Y') }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-4 text-gray-500 dark:text-gray-400">No recent orders found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- ---------- Top Selling Products ---------- --}}
        <div class="bg-[#F9F7F7] dark:bg-gray-800 p-6 rounded-lg shadow-md">
            <h2 class="text-2xl font-semibold text-[#112D4E] dark:text-[#DBE2EF] mb-4">🏆 Top 5 Best-Selling Products</h2>
            <div class="overflow-x-auto">
                <table class="min-w-full border border-[#DBE2EF] dark:border-gray-700 rounded-lg overflow-hidden">
                    <thead class="bg-[#DBE2EF] dark:bg-gray-900">
                        <tr>
                            <th class="px-4 py-2 text-left text-xs font-semibold text-[#112D4E] uppercase">Rank</th>
                            <th class="px-4 py-2 text-left text-xs font-semibold text-[#112D4E] uppercase">Product</th>
                            <th class="px-4 py-2 text-center text-xs font-semibold text-[#112D4E] uppercase">Units Sold</th>
                            <th class="px-4 py-2 text-center text-xs font-semibold text-[#112D4E] uppercase">Current Stock</th>
                            <th class="px-4 py-2 text-right text-xs font-semibold text-[#112D4E] uppercase">Revenue</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white dark:bg-gray-800 divide-y divide-[#DBE2EF] dark:divide-gray-700">
                        @forelse ($topProducts as $index => $product)
                            <tr class="hover:bg-[#F9F7F7] dark:hover:bg-gray-700 transition">
                                <td class="px-4 py-3 text-center">
                                    @if($index === 0)
                                        <span class="text-2xl">🥇</span>
                                    @elseif($index === 1)
                                        <span class="text-2xl">🥈</span>
                                    @elseif($index === 2)
                                        <span class="text-2xl">🥉</span>
                                    @else
                                        <span class="text-sm font-semibold text-gray-500 dark:text-gray-400">#{{ $index + 1 }}</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3">
                                    <div class="flex items-center gap-2">
                                        @if($product->image_url)
                                            <img src="{{ $product->image_url }}" alt="{{ $product->name }}"
                                                class="w-10 h-10 rounded object-cover"
                                                onerror="this.style.display='none'">
                                        @endif
                                        <div>
                                            <p class="text-sm font-semibold text-gray-700 dark:text-gray-300">{{ $product->name }}</p>
                                            @if($product->platform)
                                                <p class="text-xs text-gray-500 dark:text-gray-400">{{ $product->platform }}</p>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td class="px-4 py-3 text-center">
                                    <span class="px-3 py-1 bg-purple-100 dark:bg-purple-900/30 text-purple-800 dark:text-purple-300 rounded-full text-sm font-bold">
                                        {{ $product->total_units_sold ?? 0 }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-center">
                                    @if($product->stock > 10)
                                        <span class="px-2 py-1 bg-green-100 dark:bg-green-900/30 text-green-800 dark:text-green-300 rounded text-xs font-semibold">
                                            {{ $product->stock }}
                                        </span>
                                    @elseif($product->stock > 0)
                                        <span class="px-2 py-1 bg-yellow-100 dark:bg-yellow-900/30 text-yellow-800 dark:text-yellow-300 rounded text-xs font-semibold">
                                            {{ $product->stock }}
                                        </span>
                                    @else
                                        <span class="px-2 py-1 bg-red-100 dark:bg-red-900/30 text-red-800 dark:text-red-300 rounded text-xs font-semibold">
                                            Out
                                        </span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-right text-sm font-bold text-gray-700 dark:text-gray-300">
                                   ฿{{ number_format($product->price * ($product->total_units_sold ?? 0), 2) }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-4 text-gray-500 dark:text-gray-400">No sales data available.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>