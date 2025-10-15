<x-app-layout>
    <div class="max-w-7xl mx-auto p-8 bg-white dark:bg-gray-800 rounded-xl shadow-md space-y-10">
        {{-- ---------- Header ---------- --}}
        <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-4 border-b border-[#DBE2EF] pb-4">
            <h1 class="text-3xl font-bold text-[#112D4E] dark:text-[#DBE2EF] flex items-center gap-2">
                👑 Admin Dashboard
            </h1>
        </div>

        {{-- ---------- Overview Stats ---------- --}}
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
            <a href="{{ route('admin.products.index') }}" class="block bg-[#F9F7F7] hover:bg-[#DBE2EF] dark:bg-gray-700/40 p-6 rounded-lg shadow transition">
                <h3 class="text-lg font-semibold text-[#112D4E] dark:text-[#DBE2EF]">📦 Total Products</h3>
                <p class="mt-2 text-4xl font-bold text-[#3F72AF]">{{ $productsCount }}</p>
            </a>

            <a href="{{ route('admin.orders.index') }}" class="block bg-[#F9F7F7] hover:bg-[#DBE2EF] dark:bg-gray-700/40 p-6 rounded-lg shadow transition">
                <h3 class="text-lg font-semibold text-[#112D4E] dark:text-[#DBE2EF]">🛒 Orders Completed</h3>
                <p class="mt-2 text-4xl font-bold text-green-600">{{ $completedOrdersCount }}</p>
            </a>

            <a href="{{ route('admin.users.index') }}" class="block bg-[#F9F7F7] hover:bg-[#DBE2EF] dark:bg-gray-700/40 p-6 rounded-lg shadow transition">
                <h3 class="text-lg font-semibold text-[#112D4E] dark:text-[#DBE2EF]">👥 Total Users</h3>
                <p class="mt-2 text-4xl font-bold text-yellow-600">{{ \App\Models\User::count() }}</p>
            </a>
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

            <table class="min-w-full border border-[#DBE2EF] dark:border-gray-700 rounded-lg overflow-hidden">
                <thead class="bg-[#DBE2EF] dark:bg-gray-900">
                    <tr>
                        <th class="px-4 py-2 text-left text-xs font-semibold text-[#112D4E] uppercase">Order ID</th>
                        <th class="px-4 py-2 text-left text-xs font-semibold text-[#112D4E] uppercase">Customer</th>
                        <th class="px-4 py-2 text-left text-xs font-semibold text-[#112D4E] uppercase">Total</th>
                        <th class="px-4 py-2 text-left text-xs font-semibold text-[#112D4E] uppercase">Status</th>
                        <th class="px-4 py-2 text-right text-xs font-semibold text-[#112D4E] uppercase">Date</th>
                    </tr>
                </thead>
                <tbody class="bg-white dark:bg-gray-800 divide-y divide-[#DBE2EF] dark:divide-gray-700">
                    @forelse ($recentOrders as $order)
                        <tr class="hover:bg-[#F9F7F7] dark:hover:bg-gray-700 transition">
                            <td class="px-4 py-3 text-sm text-gray-700 dark:text-gray-300 font-medium">
                                #{{ $order->id }}
                            </td>
                            <td class="px-4 py-3 text-sm text-gray-700 dark:text-gray-300">
                                {{ $order->user->name ?? 'Unknown' }}
                            </td>
                            <td class="px-4 py-3 text-sm text-gray-700 dark:text-gray-300">
                                ${{ number_format($order->total, 2) }}
                            </td>
                            <td class="px-4 py-3 text-sm">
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
                            <td colspan="5" class="text-center py-4 text-gray-500 dark:text-gray-400">
                                No recent orders found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>
