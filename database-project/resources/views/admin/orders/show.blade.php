<x-app-layout>
    <div class="max-w-5xl mx-auto p-8 bg-white dark:bg-gray-800 rounded-xl shadow-md space-y-6">

        <div class="flex justify-between items-center border-b border-[#DBE2EF] pb-4">
            <h1 class="text-3xl font-bold text-[#112D4E] dark:text-[#DBE2EF]">
                🧾 Order #{{ $order->id }} Details
            </h1>
            <a href="{{ route('admin.orders.index') }}"
               class="text-sm text-[#3F72AF] hover:text-[#112D4E] font-semibold border border-[#3F72AF] px-4 py-2 rounded transition">
                ← Back to Orders
            </a>
        </div>

        <!-- Order Status Badge -->
        <div class="flex items-center gap-4">
            @switch($order->status)
                @case('complete')
                    <span class="px-4 py-2 text-green-800 bg-green-100 dark:bg-green-700/30 dark:text-green-300 rounded-lg text-sm font-bold">
                        ✓ Completed
                    </span>
                    @break
                @case('paid')
                    <span class="px-4 py-2 text-blue-800 bg-blue-100 dark:bg-blue-700/30 dark:text-blue-300 rounded-lg text-sm font-bold">
                        💳 Paid
                    </span>
                    @break
                @case('pending')
                    <span class="px-4 py-2 text-yellow-800 bg-yellow-100 dark:bg-yellow-700/30 dark:text-yellow-300 rounded-lg text-sm font-bold">
                        ⏳ Pending
                    </span>
                    @break
                @default
                    <span class="px-4 py-2 text-red-800 bg-red-100 dark:bg-red-700/30 dark:text-red-300 rounded-lg text-sm font-bold">
                        ✕ Cancelled
                    </span>
            @endswitch
            <span class="text-gray-500 dark:text-gray-400 text-sm">
                {{ $order->created_at->format('M d, Y H:i') }}
            </span>
        </div>

        <!-- Customer & Order Info Grid -->
        <div class="grid md:grid-cols-2 gap-6">
            <div class="bg-[#F9F7F7] dark:bg-gray-900 p-6 rounded-lg border border-[#DBE2EF] dark:border-gray-700">
                <h2 class="text-lg font-semibold text-[#3F72AF] mb-4 flex items-center gap-2">
                    👤 Customer Information
                </h2>
                <div class="space-y-2">
                    <div>
                        <p class="text-xs text-gray-500 dark:text-gray-400 uppercase">Name</p>
                        <p class="text-base font-semibold text-gray-700 dark:text-gray-300">{{ $order->user->name }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500 dark:text-gray-400 uppercase">Email</p>
                        <p class="text-base text-gray-700 dark:text-gray-300">{{ $order->user->email }}</p>
                    </div>
                </div>
            </div>

            <div class="bg-[#F9F7F7] dark:bg-gray-900 p-6 rounded-lg border border-[#DBE2EF] dark:border-gray-700">
                <h2 class="text-lg font-semibold text-[#3F72AF] mb-4 flex items-center gap-2">
                    📋 Order Information
                </h2>
                <div class="space-y-2">
                    <div>
                        <p class="text-xs text-gray-500 dark:text-gray-400 uppercase">Order ID</p>
                        <p class="text-base font-mono font-semibold text-gray-700 dark:text-gray-300">#{{ $order->id }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500 dark:text-gray-400 uppercase">Total Amount</p>
                        <p class="text-2xl font-bold text-[#3F72AF]">฿{{ number_format($order->total, 2) }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500 dark:text-gray-400 uppercase">Order Date</p>
                        <p class="text-base text-gray-700 dark:text-gray-300">{{ $order->created_at->format('F d, Y \a\t H:i') }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Products Table -->
        <div class="bg-white dark:bg-gray-800 rounded-lg border border-[#DBE2EF] dark:border-gray-700 overflow-hidden">
            <div class="bg-[#DBE2EF] dark:bg-gray-900 px-6 py-4">
                <h2 class="text-lg font-semibold text-[#112D4E] dark:text-[#DBE2EF] flex items-center gap-2">
                    🎮 Products Ordered
                </h2>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full">
                    <thead class="bg-[#F9F7F7] dark:bg-gray-900 border-b border-[#DBE2EF] dark:border-gray-700">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-[#112D4E] dark:text-[#DBE2EF] uppercase tracking-wider">
                                Product
                            </th>
                            <th class="px-6 py-3 text-center text-xs font-semibold text-[#112D4E] dark:text-[#DBE2EF] uppercase tracking-wider">
                                Unit Price
                            </th>
                            <th class="px-6 py-3 text-center text-xs font-semibold text-[#112D4E] dark:text-[#DBE2EF] uppercase tracking-wider">
                                Quantity
                            </th>
                            <th class="px-6 py-3 text-right text-xs font-semibold text-[#112D4E] dark:text-[#DBE2EF] uppercase tracking-wider">
                                Subtotal
                            </th>
                            <th class="px-6 py-3 text-center text-xs font-semibold text-[#112D4E] dark:text-[#DBE2EF] uppercase tracking-wider">
                                Product Key
                            </th>
                        </tr>
                    </thead>
                    <tbody class="bg-white dark:bg-gray-800 divide-y divide-[#DBE2EF] dark:divide-gray-700">
                        @php
                            // Group order items by product_id to show quantity
                            $groupedItems = $order->orderItems->groupBy('product_id');
                        @endphp

                        @foreach ($groupedItems as $productId => $items)
                            @php
                                $firstItem = $items->first();
                                $product = $firstItem->product;
                                $quantity = $items->count();
                                $unitPrice = $firstItem->unit_price;
                                $subtotal = $unitPrice * $quantity;
                            @endphp
                            <tr class="hover:bg-[#F9F7F7] dark:hover:bg-gray-700 transition">
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        @if($product->image_url)
                                            <img src="{{ $product->image_url }}" alt="{{ $product->name }}"
                                                class="w-12 h-12 rounded object-cover"
                                                onerror="this.src='data:image/svg+xml,%3Csvg xmlns=\'http://www.w3.org/2000/svg\' viewBox=\'0 0 24 24\' fill=\'%23DBE2EF\'%3E%3Cpath d=\'M12 2L2 7v10c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V7l-10-5z\'/%3E%3C/svg%3E'">
                                        @else
                                            <div class="w-12 h-12 bg-gray-200 dark:bg-gray-700 rounded flex items-center justify-center">
                                                <span class="text-xl">🎮</span>
                                            </div>
                                        @endif
                                        <div>
                                            <p class="font-semibold text-gray-700 dark:text-gray-300">{{ $product->name }}</p>
                                            @if($product->platform)
                                                <p class="text-xs text-gray-500 dark:text-gray-400">{{ $product->platform }}</p>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-center text-gray-700 dark:text-gray-300">
                                    ฿{{ number_format($unitPrice, 2) }}
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <span class="px-3 py-1 bg-[#3F72AF] text-white rounded-full text-sm font-semibold">
                                        × {{ $quantity }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-right font-bold text-gray-700 dark:text-gray-300">
                                    ฿{{ number_format($subtotal, 2) }}
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex flex-col items-center gap-1">
                                        @foreach($items as $item)
                                            @if($item->productKey)
                                                <code class="text-xs bg-gray-100 dark:bg-gray-700 px-2 py-1 rounded font-mono text-gray-700 dark:text-gray-300">
                                                    {{ $item->productKey->key_code }}
                                                </code>
                                            @else
                                                <span class="text-xs text-gray-400">—</span>
                                            @endif
                                        @endforeach
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot class="bg-[#F9F7F7] dark:bg-gray-900 border-t-2 border-[#3F72AF]">
                        <tr>
                            <td colspan="3" class="px-6 py-4 text-right font-bold text-gray-700 dark:text-gray-300">
                                Total:
                            </td>
                            <td class="px-6 py-4 text-right text-2xl font-bold text-[#3F72AF]">
                                ฿{{ number_format($order->total, 2) }}
                            </td>
                            <td></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

        <!-- Order Summary Stats -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <div class="bg-blue-50 dark:bg-blue-900/20 p-4 rounded-lg border border-blue-200 dark:border-blue-800 text-center">
                <p class="text-xs text-blue-600 dark:text-blue-400 font-semibold uppercase">Total Items</p>
                <p class="text-2xl font-bold text-blue-800 dark:text-blue-300">{{ $order->orderItems->count() }}</p>
            </div>
            <div class="bg-purple-50 dark:bg-purple-900/20 p-4 rounded-lg border border-purple-200 dark:border-purple-800 text-center">
                <p class="text-xs text-purple-600 dark:text-purple-400 font-semibold uppercase">Products</p>
                <p class="text-2xl font-bold text-purple-800 dark:text-purple-300">{{ $groupedItems->count() }}</p>
            </div>
            <div class="bg-green-50 dark:bg-green-900/20 p-4 rounded-lg border border-green-200 dark:border-green-800 text-center">
                <p class="text-xs text-green-600 dark:text-green-400 font-semibold uppercase">Keys Assigned</p>
                <p class="text-2xl font-bold text-green-800 dark:text-green-300">{{ $order->orderItems->whereNotNull('product_key_id')->count() }}</p>
            </div>
            <div class="bg-yellow-50 dark:bg-yellow-900/20 p-4 rounded-lg border border-yellow-200 dark:border-yellow-800 text-center">
                <p class="text-xs text-yellow-600 dark:text-yellow-400 font-semibold uppercase">Status</p>
                <p class="text-lg font-bold text-yellow-800 dark:text-yellow-300">{{ ucfirst($order->status) }}</p>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="flex gap-3 pt-6 border-t border-[#DBE2EF] dark:border-gray-700">
            <a href="{{ route('admin.orders.index') }}"
               class="border border-[#3F72AF] text-[#3F72AF] hover:bg-[#3F72AF] hover:text-white px-6 py-2 rounded-lg font-semibold transition">
                ← Back to Orders
            </a>
            <a href="{{ route('admin.orders.edit', $order->id) }}"
               class="bg-blue-500 hover:bg-blue-600 text-white px-6 py-2 rounded-lg font-semibold transition">
                ✏️ Edit Order
            </a>
            <form method="POST" action="{{ route('admin.orders.destroy', $order->id) }}" class="inline"
                onsubmit="return confirm('Are you sure you want to delete this order?')">
                @csrf
                @method('DELETE')
                <button type="submit"
                        class="bg-red-500 hover:bg-red-600 text-white px-6 py-2 rounded-lg font-semibold transition">
                    🗑️ Delete Order
                </button>
            </form>
        </div>
    </div>
</x-app-layout>