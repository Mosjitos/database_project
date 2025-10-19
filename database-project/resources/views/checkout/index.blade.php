<x-app-layout>
    <main class="bg-[#112D4E] min-h-screen py-10">
        <div class="max-w-6xl mx-auto px-6">
            {{-- Header Link --}}
            <a href="{{ route('home') }}" class="text-white hover:text-[#DBE2EF] font-semibold mb-8 block">
                ← View Cart
            </a>

            {{-- Error Messages --}}
            @if ($errors->any())
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-6">
                    <ul class="list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                {{-- Checkout Form --}}
                <div class="lg:col-span-2">
                    {{-- Shipping Information --}}
                    <div class="bg-white rounded-lg p-8 mb-6 shadow-lg">
                        <h2 class="text-2xl font-bold text-gray-800 mb-6">Shipping Information</h2>
                        
                        <form id="checkoutForm" method="POST" action="{{ route('checkout.store') }}" class="space-y-5">
                            @csrf
                            
                            <div>
                                <label class="block text-gray-700 font-semibold mb-2">Name :</label>
                                <input type="text" name="name" id="nameInput" required 
                                    style="color: #000 !important;"
                                    class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:border-[#3F72AF] bg-white placeholder-gray-400 @error('name') border-red-500 @enderror"
                                    value="{{ old('name', Auth::user()->name) }}" placeholder="Full Name">
                                @error('name')
                                    <span class="text-red-500 text-sm">{{ $message }}</span>
                                @enderror
                            </div>

                            <div>
                                <label class="block text-gray-700 font-semibold mb-2">Email :</label>
                                <input type="email" name="email" id="emailInput" required 
                                    style="color: #000 !important;"
                                    class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:border-[#3F72AF] bg-white placeholder-gray-400 @error('email') border-red-500 @enderror"
                                    value="{{ old('email', Auth::user()->email) }}" placeholder="Email">
                                @error('email')
                                    <span class="text-red-500 text-sm">{{ $message }}</span>
                                @enderror
                            </div>

                            {{-- Payment Information --}}
                            <h3 class="text-xl font-bold text-gray-800 mt-8 mb-6">Payment Information</h3>

                            <div>
                                <label class="block text-gray-700 font-semibold mb-2">Cardholder Name</label>
                                <input type="text" name="cardholder_name" id="cardholderInput" required 
                                    style="color: #000 !important;"
                                    class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:border-[#3F72AF] bg-white placeholder-gray-400 @error('cardholder_name') border-red-500 @enderror"
                                    value="{{ old('cardholder_name') }}"
                                    placeholder="Name on Card">
                                @error('cardholder_name')
                                    <span class="text-red-500 text-sm">{{ $message }}</span>
                                @enderror
                            </div>

                            <div>
                                <label class="block text-gray-700 font-semibold mb-2">Card Number</label>
                                <input type="text" name="card_number" id="cardNumberInput" required maxlength="19"
                                    style="color: #000 !important;"
                                    class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:border-[#3F72AF] bg-white placeholder-gray-400 @error('card_number') border-red-500 @enderror"
                                    value="{{ old('card_number') }}"
                                    placeholder="1234 5678 9012 3456" inputmode="numeric">
                                @error('card_number')
                                    <span class="text-red-500 text-sm">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-gray-700 font-semibold mb-2">MM/YY</label>
                                    <input type="text" name="expiry" id="expiryInput" required maxlength="5" placeholder="MM/YY"
                                        style="color: #000 !important;"
                                        class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:border-[#3F72AF] bg-white placeholder-gray-400 @error('expiry') border-red-500 @enderror"
                                        value="{{ old('expiry') }}"
                                        inputmode="numeric">
                                    @error('expiry')
                                        <span class="text-red-500 text-sm">{{ $message }}</span>
                                    @enderror
                                </div>
                                <div>
                                    <label class="block text-gray-700 font-semibold mb-2">CVV</label>
                                    <input type="text" name="cvv" id="cvvInput" required maxlength="3" placeholder="123"
                                        style="color: #000 !important;"
                                        class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:border-[#3F72AF] bg-white placeholder-gray-400 @error('cvv') border-red-500 @enderror"
                                        value="{{ old('cvv') }}"
                                        inputmode="numeric">
                                    @error('cvv')
                                        <span class="text-red-500 text-sm">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                        </form>
                    </div>
                </div>

                {{-- Order Summary --}}
                <div class="lg:col-span-1">
                    <div class="bg-white rounded-lg p-6 sticky top-24 shadow-lg">
                        <h2 class="text-xl font-bold text-gray-800 mb-6">Order Summary</h2>

                        @php
                            $cart = session('cart', []);
                            $subtotal = collect($cart)->sum(fn($i) => ($i['price'] ?? 0) * ($i['quantity'] ?? 1));
                            $tax = $subtotal * 0.03;
                            $total = $subtotal + $tax;
                        @endphp

                        {{-- Check if cart is empty --}}
                        @if(empty($cart))
                            <div class="text-center py-8">
                                <p class="text-gray-500 text-lg mb-4">Your cart is empty</p>
                                <a href="{{ route('home') }}" class="bg-[#3F72AF] text-white px-4 py-2 rounded-lg hover:bg-[#2d5a8a] transition">
                                    Continue Shopping
                                </a>
                            </div>
                        @else
                            {{-- Cart Items --}}
                            <div id="summaryItems" class="space-y-4 mb-6 pb-6 border-b-2 border-gray-200">
                                @foreach($cart as $item)
                                    <div class="flex gap-3">
                                        <img src="{{ asset('storage/' . ($item['image_url'] ?? 'placeholder.jpg')) }}" 
                                             alt="{{ $item['title'] }}"
                                             class="w-16 h-16 object-cover rounded"
                                             onerror="this.src='{{ asset('images/placeholder.jpg') }}'">
                                        <div class="flex-1">
                                            <p class="font-semibold text-gray-800">{{ $item['title'] }} <span class="text-gray-600">x{{ $item['quantity'] }}</span></p>
                                            <p class="text-sm text-red-600 font-bold">฿{{ number_format($item['price']) }}</p>
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            {{-- Totals --}}
                            <div class="space-y-3">
                                <div class="flex justify-between text-gray-700">
                                    <span>Subtotal :</span>
                                    <span id="summarySubtotal" class="font-semibold">฿{{ number_format($subtotal) }}</span>
                                </div>
                                <div class="flex justify-between text-gray-700">
                                    <span>Tax 3% :</span>
                                    <span id="summaryTax" class="font-semibold">฿{{ number_format($tax) }}</span>
                                </div>
                                <div class="border-t-2 border-gray-200 pt-3 flex justify-between items-center">
                                    <span class="text-lg font-bold text-gray-800">Total :</span>
                                    <span id="summaryTotal" class="text-2xl font-bold text-[#3F72AF]">฿{{ number_format($total) }}</span>
                                </div>
                            </div>

                            <button type="submit" form="checkoutForm" onclick="document.getElementById('checkoutForm').dispatchEvent(new Event('submit'))" class="w-full bg-[#3F72AF] hover:bg-[#2d5a8a] text-white font-bold py-3 rounded-lg mt-6 transition disabled:opacity-50 disabled:cursor-not-allowed">
                                Buy Now
                            </button>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script>
        // Load saved form data when page loads
        document.addEventListener('DOMContentLoaded', function() {
            const cardholder = localStorage.getItem('cardholder_name');
            const card = localStorage.getItem('card_number');
            const expiry = localStorage.getItem('expiry');
            const cvv = localStorage.getItem('cvv');

            if (cardholder) document.getElementById('cardholderInput').value = cardholder;
            if (card) {
                let formatted = card.match(/.{1,4}/g)?.join(' ') || card;
                document.getElementById('cardNumberInput').value = formatted;
            }
            if (expiry) document.getElementById('expiryInput').value = expiry;
            if (cvv) document.getElementById('cvvInput').value = cvv;
        });

        // Format Card Number
        document.getElementById('cardNumberInput').addEventListener('input', function(e) {
            let value = e.target.value.replace(/\s/g, '');
            let formatted = value.match(/.{1,4}/g)?.join(' ') || value;
            e.target.value = formatted;
        });
        
        // Format Expiry Date
        document.getElementById('expiryInput').addEventListener('input', function(e) {
            let value = e.target.value.replace(/[^0-9]/g, '');
            if (value.length >= 2) {
                value = value.slice(0, 2) + '/' + value.slice(2, 4);
            }
            e.target.value = value;
        });
        
        // Format CVV (numbers only)
        document.getElementById('cvvInput').addEventListener('input', function(e) {
            e.target.value = e.target.value.replace(/[^0-9]/g, '');
        });

        // When form submits, handle via AJAX and show modal
        document.getElementById('checkoutForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const cardNumber = document.getElementById('cardNumberInput').value;
            document.getElementById('cardNumberInput').value = cardNumber.replace(/\s/g, '');
            
            // บันทึกข้อมูล payment ก่อน submit
            localStorage.setItem('cardholder_name', document.getElementById('cardholderInput').value);
            localStorage.setItem('card_number', cardNumber.replace(/\s/g, ''));
            localStorage.setItem('expiry', document.getElementById('expiryInput').value);
            localStorage.setItem('cvv', document.getElementById('cvvInput').value);

            // Submit form via AJAX
            const formData = new FormData(this);
            
            fetch('{{ route("checkout.store") }}', {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showOrderConfirmedModal(data.order_id);
                } else {
                    alert('Error: ' + (data.error || 'Unknown error'));
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Error submitting form');
            });
        });

        function showOrderConfirmedModal(orderId) {
            const modal = document.createElement('div');
            modal.id = 'orderConfirmedModal';
            modal.className = 'fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4';
            modal.innerHTML = `
                <div class="bg-white rounded-lg max-w-md w-full shadow-2xl">
                    <div class="p-8">
                        <div class="text-center mb-6">
                            <div class="w-16 h-16 bg-green-500 rounded-full flex items-center justify-center mx-auto mb-4">
                                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                </svg>
                            </div>
                            
                            <h2 class="text-2xl font-bold text-gray-800 mb-2">Order Confirmed</h2>
                            <p class="text-gray-600">Thank you for your purchase.</p>
                        </div>
                        
                        <div class="bg-gray-100 rounded-lg p-4 mb-6">
                            <p class="text-gray-600 text-sm">Order ID</p>
                            <p class="text-2xl font-bold text-gray-800">#ORD${orderId}</p>
                        </div>
                        
                        <button onclick="closeOrderModal()" class="w-full bg-[#3F72AF] hover:bg-[#2d5a8a] text-white font-bold py-3 rounded-lg transition">
                            Continue Shopping
                        </button>
                    </div>
                </div>
            `;

            document.body.appendChild(modal);
            document.body.style.overflow = 'hidden';
        }

        function closeOrderModal() {
            const modal = document.getElementById('orderConfirmedModal');
            if (modal) {
                modal.remove();
            }
            document.body.style.overflow = 'auto';
            // Redirect ไปหน้า Home
            window.location.href = '{{ route("home") }}';
        }
    </script>
</x-app-layout>