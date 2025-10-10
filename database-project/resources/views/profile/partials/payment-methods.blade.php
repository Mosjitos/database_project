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
    <div class="space-y-4">
        {{-- 💙 Card 1 --}}
        <div
            class="p-5 border border-[#DBE2EF] dark:border-gray-700 rounded-xl flex items-center justify-between bg-[#F9F7F7] dark:bg-gray-700/40 hover:shadow-md transition">
            <div class="flex items-center gap-3">
                <img src="https://upload.wikimedia.org/wikipedia/commons/0/04/Visa.svg" alt="Visa" class="h-6 w-auto">
                <div>
                    <p class="text-sm text-[#112D4E] dark:text-gray-200 font-semibold">Visa ending in 1234</p>
                    <p class="text-xs text-gray-500 dark:text-gray-400">Expires 08/27</p>
                </div>
            </div>
            <button
                class="text-red-500 hover:text-red-700 text-sm font-semibold border border-red-400 dark:border-red-500 px-3 py-1 rounded-md transition">
                Remove
            </button>
        </div>

        {{-- 💳 Card 2 --}}
        <div
            class="p-5 border border-[#DBE2EF] dark:border-gray-700 rounded-xl flex items-center justify-between bg-[#F9F7F7] dark:bg-gray-700/40 hover:shadow-md transition">
            <div class="flex items-center gap-3">
                <img src="https://upload.wikimedia.org/wikipedia/commons/a/a4/Mastercard_2019_logo.svg" alt="MasterCard" class="h-6 w-auto">
                <div>
                    <p class="text-sm text-[#112D4E] dark:text-gray-200 font-semibold">Mastercard ending in 5678</p>
                    <p class="text-xs text-gray-500 dark:text-gray-400">Expires 11/26</p>
                </div>
            </div>
            <button
                class="text-red-500 hover:text-red-700 text-sm font-semibold border border-red-400 dark:border-red-500 px-3 py-1 rounded-md transition">
                Remove
            </button>
        </div>
    </div>
</section>

{{-- ---------- Add Card Modal ---------- --}}
<x-modal name="add-card-modal" focusable>
    <div class="p-6 bg-white dark:bg-gray-800 rounded-xl w-full max-w-md mx-auto">
        <h2 class="text-xl font-semibold text-[#112D4E] dark:text-[#DBE2EF] mb-4">➕ Add New Card</h2>
        <form class="space-y-4">
            <div>
                <label class="block text-sm font-medium text-[#112D4E] dark:text-[#DBE2EF] mb-1">Cardholder Name</label>
                <input type="text" placeholder="John Doe"
                    class="w-full border border-[#DBE2EF] dark:border-gray-700 rounded-md px-3 py-2 text-[#112D4E] dark:text-gray-200 dark:bg-gray-700 focus:ring-[#3F72AF] focus:border-[#3F72AF]" />
            </div>
            <div>
                <label class="block text-sm font-medium text-[#112D4E] dark:text-[#DBE2EF] mb-1">Card Number</label>
                <input type="text" placeholder="XXXX XXXX XXXX XXXX"
                    class="w-full border border-[#DBE2EF] dark:border-gray-700 rounded-md px-3 py-2 text-[#112D4E] dark:text-gray-200 dark:bg-gray-700 focus:ring-[#3F72AF] focus:border-[#3F72AF]" />
            </div>
            <div class="flex gap-3">
                <div class="flex-1">
                    <label class="block text-sm font-medium text-[#112D4E] dark:text-[#DBE2EF] mb-1">Expiry Date</label>
                    <input type="text" placeholder="MM/YY"
                        class="w-full border border-[#DBE2EF] dark:border-gray-700 rounded-md px-3 py-2 text-[#112D4E] dark:text-gray-200 dark:bg-gray-700 focus:ring-[#3F72AF] focus:border-[#3F72AF]" />
                </div>
                <div class="flex-1">
                    <label class="block text-sm font-medium text-[#112D4E] dark:text-[#DBE2EF] mb-1">CVV</label>
                    <input type="password" placeholder="123"
                        class="w-full border border-[#DBE2EF] dark:border-gray-700 rounded-md px-3 py-2 text-[#112D4E] dark:text-gray-200 dark:bg-gray-700 focus:ring-[#3F72AF] focus:border-[#3F72AF]" />
                </div>
            </div>
            <div class="mt-6 flex justify-end gap-3">
                <x-secondary-button x-on:click="$dispatch('close')"
                    class="border border-[#3F72AF] text-[#3F72AF] hover:bg-[#3F72AF] hover:text-white transition">
                    Cancel
                </x-secondary-button>
                <x-primary-button
                    class="bg-[#3F72AF] hover:bg-[#112D4E] text-white font-semibold px-5 py-2 rounded-lg shadow-md">
                    Save Card
                </x-primary-button>
            </div>
        </form>
    </div>
</x-modal>
