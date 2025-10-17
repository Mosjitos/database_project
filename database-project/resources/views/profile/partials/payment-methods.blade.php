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
        
        <form action="{{ route('payment-method.store') }}" method="POST" class="space-y-4">
            @csrf
            
            <div>
                <label class="block text-sm font-medium text-[#112D4E] dark:text-[#DBE2EF] mb-1">Cardholder Name</label>
                <input type="text" name="cardholder_name" placeholder="John Doe" required
                    class="w-full border border-[#DBE2EF] dark:border-gray-700 rounded-md px-3 py-2 text-[#112D4E] dark:text-gray-200 dark:bg-gray-700 focus:ring-[#3F72AF] focus:border-[#3F72AF]" />
                @error('cardholder_name')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-[#112D4E] dark:text-[#DBE2EF] mb-1">Card Number</label>
                <input type="text" name="card_number" id="card_number" placeholder="1234 5678 9012 3456" required maxlength="19"
                    class="w-full border border-[#DBE2EF] dark:border-gray-700 rounded-md px-3 py-2 text-[#112D4E] dark:text-gray-200 dark:bg-gray-700 focus:ring-[#3F72AF] focus:border-[#3F72AF]"
                    oninput="formatCardNumber(this)" />

                @error('card_number')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex gap-3">
                <div class="flex-1">
                    <label class="block text-sm font-medium text-[#112D4E] dark:text-[#DBE2EF] mb-1">Expiry Date</label>
                    <input type="text" name="expiry_date" placeholder="MM/YY" required maxlength="5"
                        class="w-full border border-[#DBE2EF] dark:border-gray-700 rounded-md px-3 py-2 text-[#112D4E] dark:text-gray-200 dark:bg-gray-700 focus:ring-[#3F72AF] focus:border-[#3F72AF]" />
                    @error('expiry_date')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="mt-6 flex justify-end gap-3">
                <button type="button" x-on:click="$dispatch('close')"
                    class="border border-[#3F72AF] text-[#3F72AF] hover:bg-[#3F72AF] hover:text-white transition px-4 py-2 rounded-lg">
                    Cancel
                </button>
                <button type="submit"
                    class="bg-[#3F72AF] hover:bg-[#112D4E] text-white font-semibold px-5 py-2 rounded-lg shadow-md transition">
                    Save Card
                </button>
            </div>
        </form>
    </div>

<script>
    function formatCardNumber(input) {
        // ลบทุกช่องว่างออกก่อน
        let value = input.value.replace(/\D/g, '');
        // จัดรูปแบบเป็นกลุ่มละ 4 ตัว เช่น 4111 1111 1111 1111
        input.value = value.replace(/(.{4})/g, '$1 ').trim();
    }
</script>

</x-modal>