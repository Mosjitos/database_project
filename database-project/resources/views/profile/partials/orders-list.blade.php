<section class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-md">
    <header class="mb-6 border-b border-[#DBE2EF] pb-3 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <h2 class="text-2xl font-semibold text-[#112D4E] dark:text-[#DBE2EF] flex items-center gap-2">
            📦 Your Orders
        </h2>

        <form method="GET" action="{{ route('profile.edit') }}" class="flex items-center">
            <input type="hidden" name="tab" value="orders">
            <label for="status" class="text-sm text-[#112D4E] dark:text-[#DBE2EF] mr-2 font-medium">Show:</label>
            <select name="status" id="status"
                class="rounded-lg border-[#DBE2EF] text-[#112D4E] dark:text-gray-200 dark:bg-gray-700 focus:ring-[#3F72AF] focus:border-[#3F72AF] text-sm py-1 px-3 transition"
                onchange="this.form.submit()">
                <option value="all" {{ request('status', 'all') === 'all' ? 'selected' : '' }}>All</option>
                <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Completed</option>
                <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
            </select>
        </form>
    </header>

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
            <tr class="hover:bg-[#F9F7F7] dark:hover:bg-gray-700 transition">
                <td class="px-5 py-3 text-sm text-gray-800 dark:text-gray-300 font-medium">#1001</td>
                <td class="px-5 py-3 text-sm text-gray-800 dark:text-gray-300">2025-10-05</td>
                <td class="px-5 py-3 text-sm text-gray-800 dark:text-gray-300">$49.99</td>
                <td class="px-5 py-3 text-sm">
                    <span class="px-2.5 py-1 text-green-800 bg-green-100 dark:bg-green-700/30 dark:text-green-300 rounded-full text-xs font-semibold">Completed</span>
                </td>
                <td class="px-5 py-3 text-center">
                    <button x-data @click="$dispatch('open-modal', 'order-1001-detail')"
                        class="bg-[#3F72AF] hover:bg-[#112D4E] text-white text-xs font-semibold px-4 py-1.5 rounded-md shadow-md transition">
                        View Details
                    </button>
                </td>
            </tr>
        </tbody>
    </table>
</section>
