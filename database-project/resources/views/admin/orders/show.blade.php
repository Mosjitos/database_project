<x-app-layout>
    <div class="max-w-5xl mx-auto p-8 bg-white dark:bg-gray-800 rounded-xl shadow-md space-y-6">

        <h1 class="text-3xl font-bold text-[#112D4E] dark:text-[#DBE2EF] border-b pb-4">
            🧾 Order #{{ $order->id }} Details
        </h1>

        <div class="grid md:grid-cols-2 gap-6">
            <div>
                <h2 class="text-lg font-semibold text-[#3F72AF]">Customer Info</h2>
                <p class="text-gray-700 dark:text-gray-300 mt-2">
                    {{ $order->user->name }}<br>
                    {{ $order->user->email }}
                </p>
            </div>

            <div>
                <h2 class="text-lg font-semibold text-[#3F72AF]">Order Info</h2>
                <p class="text-gray-700 dark:text-gray-300 mt-2">
                    Status: <span class="font-semibold">{{ ucfirst($order->status) }}</span><br>
                    Total: ฿{{ number_format($order->total, 2) }}<br>
                    Date: {{ $order->created_at->format('M d, Y H:i') }}
                </p>
            </div>
        </div>

        <div>
            <h2 class="text-lg font-semibold text-[#3F72AF] mt-6 mb-2">Products</h2>
            <table class="min-w-full border border-[#DBE2EF] dark:border-gray-700 rounded-lg overflow-hidden">
                <thead class="bg-[#DBE2EF] dark:bg-gray-900">
                    <tr>
                        <th class="px-4 py-2 text-left text-sm font-semibold text-[#112D4E] uppercase">Product</th>
                        <th class="px-4 py-2 text-right text-sm font-semibold text-[#112D4E] uppercase">Price</th>
                        <th class="px-4 py-2 text-right text-sm font-semibold text-[#112D4E] uppercase">Key</th>
                    </tr>
                </thead>
                <tbody class="bg-white dark:bg-gray-800 divide-y divide-[#DBE2EF] dark:divide-gray-700">
                    @foreach ($order->orderItems as $item)
                        <tr>
                            <td class="px-4 py-2 text-gray-700 dark:text-gray-300">{{ $item->product->name }}</td>
                            <td class="px-4 py-2 text-right text-gray-700 dark:text-gray-300">฿{{ number_format($item->product->price, 2) }}</td>
                            <td class="px-4 py-2 text-right text-gray-700 dark:text-gray-300">{{ $item->productKey->key_code ?? '—' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="text-right mt-6">
            <a href="{{ route('admin.orders.index') }}"
               class="border border-[#3F72AF] text-[#3F72AF] hover:bg-[#3F72AF] hover:text-white px-5 py-2 rounded-lg transition">
                ← Back to Orders
            </a>
        </div>
    </div>
</x-app-layout>
