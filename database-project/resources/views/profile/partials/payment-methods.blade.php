<section class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-md">
    {{-- ---------- Header ---------- --}}
    <div class="flex justify-between items-center mb-6">
        <h3 class="text-2xl font-semibold text-[#112D4E] dark:text-[#DBE2EF] flex items-center gap-2">
            💳 Your Cards
        </h3>
        <button
            x-data
            @click="$dispatch('open-modal', 'add-card-modal')"
            class="bg-[#3F72AF] hover:bg-[#112D4E] text-white text-sm font-semibold px-4 py-2 rounded-lg shadow-md transition">
            + Add Card
        </button>
    </div>

    {{-- ---------- Card List ---------- --}}
    @if($paymentMethods->isEmpty())
        <div class="text-center py-12">
            <p class="text-gray-500 dark:text-gray-400 text-lg">No payment methods saved yet.</p>
            <button
                x-data
                @click="$dispatch('open-modal', 'add-card-modal')"
                class="mt-4 inline-block bg-[#3F72AF] hover:bg-[#112D4E] text-white font-semibold px-5 py-2 rounded-lg shadow-md transition">
                Add Your First Card
            </button>
        </div>
    @else
        <div class="space-y-4">
            @foreach($paymentMethods as $method)
                <div class="p-5 border border-[#DBE2EF] dark:border-gray-700 rounded-xl flex items-center justify-between bg-[#F9F7F7] dark:bg-gray-700/40 hover:shadow-md transition">
                    <div class="flex items-center gap-3">
                        @php
                            try {
                                $decryptedNumber = \Illuminate\Support\Facades\Crypt::decryptString($method->card_number);
                            } catch (Exception $e) {
                                $decryptedNumber = '************0000';
                            }

                            $lastFour = substr(preg_replace('/\D/', '', $decryptedNumber), -4);
                            $maskedNumber = '**** **** **** ' . $lastFour;

                            $cardLogo = match(true) {
                                str_starts_with($decryptedNumber, '4') => 'https://upload.wikimedia.org/wikipedia/commons/0/04/Visa.svg',
                                str_starts_with($decryptedNumber, '5') => 'https://upload.wikimedia.org/wikipedia/commons/a/a4/Mastercard_2019_logo.svg',
                                default => 'https://upload.wikimedia.org/wikipedia/commons/0/04/Visa.svg'
                            };

                            try {
                                $expiry = \Illuminate\Support\Facades\Crypt::decryptString($method->expiry_date);
                            } catch (Exception $e) {
                                $expiry = '??/??';
                            }
                        @endphp

                        <img src="{{ $cardLogo }}" alt="Card" class="h-6 w-auto">
                        <div>
                            <p class="text-sm text-[#112D4E] dark:text-gray-200 font-semibold">
                                {{ $maskedNumber }}
                            </p>
                            <p class="text-xs text-gray-500 dark:text-gray-400">
                                {{ $method->cardholder_name }} • Expires {{ $expiry }}
                            </p>
                        </div>
                    </div>
                    
                    <form action="{{ route('payment-method.delete', $method->id) }}" method="POST" style="display: inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" onclick="return confirm('Are you sure you want to delete this card?')"
                            class="text-red-500 hover:text-red-700 text-sm font-semibold border border-red-400 dark:border-red-500 px-3 py-1 rounded-md transition">
                            Remove
                        </button>
                    </form>
                </div>
            @endforeach
        </div>
    @endif
</section>

{{-- ---------- Add Card Modal ---------- --}}
<x-modal name="add-card-modal" focusable>
    <div class="p-6 bg-white dark:bg-gray-800 rounded-xl w-full max-w-md mx-auto">
        <h2 class="text-xl font-semibold text-[#112D4E] dark:text-[#DBE2EF] mb-4">➕ Add New Card</h2>
        
        <form action="{{ route('payment-method.store') }}" method="POST" class="space-y-4" onsubmit="return syncFormData()">
            @csrf
            
            {{-- Cardholder Name --}}
            <div>
                <label class="block text-sm font-medium text-[#112D4E] dark:text-[#DBE2EF] mb-1">
                    Cardholder Name *
                </label>
                <input type="text" name="cardholder_name" placeholder="John Doe" required
                    class="w-full border border-[#DBE2EF] dark:border-gray-700 rounded-md px-3 py-2 text-[#112D4E] dark:text-gray-200 dark:bg-gray-700 focus:ring-[#3F72AF] focus:border-[#3F72AF]" />
                @error('cardholder_name')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Card Number --}}
            <div>
                <label class="block text-sm font-medium text-[#112D4E] dark:text-[#DBE2EF] mb-1">
                    Card Number *
                </label>
                <input type="text" id="card_number_display" placeholder="1234 5678 9012 3456" required maxlength="19"
                    class="w-full border border-[#DBE2EF] dark:border-gray-700 rounded-md px-3 py-2 text-[#112D4E] dark:text-gray-200 dark:bg-gray-700 focus:ring-[#3F72AF] focus:border-[#3F72AF]"
                    oninput="formatCardNumber(this)" />
                <input type="hidden" name="card_number" id="card_number" />
                @error('card_number')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Expiry Date & CVV --}}
            <div class="flex gap-3">
                <div class="flex-1">
                    <label class="block text-sm font-medium text-[#112D4E] dark:text-[#DBE2EF] mb-1">
                        Expiry Date *
                    </label>
                    <input type="text" id="expiry_date_display" placeholder="MM/YY" required maxlength="5"
                        class="w-full border border-[#DBE2EF] dark:border-gray-700 rounded-md px-3 py-2 text-[#112D4E] dark:text-gray-200 dark:bg-gray-700 focus:ring-[#3F72AF] focus:border-[#3F72AF]"
                        oninput="formatExpiry(this)" />
                    <input type="hidden" name="expiry_date" id="expiry_date" />
                    @error('expiry_date')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
                
                <div class="flex-1">
                    <label class="block text-sm font-medium text-[#112D4E] dark:text-[#DBE2EF] mb-1">
                        CVV *
                    </label>
                    <input type="text" name="cvv" id="cvv" placeholder="123" required maxlength="4"
                        class="w-full border border-[#DBE2EF] dark:border-gray-700 rounded-md px-3 py-2 text-[#112D4E] dark:text-gray-200 dark:bg-gray-700 focus:ring-[#3F72AF] focus:border-[#3F72AF]"
                        oninput="formatCVV(this)" />
                    @error('cvv')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            {{-- Security Note --}}
            <div class="bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 rounded-lg p-3">
                <p class="text-xs text-blue-700 dark:text-blue-300 flex items-start gap-2">
                    <svg class="w-4 h-4 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                    </svg>
                    <span>Your card information is encrypted and stored securely.</span>
                </p>
            </div>

            {{-- Buttons --}}
            <div class="mt-6 flex justify-end gap-3 border-t border-[#DBE2EF] dark:border-gray-700 pt-4">
                <button type="button" x-on:click="$dispatch('close')"
                    class="border border-[#3F72AF] text-[#3F72AF] hover:bg-[#3F72AF] hover:text-white transition px-4 py-2 rounded-lg font-semibold">
                    Cancel
                </button>
                <button type="submit"
                    class="bg-[#3F72AF] hover:bg-[#112D4E] text-white font-semibold px-5 py-2 rounded-lg shadow-md transition">
                    💾 Save Card
                </button>
            </div>
        </form>
    </div>
</x-modal>

<script>
    // Sync data before form submit
    function syncFormData() {
        let cardDisplay = document.getElementById('card_number_display');
        let cardHidden = document.getElementById('card_number');
        let expiryDisplay = document.getElementById('expiry_date_display');
        let expiryHidden = document.getElementById('expiry_date');
        
        // Remove spaces from card number
        cardHidden.value = cardDisplay.value.replace(/\s/g, '');
        
        // Copy expiry date
        expiryHidden.value = expiryDisplay.value;
        
        return true; // Allow form submission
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
</script>