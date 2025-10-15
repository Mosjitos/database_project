<x-app-layout>
    <div class="max-w-7xl mx-auto p-8 bg-white dark:bg-gray-800 rounded-xl shadow-md space-y-8">
        <div class="flex justify-between items-center border-b border-[#DBE2EF] pb-4">
            <h1 class="text-3xl font-bold text-[#112D4E] dark:text-[#DBE2EF]">
                📦 Manage Orders
            </h1>
            <div class="flex gap-2">
                <a href="{{ route('admin.dashboard') }}"
                    class="text-sm text-[#3F72AF] hover:text-[#112D4E] font-semibold transition px-3 py-2 border border-[#3F72AF] rounded">
                    ← Back
                </a>
            </div>
        </div>

        @if (session('success'))
            <div class="bg-green-100 text-green-700 px-4 py-2 rounded-md shadow">{{ session('success') }}</div>
        @endif

        <table class="min-w-full border border-[#DBE2EF] dark:border-gray-700 rounded-lg overflow-hidden">
            <thead class="bg-[#DBE2EF] dark:bg-gray-900">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-[#112D4E] uppercase">Order ID</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-[#112D4E] uppercase">Customer</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-[#112D4E] uppercase">Total</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-[#112D4E] uppercase">Status</th>
                    <th class="px-4 py-3 text-right text-xs font-semibold text-[#112D4E] uppercase">Date</th>
                </tr>
            </thead>

            <tbody class="bg-white dark:bg-gray-800 divide-y divide-[#DBE2EF] dark:divide-gray-700">
                @forelse ($orders as $order)
                    <tr class="hover:bg-[#F9F7F7] dark:hover:bg-gray-700 transition">
                        <td class="px-4 py-3 text-sm text-gray-700 dark:text-gray-300 font-medium">#{{ $order->id }}</td>
                        <td class="px-4 py-3 text-sm text-gray-700 dark:text-gray-300">
                            {{ $order->user->name ?? 'Unknown' }}
                        </td>
                        <td class="px-4 py-3 text-sm text-gray-700 dark:text-gray-300">
                            ฿{{ number_format($order->total, 2) }}
                        </td>
                        <td class="px-4 py-3 text-sm">
                            <form method="POST" action="{{ route('admin.orders.updateStatus', $order->id) }}">
                                @csrf
                                @method('PATCH')
                                <select name="status" onchange="this.form.submit()"
                                    class="border border-[#DBE2EF] rounded-md px-2 py-1 text-sm text-[#112D4E]">
                                    @foreach(['pending', 'paid', 'complete', 'cancel'] as $status)
                                        <option value="{{ $status }}" {{ $order->status === $status ? 'selected' : '' }}>
                                            {{ ucfirst($status) }}
                                        </option>
                                    @endforeach
                                </select>
                            </form>
                        </td>
                        <td class="px-4 py-3 text-right text-sm text-gray-500 dark:text-gray-400">
                            {{ $order->created_at->format('M d, Y') }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center py-4 text-gray-500 dark:text-gray-400">No orders found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-app-layout>
