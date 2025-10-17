<x-app-layout>
    <div class="max-w-4xl mx-auto p-8 bg-white dark:bg-gray-800 rounded-xl shadow-md space-y-6">

        <!-- Header -->
        <div class="flex justify-between items-center border-b border-[#DBE2EF] pb-4">
            <h1 class="text-3xl font-bold text-[#112D4E] dark:text-[#DBE2EF]">
                ✏️ Edit Order #{{ $order->id }}
            </h1>
            <a href="{{ route('admin.orders.index') }}"
               class="text-sm text-[#3F72AF] hover:text-[#112D4E] font-semibold border border-[#3F72AF] px-3 py-1.5 rounded transition">
                ← Back
            </a>
        </div>

        <!-- Current Order Info -->
        <div class="bg-[#F9F7F7] dark:bg-gray-900 p-6 rounded-lg border border-[#DBE2EF] dark:border-gray-700">
            <h2 class="text-lg font-semibold text-[#112D4E] dark:text-[#DBE2EF] mb-4">Current Order Information</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <p class="text-xs text-gray-500 dark:text-gray-400 uppercase">Customer</p>
                    <p class="text-base font-semibold text-gray-700 dark:text-gray-300">{{ $order->user->name }}</p>
                    <p class="text-sm text-gray-500 dark:text-gray-400">{{ $order->user->email }}</p>
                </div>
                <div>
                    <p class="text-xs text-gray-500 dark:text-gray-400 uppercase">Order Date</p>
                    <p class="text-base text-gray-700 dark:text-gray-300">{{ $order->created_at->format('M d, Y H:i') }}</p>
                </div>
            </div>

            <!-- Current Products -->
            <div class="mt-4">
                <p class="text-xs text-gray-500 dark:text-gray-400 uppercase mb-2">Products in Order</p>
                <div class="space-y-1">
                    @php
                        $groupedItems = $order->orderItems->groupBy('product_id');
                    @endphp
                    @foreach($groupedItems as $productId => $items)
                        @php
                            $product = $items->first()->product;
                            $quantity = $items->count();
                            $subtotal = $items->first()->unit_price * $quantity;
                        @endphp
                        <div class="flex justify-between items-center bg-white dark:bg-gray-800 p-2 rounded">
                            <span class="text-sm text-gray-700 dark:text-gray-300">
                                {{ $product->name }} × {{ $quantity }}
                            </span>
                            <span class="text-sm font-semibold text-gray-700 dark:text-gray-300">
                                ฿{{ number_format($subtotal, 2) }}
                            </span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Edit Form -->
        <form method="POST" action="{{ route('admin.orders.update', $order->id) }}" class="space-y-6">
            @csrf
            @method('PATCH')

            <div class="bg-white dark:bg-gray-900 p-6 rounded-lg border border-[#DBE2EF] dark:border-gray-700 space-y-4">
                <h3 class="text-lg font-semibold text-[#112D4E] dark:text-[#DBE2EF] pb-2 border-b border-[#DBE2EF] dark:border-gray-700">
                    Update Order Details
                </h3>

                <!-- Customer (Read Only) -->
                <div>
                    <label class="block text-sm font-medium text-[#112D4E] dark:text-[#DBE2EF] mb-2">
                        Customer (Cannot be changed)
                    </label>
                    <input type="text" value="{{ $order->user->name }} ({{ $order->user->email }})" disabled
                           class="w-full rounded-md border border-[#DBE2EF] dark:border-gray-700 dark:bg-gray-700 dark:text-gray-400 px-3 py-2 cursor-not-allowed">
                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                        💡 Customer cannot be changed after order creation
                    </p>
                </div>

                <!-- Status -->
                <div>
                    <label class="block text-sm font-medium text-[#112D4E] dark:text-[#DBE2EF] mb-2">
                        Order Status *
                    </label>
                    <select name="status" required
                            class="w-full rounded-md border border-[#DBE2EF] dark:border-gray-700 dark:bg-gray-700 dark:text-white px-3 py-2">
                        <option value="pending" {{ $order->status === 'pending' ? 'selected' : '' }}>⏳ Pending</option>
                        <option value="paid" {{ $order->status === 'paid' ? 'selected' : '' }}>💳 Paid</option>
                        <option value="complete" {{ $order->status === 'complete' ? 'selected' : '' }}>✓ Complete</option>
                        <option value="cancel" {{ $order->status === 'cancel' ? 'selected' : '' }}>✕ Cancelled</option>
                    </select>
                </div>

                <!-- Total Amount -->
                <div>
                    <label class="block text-sm font-medium text-[#112D4E] dark:text-[#DBE2EF] mb-2">
                        Total Amount (฿) *
                    </label>
                    <input type="number" step="0.01" min="0" name="total" value="{{ $order->total }}" required
                           class="w-full rounded-md border border-[#DBE2EF] dark:border-gray-700 dark:bg-gray-700 dark:text-white px-3 py-2 @error('total') border-red-500 @enderror"
                           placeholder="0.00">
                    @error('total') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                        💡 Adjust total if needed (e.g., manual discount applied)
                    </p>
                </div>
            </div>

            <!-- Warning Box -->
            <div class="bg-yellow-50 dark:bg-yellow-900/20 border-l-4 border-yellow-400 dark:border-yellow-600 p-4 rounded">
                <div class="flex">
                    <div class="flex-shrink-0">
                        <svg class="h-5 w-5 text-yellow-400" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                        </svg>
                    </div>
                    <div class="ml-3">
                        <h3 class="text-sm font-medium text-yellow-800 dark:text-yellow-300">
                            Important Notes
                        </h3>
                        <div class="mt-2 text-sm text-yellow-700 dark:text-yellow-400">
                            <ul class="list-disc list-inside space-y-1">
                                <li>Product items cannot be modified after order creation</li>
                                <li>Product keys have already been assigned and used</li>
                                <li>Only status and total amount can be updated</li>
                                <li>To change products, create a new order instead</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="flex gap-3 pt-6 border-t border-[#DBE2EF] dark:border-gray-700">
                <a href="{{ route('admin.orders.index') }}"
                   class="border border-gray-400 text-gray-600 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 px-6 py-2 rounded-lg font-semibold transition flex-1 text-center">
                    Cancel
                </a>
                <button type="submit"
                        class="bg-[#3F72AF] hover:bg-[#112D4E] text-white px-6 py-2 rounded-lg font-semibold transition flex-1">
                    💾 Save Changes
                </button>
            </div>
        </form>

        <!-- Danger Zone -->
        <div class="bg-red-50 dark:bg-red-900/20 border-2 border-red-300 dark:border-red-800 p-6 rounded-lg">
            <h3 class="text-lg font-semibold text-red-800 dark:text-red-300 mb-4">
                ⚠️ Danger Zone
            </h3>
            
            <p class="text-sm text-red-700 dark:text-red-400 mb-4">
                Deleting this order is permanent and cannot be undone. However, used product keys will be preserved for record-keeping.
            </p>

            <form action="{{ route('admin.orders.destroy', $order->id) }}" method="POST" class="inline"
                onsubmit="return confirm('Are you sure you want to delete Order #{{ $order->id }}? This cannot be undone!')">
                @csrf
                @method('DELETE')
                <button type="submit"
                    class="bg-red-500 hover:bg-red-600 text-white font-semibold px-6 py-2 rounded-lg transition">
                    🗑️ Delete Order
                </button>
            </form>
        </div>
    </div>
</x-app-layout>