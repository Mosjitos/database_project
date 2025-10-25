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
                <button
                    x-data
                    @click="$dispatch('open-modal', 'add-order')"
                    class="bg-[#3F72AF] hover:bg-[#112D4E] text-white px-4 py-2 rounded-lg font-semibold shadow-md transition">
                    + Add Order
                </button>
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
                                    <a href="{{ route('admin.orders.show', $order->id) }}"
                                        class="bg-purple-500 hover:bg-purple-600 text-white text-xs font-semibold px-3 py-1.5 rounded-md">
                                        👁️ View
                                    </a>

                                    <a href="{{ route('admin.orders.edit', $order->id) }}"
                                        class="bg-blue-500 hover:bg-blue-600 text-white text-xs font-semibold px-3 py-1.5 rounded-md">
                                        ✏️ Edit
                                    </a>

                                    {{-- ✅ ปุ่ม Complete Order --}}
                                    @if($order->status !== 'complete' && ($order->status === 'paid'))
                                        <form action="{{ route('admin.orders.update', $order->id) }}" method="POST" class="inline-block">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="status" value="complete">
                                            <button type="submit"
                                                class="bg-green-600 hover:bg-green-700 text-white text-xs font-semibold px-3 py-1 rounded shadow transition">
                                                ✅ Complete
                                            </button>
                                        </form>
                                    @endif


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

    {{-- Modal: Add Order --}}
    <x-modal name="add-order" focusable>
        <div class="p-6 bg-white dark:bg-gray-800 rounded-xl w-full max-w-4xl mx-auto max-h-[90vh] overflow-y-auto"
             x-data="orderModal()">
            <h2 class="text-xl font-semibold text-[#112D4E] dark:text-[#DBE2EF] mb-4">
                ➕ Create New Order
            </h2>
            <form action="{{ route('admin.orders.store') }}" method="POST" class="space-y-4" id="create-order-form">
                @csrf
                
                <!-- Select Customer -->
                <div>
                    <label class="block text-sm font-medium text-[#112D4E] dark:text-[#DBE2EF] mb-1">
                        Select Customer *
                    </label>
                    <select name="user_id" required id="customer-select"
                        class="w-full border border-[#DBE2EF] rounded-md px-3 py-2 text-[#112D4E] dark:bg-gray-700 dark:text-white dark:border-gray-600 @error('user_id') border-red-500 @enderror">
                        <option value="">-- Choose Customer --</option>
                        @php
                            $users = \App\Models\User::orderBy('name')->get();
                        @endphp
                        @foreach($users as $user)
                            <option value="{{ $user->id }}">{{ $user->name }} ({{ $user->email }})</option>
                        @endforeach
                    </select>
                    @error('user_id') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>

                <!-- Select Products with Quantity -->
                <div>
                    <label class="block text-sm font-medium text-[#112D4E] dark:text-[#DBE2EF] mb-2">
                        Select Products *
                    </label>
                    <div id="product-list" class="space-y-2 max-h-60 overflow-y-auto border border-[#DBE2EF] dark:border-gray-700 rounded-lg p-3 bg-[#F9F7F7] dark:bg-gray-900">
                        @php
                            $products = \App\Models\Product::where('stock', '>', 0)->orderBy('name')->get();
                        @endphp
                        @forelse($products as $product)
                            <div class="product-row flex items-center gap-2 p-2 border border-transparent hover:border-[#3F72AF] hover:bg-[#DBE2EF] dark:hover:bg-gray-800 rounded transition"
                                data-product-id="{{ $product->id }}"
                                data-product-name="{{ $product->name }}"
                                data-product-price="{{ $product->price }}"
                                data-product-stock="{{ $product->stock }}">
                                
                                <input type="checkbox"
                                    x-on:change="toggleProduct('{{ $product->id }}', $event.target)"
                                    class="product-checkbox rounded border-gray-300 text-[#3F72AF] focus:ring-[#3F72AF]">

                                <span class="flex-1 text-sm font-semibold text-gray-700 dark:text-gray-300">
                                    {{ $product->name }}
                                </span>
                                
                                <span class="text-xs text-gray-500 dark:text-gray-400 whitespace-nowrap">
                                    ฿{{ number_format($product->price, 2) }} (Stock: {{ $product->stock }})
                                </span>
                                
                                <input type="number"
                                    x-on:input="updateQuantity('{{ $product->id }}', $event.target.value)"
                                    class="quantity-input w-20 border border-[#DBE2EF] rounded px-2 py-1 text-sm text-center dark:bg-gray-700 dark:text-white dark:border-gray-600 hidden"
                                    min="1"
                                    max="{{ $product->stock }}"
                                    value="1">

                            </div>
                        @empty
                            <p class="text-center text-gray-500 dark:text-gray-400 py-3">No products available</p>
                        @endforelse
                    </div>
                    @error('products') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>

                <!-- Order Summary -->
                <div class="bg-[#F9F7F7] dark:bg-gray-900 p-4 rounded-lg border border-[#DBE2EF] dark:border-gray-700">
                    <p class="text-sm font-semibold text-[#112D4E] dark:text-[#DBE2EF] mb-2">Order Summary</p>
                    <div id="order-summary" class="text-sm text-gray-600 dark:text-gray-400 mb-3 max-h-32 overflow-y-auto space-y-1">
                        <span class="text-gray-500">No products selected</span>
                    </div>
                    <div class="border-t border-[#DBE2EF] dark:border-gray-700 pt-3 flex justify-between items-center">
                        <span class="text-[#112D4E] dark:text-[#DBE2EF] font-semibold">Total:</span>
                        <span id="order-total" class="text-2xl font-bold text-[#3F72AF]">฿0.00</span>
                    </div>
                </div>

                <!-- Order Status -->
                <div>
                    <label class="block text-sm font-medium text-[#112D4E] dark:text-[#DBE2EF] mb-1">
                        Initial Status *
                    </label>
                    <select name="status" required
                        class="w-full border border-[#DBE2EF] rounded-md px-3 py-2 text-[#112D4E] dark:bg-gray-700 dark:text-white dark:border-gray-600">
                        <option value="pending">Pending</option>
                        <option value="paid">Paid</option>
                        <option value="complete" selected>Complete</option>
                    </select>
                </div>

                <div class="mt-6 flex justify-end gap-3 border-t border-[#DBE2EF] dark:border-gray-700 pt-4">
                    <button type="button" x-on:click="$dispatch('close')"
                        class="border border-[#3F72AF] text-[#3F72AF] hover:bg-[#3F72AF] hover:text-white transition px-4 py-2 rounded-md font-semibold">
                        Cancel
                    </button>
                    <button type="submit"
                        class="bg-[#3F72AF] hover:bg-[#112D4E] text-white font-semibold px-5 py-2 rounded-lg shadow-md transition">
                        💾 Create Order
                    </button>
                </div>
            </form>
        </div>
    </x-modal>

    @push('scripts')
    <script>
        // Alpine.js component สำหรับ Order Modal
        function orderModal() {
            return {
                selectedProducts: {},
                
                toggleProduct(productId, checkbox) {
                    const row = checkbox.closest('.product-row');
                    const quantityInput = row.querySelector('.quantity-input');
                    
                    if (checkbox.checked) {
                        quantityInput.classList.remove('hidden');
                        const price = parseFloat(row.dataset.productPrice);
                        const name = row.dataset.productName;
                        this.selectedProducts[productId] = {
                            name: name,
                            price: price,
                            quantity: 1
                        };
                    } else {
                        quantityInput.classList.add('hidden');
                        delete this.selectedProducts[productId];
                    }
                    
                    this.updateSummary();
                },
                
                updateQuantity(productId, quantity) {
                    if (this.selectedProducts[productId]) {
                        this.selectedProducts[productId].quantity = parseInt(quantity) || 1;
                        this.updateSummary();
                    }
                },
                
                updateSummary() {
                    const summaryDiv = document.getElementById('order-summary');
                    const totalSpan = document.getElementById('order-total');
                    const form = document.getElementById('create-order-form');
                    
                    // ลบ hidden inputs เก่า
                    form.querySelectorAll('input[name^="products["]').forEach(input => input.remove());
                    
                    let total = 0;
                    let html = '';
                    let index = 0;
                    
                    const productIds = Object.keys(this.selectedProducts);
                    
                    if (productIds.length === 0) {
                        html = '<span class="text-gray-500">No products selected</span>';
                    } else {
                        productIds.forEach(productId => {
                            const product = this.selectedProducts[productId];
                            const itemTotal = product.price * product.quantity;
                            
                            // สร้าง hidden inputs
                            const productIdInput = document.createElement('input');
                            productIdInput.type = 'hidden';
                            productIdInput.name = `products[${index}][product_id]`;
                            productIdInput.value = productId;
                            form.appendChild(productIdInput);
                            
                            const quantityInput = document.createElement('input');
                            quantityInput.type = 'hidden';
                            quantityInput.name = `products[${index}][quantity]`;
                            quantityInput.value = product.quantity;
                            form.appendChild(quantityInput);
                            
                            html += `<div class="flex justify-between text-gray-700 dark:text-gray-300">
                                <span>${product.name} × ${product.quantity}</span>
                                <strong>฿${itemTotal.toFixed(2)}</strong>
                            </div>`;
                            
                            total += itemTotal;
                            index++;
                        });
                    }
                    
                    summaryDiv.innerHTML = html;
                    totalSpan.textContent = '฿' + total.toFixed(2);
                },
                
                reset() {
                    this.selectedProducts = {};
                    document.querySelectorAll('.product-checkbox').forEach(cb => {
                        cb.checked = false;
                        const row = cb.closest('.product-row');
                        const quantityInput = row.querySelector('.quantity-input');
                        if (quantityInput) {
                            quantityInput.classList.add('hidden');
                            quantityInput.value = 1;
                        }
                    });
                    document.getElementById('customer-select').value = '';
                    this.updateSummary();
                }
            }
        }

        // Event delegation สำหรับ checkboxes และ quantity inputs
        document.addEventListener('DOMContentLoaded', function() {
            const productList = document.getElementById('product-list');
            
            if (productList) {
                productList.addEventListener('change', function(e) {
                    if (e.target.classList.contains('product-checkbox')) {
                        const row = e.target.closest('.product-row');
                        const productId = row.dataset.productId;
                        const modal = document.querySelector('[x-data*="orderModal"]');
                        if (modal && modal.__x) {
                            modal.__x.$data.toggleProduct(productId, e.target);
                        }
                    } else if (e.target.classList.contains('quantity-input')) {
                        const row = e.target.closest('.product-row');
                        const productId = row.dataset.productId;
                        const quantity = e.target.value;
                        const modal = document.querySelector('[x-data*="orderModal"]');
                        if (modal && modal.__x) {
                            modal.__x.$data.updateQuantity(productId, quantity);
                        }
                    }
                });
            }
        });

        // Reset เมื่อปิด modal
        window.addEventListener('close-modal', function(e) {
            setTimeout(() => {
                const modal = document.querySelector('[x-data*="orderModal"]');
                if (modal && modal.__x) {
                    modal.__x.$data.reset();
                }
            }, 100);
        });
    </script>
    @endpush
</x-app-layout>