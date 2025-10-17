<x-app-layout>
    <div class="max-w-7xl mx-auto p-8 bg-white dark:bg-gray-800 rounded-xl shadow-md space-y-8">

        <!-- ---------- Header ---------- -->
        <div class="flex justify-between items-center border-b border-[#DBE2EF] pb-4">
            <h1 class="text-3xl font-bold text-[#112D4E] dark:text-[#DBE2EF]">
                🧾 Manage Orders
            </h1>
            <div class="flex gap-2">
                <a href="{{ route('admin.dashboard') }}"
                    class="text-sm text-[#3F72AF] hover:text-[#112D4E] font-semibold transition px-3 py-2 border border-[#3F72AF] rounded">
                    ← Back
                </a>
            </div>
        </div>

        <!-- ---------- Success / Error Messages ---------- -->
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

        <!-- ---------- Filter Section ---------- -->
        <form method="GET" class="bg-[#F9F7F7] dark:bg-gray-900 p-4 rounded-lg flex gap-3 flex-wrap items-center">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by customer name..."
                class="flex-1 min-w-[200px] border border-[#DBE2EF] rounded-md px-3 py-2 text-sm dark:bg-gray-800 dark:border-gray-600 dark:text-white">

            <select name="status"
                class="border border-[#DBE2EF] rounded-md px-3 py-2 text-sm dark:bg-gray-800 dark:border-gray-600 dark:text-white">
                <option value="">All Status</option>
                <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                <option value="paid" {{ request('status') === 'paid' ? 'selected' : '' }}>Paid</option>
                <option value="complete" {{ request('status') === 'complete' ? 'selected' : '' }}>Complete</option>
                <option value="cancel" {{ request('status') === 'cancel' ? 'selected' : '' }}>Cancelled</option>
            </select>

            <button type="submit"
                class="bg-[#3F72AF] hover:bg-[#112D4E] text-white px-4 py-2 rounded-md font-semibold transition">
                🔍 Filter
            </button>

            <a href="{{ route('admin.orders.index') }}"
                class="bg-gray-400 hover:bg-gray-500 text-white px-4 py-2 rounded-md font-semibold transition">
                Clear
            </a>
        </form>

        <!-- ---------- Orders Table ---------- -->
        <div class="overflow-x-auto">
            <table class="min-w-full border border-[#DBE2EF] dark:border-gray-700 rounded-lg overflow-hidden">
                <thead class="bg-[#DBE2EF] dark:bg-gray-900">
                    <tr>
                        <th class="px-4 py-3 text-left text-sm font-semibold text-[#112D4E] uppercase">ID</th>
                        <th class="px-4 py-3 text-left text-sm font-semibold text-[#112D4E] uppercase">Customer</th>
                        <th class="px-4 py-3 text-left text-sm font-semibold text-[#112D4E] uppercase">Total</th>
                        <th class="px-4 py-3 text-left text-sm font-semibold text-[#112D4E] uppercase">Status</th>
                        <th class="px-4 py-3 text-left text-sm font-semibold text-[#112D4E] uppercase">Date</th>
                        <th class="px-4 py-3 text-center text-sm font-semibold text-[#112D4E] uppercase">Actions</th>
                    </tr>
                </thead>

                <tbody class="bg-white dark:bg-gray-800 divide-y divide-[#DBE2EF] dark:divide-gray-700">
                    @forelse ($orders as $order)
                        <tr class="hover:bg-[#F9F7F7] dark:hover:bg-gray-700 transition">
                            <td class="px-4 py-3 text-sm text-gray-700 dark:text-gray-300 font-medium">#{{ $order->id }}</td>
                            <td class="px-4 py-3 text-sm text-gray-700 dark:text-gray-300">
                                {{ $order->user->name ?? 'Unknown' }}
                            </td>
                            <td class="px-4 py-3 text-sm font-semibold text-gray-700 dark:text-gray-300">
                                ฿{{ number_format($order->total, 2) }}
                            </td>
                            <td class="px-4 py-3 text-sm">
                                @switch($order->status)
                                    @case('complete')
                                        <span class="px-2.5 py-1 text-green-800 bg-green-100 dark:bg-green-700/30 dark:text-green-300 rounded-full text-xs font-semibold">
                                            Completed
                                        </span>
                                        @break
                                    @case('paid')
                                        <span class="px-2.5 py-1 text-blue-800 bg-blue-100 dark:bg-blue-700/30 dark:text-blue-300 rounded-full text-xs font-semibold">
                                            Paid
                                        </span>
                                        @break
                                    @case('pending')
                                        <span class="px-2.5 py-1 text-yellow-800 bg-yellow-100 dark:bg-yellow-700/30 dark:text-yellow-300 rounded-full text-xs font-semibold">
                                            Pending
                                        </span>
                                        @break
                                    @default
                                        <span class="px-2.5 py-1 text-red-800 bg-red-100 dark:bg-red-700/30 dark:text-red-300 rounded-full text-xs font-semibold">
                                            Cancelled
                                        </span>
                                @endswitch
                            </td>
                            <td class="px-4 py-3 text-sm text-gray-500 dark:text-gray-400">
                                {{ $order->created_at->format('M d, Y H:i') }}
                            </td>
                            <td class="px-4 py-3 text-center">
                                <div class="flex items-center justify-center gap-2 flex-wrap">
                                    <a href="{{ route('admin.orders.edit', $order->id) }}"
                                    class="bg-blue-500 hover:bg-blue-600 text-white text-xs font-semibold px-3 py-1.5 rounded-md">
                                        ✏️ Edit
                                    </a>

                                    <form method="POST" action="{{ route('admin.orders.destroy', $order->id) }}" class="inline"
                                        onsubmit="return confirm('Delete order #{{ $order->id }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="bg-red-500 hover:bg-red-600 text-white text-xs font-semibold px-3 py-1.5 rounded-md">
                                            🗑️ Delete
                                        </button>
                                    </form>
                                </div>
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-8 text-gray-500 dark:text-gray-400">
                                <p class="text-lg mb-2">🧾 No orders found</p>
                                <p class="text-sm">Try adjusting your filters or check again later</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- ---------- Pagination ---------- -->
        @if($orders->hasPages())
            <div class="mt-4">
                {{ $orders->links() }}
            </div>
        @endif
    </div>
</x-app-layout>
