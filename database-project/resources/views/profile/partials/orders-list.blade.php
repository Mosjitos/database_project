<div class="p-6 sm:p-8 bg-white dark:bg-gray-800 shadow-lg sm:rounded-xl transition w-full max-w-7xl mx-auto">
    {{-- ---------- Header ---------- --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6 gap-4">
        <h3 class="text-2xl font-semibold text-[#112D4E] dark:text-[#DBE2EF] flex items-center gap-2">
            📦 Your Orders
        </h3>

        {{-- 🔽 Filter Dropdown --}}
        <form method="GET" action="{{ route('profile.edit') }}" class="flex items-center">
            {{-- hidden tab เพื่อคงหน้าเดิม --}}
            <input type="hidden" name="tab" value="orders">

            <label for="status" class="text-sm text-[#112D4E] dark:text-[#DBE2EF] mr-2 font-medium">
                Show:
            </label>
            <select name="status" id="status"
                class="rounded-lg border-[#DBE2EF] text-[#112D4E] dark:text-gray-200 dark:bg-gray-700 focus:ring-[#3F72AF] focus:border-[#3F72AF] text-sm py-1 px-3 transition"
                onchange="this.form.submit()">
                <option value="all" {{ request('status', 'all') === 'all' ? 'selected' : '' }}>All</option>
                <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Completed</option>
                <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
            </select>
        </form>
    </div>

    {{-- ---------- Orders Table ---------- --}}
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
            {{-- ✅ Completed --}}
            @if (request('status', 'all') === 'all' || request('status') === 'completed')
                <tr class="hover:bg-[#F9F7F7] dark:hover:bg-gray-700 transition">
                    <td class="px-5 py-3 text-sm text-gray-800 dark:text-gray-300 font-medium">#1001</td>
                    <td class="px-5 py-3 text-sm text-gray-800 dark:text-gray-300">2025-10-05</td>
                    <td class="px-5 py-3 text-sm text-gray-800 dark:text-gray-300">$49.99</td>
                    <td class="px-5 py-3 text-sm">
                        <span class="px-2.5 py-1 text-green-800 bg-green-100 dark:bg-green-700/30 dark:text-green-300 rounded-full text-xs font-semibold">
                            Completed
                        </span>
                    </td>
                    <td class="px-5 py-3 text-center">
                        <button x-data @click="$dispatch('open-modal', 'order-1001-detail')"
                            class="bg-[#3F72AF] hover:bg-[#112D4E] text-white text-xs font-semibold px-4 py-1.5 rounded-md shadow-md transition">
                            View Details
                        </button>
                    </td>
                </tr>
            @endif

            {{-- ⏳ Pending --}}
            @if (request('status', 'all') === 'all' || request('status') === 'pending')
                <tr class="hover:bg-[#F9F7F7] dark:hover:bg-gray-700 transition">
                    <td class="px-5 py-3 text-sm text-gray-800 dark:text-gray-300 font-medium">#1002</td>
                    <td class="px-5 py-3 text-sm text-gray-800 dark:text-gray-300">2025-09-28</td>
                    <td class="px-5 py-3 text-sm text-gray-800 dark:text-gray-300">$19.99</td>
                    <td class="px-5 py-3 text-sm">
                        <span class="px-2.5 py-1 text-yellow-800 bg-yellow-100 dark:bg-yellow-700/30 dark:text-yellow-300 rounded-full text-xs font-semibold">
                            Pending
                        </span>
                    </td>
                    <td class="px-5 py-3 text-center">
                        <button x-data @click="$dispatch('open-modal', 'order-1002-detail')"
                            class="bg-[#3F72AF] hover:bg-[#112D4E] text-white text-xs font-semibold px-4 py-1.5 rounded-md shadow-md transition">
                            View Details
                        </button>
                    </td>
                </tr>
            @endif
        </tbody>
    </table>
</div>

{{-- ---------- Modal for Order #1001 ---------- --}}
<x-modal name="order-1001-detail" focusable>
    <div class="p-6 bg-white dark:bg-gray-800 rounded-xl">
        <h2 class="text-xl font-semibold text-[#112D4E] dark:text-[#DBE2EF] mb-4">
            🧾 Order #1001 Details
        </h2>
        <div class="bg-[#F9F7F7] dark:bg-gray-700 rounded-lg p-4 space-y-2 text-gray-700 dark:text-gray-300">
            <p><span class="font-semibold">🎮 Game:</span> Elden Ring</p>
            <p><span class="font-semibold">🔑 Key:</span>
                <code class="bg-gray-100 dark:bg-gray-600 px-2 py-1 rounded-md text-sm">ABCD-EFGH-IJKL-MNOP</code>
            </p>
            <p><span class="font-semibold">💰 Price:</span> $49.99</p>
            <p><span class="font-semibold">📅 Date:</span> 2025-10-05</p>
            <p><span class="font-semibold">✅ Status:</span>
                <span class="text-green-700 dark:text-green-400 font-semibold">Completed</span>
            </p>
        </div>
        <div class="mt-6 flex justify-end">
            <x-secondary-button x-on:click="$dispatch('close')"
                class="border border-[#3F72AF] text-[#3F72AF] hover:bg-[#3F72AF] hover:text-white transition">
                Close
            </x-secondary-button>
        </div>
    </div>
</x-modal>
