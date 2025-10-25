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
                                    class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:border-[#3F72AF] bg-white placeholder-gray-400"
                                    value="{{ old('name', Auth::user()->name) }}" placeholder="Full Name">
                            </div>

                            <div>
                                <label class="block text-gray-700 font-semibold mb-2">Email :</label>
                                <input type="email" name="email" id="emailInput" required 
                                    style="color: #000 !important;"
                                    class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:border-[#3F72AF] bg-white placeholder-gray-400"
                                    value="{{ old('email', Auth::user()->email) }}" placeholder="Email">
                            </div>

                            {{-- Payment Information --}}
                            <h3 class="text-xl font-bold text-gray-800 mt-8 mb-6">Payment Information</h3>

                            @php
                                $savedCards = Auth::user()->paymentMethods ?? collect();
                            @endphp

                            @if($savedCards->isNotEmpty())
                                {{-- Payment Method Selection --}}
                                <div class="mb-6">
                                    <label class="block text-gray-700 font-semibold mb-3">Select Payment Method</label>
                                    
                                    <div class="space-y-3">
                                        @foreach($savedCards as $index => $card)
                                            @php
                                                try {
                                                    $decryptedNumber = \Illuminate\Support\Facades\Crypt::decryptString($card->card_number);
                                                    $lastFour = substr(preg_replace('/\D/', '', $decryptedNumber), -4);
                                                    $maskedNumber = '**** **** **** ' . $lastFour;
                                                    
                                                    $cardLogo = match(true) {
                                                        str_starts_with($decryptedNumber, '4') => 'https://upload.wikimedia.org/wikipedia/commons/0/04/Visa.svg',
                                                        str_starts_with($decryptedNumber, '5') => 'https://upload.wikimedia.org/wikipedia/commons/a/a4/Mastercard_2019_logo.svg',
                                                        default => 'https://upload.wikimedia.org/wikipedia/commons/0/04/Visa.svg'
                                                    };
                                                    
                                                    $expiry = \Illuminate\Support\Facades\Crypt::decryptString($card->expiry_date);
                                                } catch (Exception $e) {
                                                    $maskedNumber = '**** **** **** 0000';
                                                    $cardLogo = 'https://upload.wikimedia.org/wikipedia/commons/0/04/Visa.svg';
                                                    $expiry = '??/??';
                                                }
                                            @endphp
                                            
                                            <label class="flex items-center p-4 border-2 rounded-lg cursor-pointer transition hover:border-[#3F72AF] has-[:checked]:border-[#3F72AF] has-[:checked]:bg-blue-50">
                                                <input type="radio" name="payment_method_id" value="{{ $card->id }}" 
                                                    {{ $index === 0 ? 'checked' : '' }}
                                                    onchange="togglePaymentMethod('saved')"
                                                    class="w-4 h-4 text-[#3F72AF] focus:ring-[#3F72AF]">
                                                <img src="{{ $cardLogo }}" alt="Card" class="h-6 w-auto mx-3">
                                                <div class="flex-1">
                                                    <p class="font-semibold text-gray-800">{{ $maskedNumber }}</p>
                                                    <p class="text-sm text-gray-600">{{ $card->cardholder_name }} • Expires {{ $expiry }}</p>
                                                </div>
                                            </label>
                                        @endforeach

                                        {{-- Add New Card Option --}}
                                        <label class="flex items-center p-4 border-2 rounded-lg cursor-pointer transition hover:border-[#3F72AF] has-[:checked]:border-[#3F72AF] has-[:checked]:bg-blue-50">
                                            <input type="radio" name="payment_method_id" value="new" 
                                                onchange="togglePaymentMethod('new')"
                                                class="w-4 h-4 text-[#3F72AF] focus:ring-[#3F72AF]">
                                            <div class="ml-3">
                                                <p class="font-semibold text-gray-800">💳 Add New Card</p>
                                                <p class="text-sm text-gray-600">Use a different payment method</p>
                                            </div>
                                        </label>
                                    </div>
                                </div>
                            @endif

                            {{-- New Card Form (Hidden by default if saved cards exist) --}}
                            <div id="newCardForm" class="{{ $savedCards->isNotEmpty() ? 'hidden' : '' }} space-y-5 p-4 border-2 border-dashed border-gray-300 rounded-lg">
                                <div>
                                    <label class="block text-gray-700 font-semibold mb-2">Cardholder Name</label>
                                    <input type="text" name="cardholder_name" id="cardholderInput"
                                        style="color: #000 !important;"
                                        class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:border-[#3F72AF] bg-white placeholder-gray-400"
                                        placeholder="Name on Card">
                                </div>

                                <div>
                                    <label class="block text-gray-700 font-semibold mb-2">Card Number</label>
                                    <input type="text" id="cardNumberDisplay" maxlength="19"
                                        style="color: #000 !important;"
                                        class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:border-[#3F72AF] bg-white placeholder-gray-400"
                                        placeholder="1234 5678 9012 3456"
                                        oninput="formatCardNumber(this)" inputmode="numeric">
                                    <input type="hidden" name="card_number" id="cardNumberInput">
                                </div>

                                <div class="grid grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-gray-700 font-semibold mb-2">MM/YY</label>
                                        <input type="text" id="expiryDisplay" maxlength="5" placeholder="MM/YY"
                                            style="color: #000 !important;"
                                            class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:border-[#3F72AF] bg-white placeholder-gray-400"
                                            oninput="formatExpiry(this)" inputmode="numeric">
                                        <input type="hidden" name="expiry" id="expiryInput">
                                    </div>
                                    <div>
                                        <label class="block text-gray-700 font-semibold mb-2">CVV</label>
                                        <input type="text" name="cvv" id="cvvInput" maxlength="3" placeholder="123"
                                            style="color: #000 !important;"
                                            class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:border-[#3F72AF] bg-white placeholder-gray-400"
                                            oninput="formatCVV(this)" inputmode="numeric">
                                    </div>
                                </div>

                                <div class="flex items-start gap-2 bg-blue-50 p-3 rounded-lg">
                                    <input type="checkbox" name="save_card" id="saveCardCheckbox" class="mt-1">
                                    <label for="saveCardCheckbox" class="text-sm text-gray-700">
                                        Save this card for future purchases
                                    </label>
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
                            <div class="space-y-4 mb-6 pb-6 border-b-2 border-gray-200">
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

                            <button type="submit" form="checkoutForm" class="w-full bg-[#3F72AF] hover:bg-[#2d5a8a] text-white font-bold py-3 rounded-lg mt-6 transition">
                                Buy Now
                            </button>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script>
        // Toggle between saved card and new card form
        function togglePaymentMethod(type) {
            const newCardForm = document.getElementById('newCardForm');
            const cardholderInput = document.getElementById('cardholderInput');
            const cardNumberDisplay = document.getElementById('cardNumberDisplay');
            const expiryDisplay = document.getElementById('expiryDisplay');
            const cvvInput = document.getElementById('cvvInput');
            
            if (type === 'new') {
                newCardForm.classList.remove('hidden');
                // Make fields required
                cardholderInput.required = true;
                cardNumberDisplay.required = true;
                expiryDisplay.required = true;
                cvvInput.required = true;
            } else {
                newCardForm.classList.add('hidden');
                // Make fields optional
                cardholderInput.required = false;
                cardNumberDisplay.required = false;
                expiryDisplay.required = false;
                cvvInput.required = false;
            }
        }

        // Format Card Number: 1234 5678 9012 3456
        function formatCardNumber(input) {
            let value = input.value.replace(/\D/g, '');
            input.value = value.replace(/(.{4})/g, '$1 ').trim();
        }
        
        // Format Expiry: MM/YY
        function formatExpiry(input) {
            let value = input.value.replace(/\D/g, '');
            if (value.length >= 2) {
                input.value = value.substring(0, 2) + '/' + value.substring(2, 4);
            } else {
                input.value = value;
            }
        }
        
        // Format CVV: Only numbers
        function formatCVV(input) {
            input.value = input.value.replace(/\D/g, '');
        }

        // Sync data before form submit
        function syncFormData() {
            const cardDisplay = document.getElementById('cardNumberDisplay');
            const cardHidden = document.getElementById('cardNumberInput');
            const expiryDisplay = document.getElementById('expiryDisplay');
            const expiryHidden = document.getElementById('expiryInput');
            
            if (cardDisplay && cardHidden) {
                cardHidden.value = cardDisplay.value.replace(/\s/g, '');
            }
            
            if (expiryDisplay && expiryHidden) {
                expiryHidden.value = expiryDisplay.value;
            }
            
            return true;
        }

        // Form submission
        document.getElementById('checkoutForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Sync form data first
            syncFormData();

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
            window.location.href = '{{ route("home") }}';
        }
    </script>
</x-app-layout>