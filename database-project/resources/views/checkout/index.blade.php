<x-app-layout>
    <main class="bg-[#112D4E] min-h-screen py-10">
        <div class="max-w-6xl mx-auto px-6">
            {{-- Header Link --}}
            <a href="{{ route('home') }}" class="text-[#3F72AF] hover:text-[#DBE2EF] font-semibold mb-8 block">
                ← View Cart
            </a>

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
                                    class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:border-[#3F72AF] bg-white placeholder-gray-400"
                                    value="{{ Auth::user()->name }}" placeholder="Full Name">
                            </div>

                            <div>
                                <label class="block text-gray-700 font-semibold mb-2">Email :</label>
                                <input type="email" name="email" id="emailInput" required 
                                    style="color: #000 !important;"
                                    class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:border-[#3F72AF] bg-white placeholder-gray-400"
                                    value="{{ Auth::user()->email }}" placeholder="Email">
                            </div>

                            {{-- Payment Information --}}
                            <h3 class="text-xl font-bold text-gray-800 mt-8 mb-6">Payment Information</h3>

                            <div>
                                <label class="block text-gray-700 font-semibold mb-2">Cardholder Name</label>
                                <input type="text" name="cardholder_name" id="cardholderInput" required 
                                    style="color: #000 !important;"
                                    class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:border-[#3F72AF] bg-white placeholder-gray-400"
                                    placeholder="Name on Card">
                            </div>

                            <div>
                                <label class="block text-gray-700 font-semibold mb-2">Card Number</label>
                                <input type="text" name="card_number" id="cardNumberInput" required maxlength="19"
                                    style="color: #000 !important;"
                                    class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:border-[#3F72AF] bg-white placeholder-gray-400"
                                    placeholder="1234 5678 9012 3456" inputmode="numeric">
                            </div>

                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-gray-700 font-semibold mb-2">MM/YY</label>
                                    <input type="text" name="expiry" id="expiryInput" required maxlength="5" placeholder="MM/YY"
                                        style="color: #000 !important;"
                                        class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:border-[#3F72AF] bg-white placeholder-gray-400" inputmode="numeric">
                                </div>
                                <div>
                                    <label class="block text-gray-700 font-semibold mb-2">CVV</label>
                                    <input type="text" name="cvv" id="cvvInput" required maxlength="3" placeholder="123"
                                        style="color: #000 !important;"
                                        class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:border-[#3F72AF] bg-white placeholder-gray-400" inputmode="numeric">
                                </div>
                            </div>

                            <button type="submit" class="w-full bg-[#3F72AF] hover:bg-[#2d5a8a] text-white font-bold py-3 rounded-lg mt-8 transition text-lg">
                                Complete Purchase
                            </button>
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

                        {{-- Cart Items --}}
                        <div class="space-y-4 mb-6 pb-6 border-b-2 border-gray-200">
                            @foreach($cart as $item)
                                <div class="flex gap-3">
                                    <img src="{{ asset('storage/' . ($item['image_url'] ?? 'placeholder.jpg')) }}" 
                                         alt="{{ $item['title'] }}"
                                         class="w-16 h-16 object-cover rounded">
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
                                <span class="font-semibold">฿{{ number_format($subtotal) }}</span>
                            </div>
                            <div class="flex justify-between text-gray-700">
                                <span>Tax 3% :</span>
                                <span class="font-semibold">฿{{ number_format($tax) }}</span>
                            </div>
                            <div class="border-t-2 border-gray-200 pt-3 flex justify-between items-center">
                                <span class="text-lg font-bold text-gray-800">Total :</span>
                                <span class="text-2xl font-bold text-[#3F72AF]">฿{{ number_format($total) }}</span>
                            </div>
                        </div>

                        <button form="checkoutForm" class="w-full bg-[#3F72AF] hover:bg-[#2d5a8a] text-white font-bold py-3 rounded-lg mt-6 transition">
                            Buy Now
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script>
        // Real-time input display
        document.getElementById('nameInput').addEventListener('input', function(e) {
            console.log('Name:', e.target.value);
        });
        
        document.getElementById('emailInput').addEventListener('input', function(e) {
            console.log('Email:', e.target.value);
        });
        
        document.getElementById('cardholderInput').addEventListener('input', function(e) {
            console.log('Cardholder:', e.target.value);
        });
        
        document.getElementById('cardNumberInput').addEventListener('input', function(e) {
            let value = e.target.value.replace(/\s/g, '');
            let formatted = value.match(/.{1,4}/g)?.join(' ') || value;
            e.target.value = formatted;
            console.log('Card:', formatted);
        });
        
        document.getElementById('expiryInput').addEventListener('input', function(e) {
            let value = e.target.value.replace(/[^0-9]/g, '');
            if (value.length >= 2) {
                value = value.slice(0, 2) + '/' + value.slice(2, 4);
            }
            e.target.value = value;
            console.log('Expiry:', value);
        });
        
        document.getElementById('cvvInput').addEventListener('input', function(e) {
            e.target.value = e.target.value.replace(/[^0-9]/g, '');
            console.log('CVV:', e.target.value);
        });
    </script>
</x-app-layout>