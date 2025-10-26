<section class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-md">
    {{-- ---------- Header ---------- --}}
    <header class="mb-6 border-b border-[#DBE2EF] pb-3 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <h2 class="text-2xl font-semibold text-[#112D4E] dark:text-[#DBE2EF] flex items-center gap-2">
            📦 Your Orders
        </h2>

        {{-- Filter --}}
        <form method="GET" action="{{ route('profile.edit') }}" class="flex items-center">
            <input type="hidden" name="tab" value="orders">
            <label for="status" class="text-sm text-[#112D4E] dark:text-[#DBE2EF] mr-2 font-medium">Show:</label>
            <select name="status" id="status"
                class="rounded-lg border-[#DBE2EF] text-[#112D4E] dark:text-gray-200 dark:bg-gray-700 focus:ring-[#3F72AF] focus:border-[#3F72AF] text-sm py-1 px-3 transition"
                onchange="this.form.submit()">
                <option value="all" {{ request('status', 'all') === 'all' ? 'selected' : '' }}>All</option>
                <option value="complete" {{ request('status') === 'complete' ? 'selected' : '' }}>Completed</option>
                <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                <option value="cancel" {{ request('status') === 'cancel' ? 'selected' : '' }}>Cancelled</option>
            </select>
        </form>
    </header>

    {{-- ---------- Orders Table ---------- --}}
    @if ($orders->isEmpty())
        <div class="text-center py-10 text-gray-500 dark:text-gray-400">
            No orders found for this filter.
        </div>
    @else
        <table class="min-w-full border border-[#DBE2EF] dark:border-gray-700 rounded-lg overflow-hidden">
            <thead class="bg-[#DBE2EF] dark:bg-gray-900">
                <tr>
                    <th class="px-5 py-3 text-left text-sm font-semibold text-[#112D4E] uppercase">Order ID</th>
                    <th class="px-5 py-3 text-left text-sm font-semibold text-[#112D4E] uppercase">Date</th>
                    <th class="px-5 py-3 text-left text-sm font-semibold text-[#112D4E] uppercase">Total</th>
                    <th class="px-5 py-3 text-left text-sm font-semibold text-[#112D4E] uppercase">Status</th>
                    <th class="px-5 py-3 text-center text-sm font-semibold text-[#112D4E] uppercase">Action</th>
                </tr>
            </thead>

            <tbody class="bg-white dark:bg-gray-800 divide-y divide-[#DBE2EF] dark:divide-gray-700">
                @foreach ($orders as $order)
                    <tr class="hover:bg-[#F9F7F7] dark:hover:bg-gray-700 transition">
                        <td class="px-5 py-3 text-sm text-gray-800 dark:text-gray-300 font-medium">
                            #{{ $order->id }}
                        </td>
                        <td class="px-5 py-3 text-sm text-gray-800 dark:text-gray-300">
                            {{ optional($order->created_at)->format('Y-m-d') ?? '-' }}
                        </td>
                        <td class="px-5 py-3 text-sm text-gray-800 dark:text-gray-300">
                            ฿{{ number_format($order->total ?? 0, 2) }}
                        </td>
                        <td class="px-5 py-3 text-sm">
                            @switch($order->status)
                                @case('complete')
                                    <span class="px-2.5 py-1 text-green-800 bg-green-100 dark:bg-green-700/30 dark:text-green-300 rounded-full text-xs font-semibold">Completed</span>
                                    @break
                                @case('pending')
                                    <span class="px-2.5 py-1 text-yellow-800 bg-yellow-100 dark:bg-yellow-700/30 dark:text-yellow-300 rounded-full text-xs font-semibold">Pending</span>
                                    @break
                                @case('paid')
                                    <span class="px-2.5 py-1 text-blue-800 bg-blue-100 dark:bg-blue-700/30 dark:text-blue-300 rounded-full text-xs font-semibold">Paid</span>
                                    @break
                                @default
                                    <span class="px-2.5 py-1 text-red-800 bg-red-100 dark:bg-red-700/30 dark:text-red-300 rounded-full text-xs font-semibold">Cancelled</span>
                            @endswitch
                        </td>
                        <td class="px-5 py-3 text-center">
                            <button
                                x-data
                                @click="$dispatch('open-modal', 'order-detail-{{ $order->id }}')"
                                class="bg-[#3F72AF] hover:bg-[#112D4E] text-white text-xs font-semibold px-4 py-1.5 rounded-md shadow-md transition">
                                View Details
                            </button>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        {{-- 🔽 Move all modals BELOW table --}}
        @foreach ($orders as $order)
            <x-modal name="order-detail-{{ $order->id }}" focusable>
                <div class="p-6 bg-white dark:bg-gray-800 rounded-xl w-full max-w-lg mx-auto">
                    <h2 class="text-xl font-semibold text-[#112D4E] dark:text-[#DBE2EF] mb-4">
                        🧾 Order #{{ $order->id }}
                    </h2>

                    <p class="text-sm text-gray-600 dark:text-gray-400 mb-3">
                        Date: {{ optional($order->created_at)->format('Y-m-d H:i') ?? '-' }}
                    </p>

                    <table class="min-w-full text-sm text-[#112D4E] dark:text-gray-300 mb-6 border border-[#DBE2EF] dark:border-gray-700 rounded-lg overflow-hidden">
                        <thead class="bg-[#F9F7F7] dark:bg-gray-900 border-b border-[#DBE2EF] dark:border-gray-700">
                            <tr>
                                <th class="px-4 py-2 text-left font-semibold uppercase tracking-wide text-xs">Product</th>
                                <th class="px-4 py-2 text-center font-semibold uppercase tracking-wide text-xs">Quantity</th>
                                <th class="px-4 py-2 text-right font-semibold uppercase tracking-wide text-xs">Unit Price</th>
                                <th class="px-4 py-2 text-center font-semibold uppercase tracking-wide text-xs min-w-[220px]">Product Key</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#DBE2EF] dark:divide-gray-700 bg-white dark:bg-gray-800">
                            @foreach ($order->orderItems ?? [] as $item)
                                <tr class="hover:bg-[#F9F7F7] dark:hover:bg-gray-700 transition">
                                    <td class="px-4 py-2">
                                        <div class="flex items-center gap-2">
                                            @if($item->product->image_url ?? false)
                                                <img src="{{ $item->product->image_url }}"
                                                    alt="{{ $item->product->name }}"
                                                    class="w-8 h-8 rounded object-cover border border-[#DBE2EF] dark:border-gray-600">
                                            @endif
                                            <span class="font-medium">{{ $item->product->name ?? 'Unknown' }}</span>
                                        </div>
                                    </td>
                                    <td class="px-4 py-2 text-center font-semibold">
                                        ×{{ $item->quantity ?? 1 }}
                                    </td>
                                    <td class="px-4 py-2 text-right text-[#3F72AF] font-semibold">
                                        ฿{{ number_format($item->price ?? 0, 2) }}
                                    </td>
                                    <td class="px-4 py-2 text-center">
                                    @if($order->status === 'complete')
                                        @if($item->productKeys->count())
                                            @foreach ($item->productKeys as $key)
                                                <code class="text-xs bg-gray-100 dark:bg-gray-700 px-2 py-1 rounded font-mono block mb-1">
                                                    {{ $key->key_code }}
                                                </code>
                                            @endforeach
                                        @else
                                            <span class="text-gray-400">–</span>
                                        @endif
                                    @else
                                        <span class="text-gray-400 italic">Available after completion</span>
                                    @endif
                                </td>


                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <div class="text-right text-lg font-bold text-[#3F72AF] dark:text-[#DBE2EF] mt-2">
                        Total : ฿{{ number_format($order->total ?? 0, 2) }}
                    </div>
                        <div class="mt-6 flex justify-end">
                            <button 
                                type="button"
                                x-on:click="$dispatch('close')"
                                class="border border-[#3F72AF] text-[#3F72AF] hover:bg-[#DBE2EF] dark:hover:bg-gray-700 hover:text-[#112D4E] font-medium px-4 py-2 rounded-lg transition-colors duration-200">
                                Close
                            </button>
                        </div>
                </div>
            </x-modal>
        @endforeach
    @endif
</section>
