<!-- Cart Sidebar Component -->
<div id="cartSidebar" class="fixed top-0 right-0 w-96 h-full bg-white shadow-2xl transform translate-x-full transition-transform duration-300 z-50 flex flex-col">
    <!-- Header -->
    <div class="p-4 border-b-2 border-gray-200 flex justify-between items-center bg-white">
        <h2 class="text-xl font-bold flex items-center gap-2 text-gray-800">
            🛒 My Cart
            @php 
                $cart = session('cart', []); 
                $cartCount = collect($cart)->sum('quantity');
            @endphp
            <span id="cartCountBadge" class="bg-red-600 text-white text-xs font-bold rounded-full px-2 py-1 w-6 h-6 flex items-center justify-center">
                {{ $cartCount }}
            </span>
        </h2>
        <a href="{{ route('home') }}" class="text-gray-400 hover:text-gray-600 text-3xl font-light leading-none">×</a>
    </div>

    <!-- Cart Items -->
    <div id="cartItemsContainer" class="flex-1 overflow-y-auto border-b border-gray-200">
        @if(count($cart) > 0)
            @foreach($cart as $item)
                <div class="cart-item flex gap-4 p-4 border-b border-gray-100" data-product-id="{{ $item['id'] }}">
                    <!-- Product Image -->
                    <div class="relative flex-shrink-0">
                        @if(!empty($item['image_url']))
                            <img src="{{ asset($item['image_url']) }}" 
                                 alt="{{ $item['name'] ?? $item['title'] ?? 'Product' }}" 
                                 class="w-20 h-20 object-cover rounded">
                        @else
                            <div class="w-20 h-20 bg-gray-200 dark:bg-gray-700 rounded flex items-center justify-center">
                                <span class="text-xs text-gray-500">🎮</span>
                            </div>
                        @endif

                        @if(!empty($item['discount']))
                            <span class="absolute top-1 right-1 bg-blue-600 text-white text-xs font-bold px-1.5 py-0.5 rounded">
                                {{ $item['discount'] }}% OFF
                            </span>
                        @endif
                    </div>
                    
                    <!-- Product Details & Controls -->
                    <div class="flex-1">
                        <h3 class="font-bold text-gray-800 text-base">{{ $item['title'] ?? $item['name'] }}</h3>
                        
                        <!-- Price -->
                        <div class="mt-1">
                            @if(!empty($item['original_price']))
                                <p class="text-xs text-gray-400 line-through">
                                    ฿{{ number_format((float)$item['original_price'], 2, '.', ',') }}
                                </p>
                            @endif
                            <p class="text-base font-bold text-red-600">
                                ฿{{ number_format((float)$item['price'], 2, '.', ',') }}
                            </p>
                        </div>
                        
                        <!-- Quantity Controls - Circular Buttons -->
                        <div class="flex items-center gap-3 mt-3">
                            <button onclick="updateCart({{ $item['id'] }}, 'increase')" 
                               class="bg-white border-2 border-gray-300 hover:bg-gray-100 text-gray-600 font-bold rounded-full w-6 h-6 flex items-center justify-center text-lg transition">
                                +
                            </button>
                            <span class="item-quantity text-gray-800 font-semibold min-w-[20px] text-center">{{ $item['quantity'] }}</span>
                            <button onclick="updateCart({{ $item['id'] }}, 'decrease')" 
                               class="bg-white border-2 border-gray-300 hover:bg-gray-100 text-gray-600 font-bold rounded-full w-6 h-6 flex items-center justify-center text-lg transition">
                                −
                            </button>
                            <button onclick="updateCart({{ $item['id'] }}, 'remove')" 
                               class="ml-auto text-gray-400 hover:text-red-600 transition text-lg">
                                🗑️
                            </button>
                        </div>
                    </div>
                </div>
            @endforeach
        @else
            <p id="emptyMessage" class="text-gray-500 text-center py-12">Your cart is empty</p>
        @endif
    </div>
    
    <!-- Total & Checkout -->
    <div class="p-4 bg-white space-y-4">
        @php
            $subtotal = collect($cart)->sum(fn($i) => ((float)($i['price'] ?? 0)) * ((int)($i['quantity'] ?? 1)));
        @endphp
        <div>
            <p class="text-lg font-bold text-gray-800">
                Total : <span id="totalPrice">฿{{ number_format($subtotal, 2, '.', ',') }}</span>
            </p>
        </div>
        <a href="{{ route('checkout.create') }}" 
           class="block w-full bg-[#3F72AF] hover:bg-[#2d5a8a] text-white font-bold py-3 rounded-lg text-center transition text-base">
            CheckOut
        </a>
    </div>
</div>

<!-- Cart Overlay -->
<div id="cartOverlay" class="fixed inset-0 bg-black bg-opacity-50 hidden z-40" onclick="toggleCart()"></div>

<script>
    // ฟังก์ชันช่วยแปลงตัวเลขเป็นสกุลเงินไทยแบบ 2 ตำแหน่ง
    function formatThaiCurrency(number) {
        return new Intl.NumberFormat('th-TH', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        }).format(number);
    }

    function toggleCart() {
        const sidebar = document.getElementById('cartSidebar');
        const overlay = document.getElementById('cartOverlay');
        sidebar.classList.toggle('translate-x-full');
        overlay.classList.toggle('hidden');
    }

    function updateCart(productId, action) {
        let url = '';
        
        if (action === 'increase') {
            url = "{{ url('/cart/increase') }}/" + productId;
        } else if (action === 'decrease') {
            url = "{{ url('/cart/decrease') }}/" + productId;
        } else if (action === 'remove') {
            url = "{{ url('/cart/remove') }}/" + productId;
        }

        fetch(url, {
            method: 'GET',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                updateCartDisplay(data.cart);
            }
        })
        .catch(error => console.error('Error:', error));
    }

    function updateCartDisplay(cart) {
        const container = document.getElementById('cartItemsContainer');
        const totalPrice = document.getElementById('totalPrice');
        const cartCountBadge = document.getElementById('cartCountBadge');
        
        let total = 0;
        let totalCount = 0;
        let html = '';

        if (cart.length === 0) {
            container.innerHTML = '<p id="emptyMessage" class="text-gray-500 text-center py-12">Your cart is empty</p>';
            totalPrice.textContent = '฿0.00';
            cartCountBadge.textContent = '0';
            return;
        }

        cart.forEach(item => {
            let imageUrl = item.image_url || '';
            html += `
                <div class="cart-item flex gap-4 p-4 border-b border-gray-100" data-product-id="${item.id}">
                    <div class="relative flex-shrink-0">
                        ${imageUrl ? `<img src="${imageUrl}" alt="${item.title}" class="w-20 h-20 object-cover rounded">` : '<div class="w-20 h-20 bg-gray-200 rounded flex items-center justify-center"><span class="text-xs text-gray-500">🎮</span></div>'}
                        ${item.discount ? `<span class="absolute top-1 right-1 bg-blue-600 text-white text-xs font-bold px-1.5 py-0.5 rounded">${item.discount}% OFF</span>` : ''}
                    </div>
                    <div class="flex-1">
                        <h3 class="font-bold text-gray-800 text-base">${item.title}</h3>
                        <div class="mt-1">
                            ${item.original_price ? `<p class="text-xs text-gray-400 line-through">฿${formatThaiCurrency(item.original_price)}</p>` : ''}
                            <p class="text-base font-bold text-red-600">฿${formatThaiCurrency(item.price)}</p>
                        </div>
                        <div class="flex items-center gap-3 mt-3">
                            <button onclick="updateCart(${item.id}, 'increase')" 
                               class="bg-white border-2 border-gray-300 hover:bg-gray-100 text-gray-600 font-bold rounded-full w-6 h-6 flex items-center justify-center text-lg transition">+</button>
                            <span class="item-quantity text-gray-800 font-semibold min-w-[20px] text-center">${item.quantity}</span>
                            <button onclick="updateCart(${item.id}, 'decrease')" 
                               class="bg-white border-2 border-gray-300 hover:bg-gray-100 text-gray-600 font-bold rounded-full w-6 h-6 flex items-center justify-center text-lg transition">−</button>
                            <button onclick="updateCart(${item.id}, 'remove')" 
                               class="ml-auto text-gray-400 hover:text-red-600 transition text-lg">🗑️</button>
                        </div>
                    </div>
                </div>
            `;
            total += item.price * item.quantity;
            totalCount += item.quantity;
        });

        container.innerHTML = html;
        totalPrice.textContent = '฿' + formatThaiCurrency(total);
        cartCountBadge.textContent = totalCount;
    }
</script>