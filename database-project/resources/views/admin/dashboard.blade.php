<x-app-layout>
    <div class="max-w-7xl mx-auto p-6 bg-white dark:bg-gray-800 rounded-xl shadow-md">
         {{-- Header --}}
        <div class="flex justify-between items-center mb-8">
            <h1 class="text-3xl font-bold text-[#112D4E] dark:text-[#DBE2EF] flex items-center gap-2">
                👑 Admin Dashboard
            </h1>
            <a href="{{ route('admin.products') }}"
               class="bg-[#3F72AF] hover:bg-[#112D4E] text-white font-semibold px-4 py-2 rounded-md shadow transition">
                🛍 Manage Products
            </a>
        </div>

        {{-- Overview Stats --}}
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
            <div class="bg-[#F9F7F7] dark:bg-gray-800 p-6 rounded-lg shadow">
                <h3 class="text-lg font-semibold text-[#112D4E] dark:text-[#DBE2EF]">📦 Total Products</h3>
                <p class="mt-2 text-3xl font-bold text-[#3F72AF]">152</p>
            </div>
            <div class="bg-[#F9F7F7] dark:bg-gray-800 p-6 rounded-lg shadow">
                <h3 class="text-lg font-semibold text-[#112D4E] dark:text-[#DBE2EF]">🛒 Orders Completed</h3>
                <p class="mt-2 text-3xl font-bold text-green-600">87</p>
            </div>
            <div class="bg-[#F9F7F7] dark:bg-gray-800 p-6 rounded-lg shadow">
                <h3 class="text-lg font-semibold text-[#112D4E] dark:text-[#DBE2EF]">💰 Total Revenue</h3>
                <p class="mt-2 text-3xl font-bold text-yellow-600">$4,890</p>
            </div>
        </div>

        {{-- Recent Orders --}}
        <div class="mt-10 bg-white dark:bg-gray-800 p-6 rounded-lg shadow">
            <h2 class="text-2xl font-semibold text-[#112D4E] dark:text-[#DBE2EF] mb-4">🧾 Recent Orders</h2>
            <table class="min-w-full divide-y divide-[#DBE2EF] dark:divide-gray-700">
                <thead class="bg-[#DBE2EF] dark:bg-gray-900">
                    <tr>
                        <th class="px-4 py-2 text-left text-xs font-semibold text-[#112D4E] uppercase">Order ID</th>
                        <th class="px-4 py-2 text-left text-xs font-semibold text-[#112D4E] uppercase">Customer</th>
                        <th class="px-4 py-2 text-left text-xs font-semibold text-[#112D4E] uppercase">Total</th>
                        <th class="px-4 py-2 text-left text-xs font-semibold text-[#112D4E] uppercase">Status</th>
                    </tr>
                </thead>
                <tbody class="bg-white dark:bg-gray-800 divide-y divide-[#DBE2EF] dark:divide-gray-700">
                    <tr>
                        <td class="px-4 py-2 text-sm text-gray-700 dark:text-gray-300">#2025-1001</td>
                        <td class="px-4 py-2 text-sm text-gray-700 dark:text-gray-300">John Doe</td>
                        <td class="px-4 py-2 text-sm text-gray-700 dark:text-gray-300">$59.99</td>
                        <td class="px-4 py-2 text-sm">
                            <span class="px-2 py-1 text-green-700 bg-green-100 rounded-full text-xs font-semibold">Completed</span>
                        </td>
                    </tr>
                    <tr>
                        <td class="px-4 py-2 text-sm text-gray-700 dark:text-gray-300">#2025-1002</td>
                        <td class="px-4 py-2 text-sm text-gray-700 dark:text-gray-300">Alice Smith</td>
                        <td class="px-4 py-2 text-sm text-gray-700 dark:text-gray-300">$39.99</td>
                        <td class="px-4 py-2 text-sm">
                            <span class="px-2 py-1 text-yellow-700 bg-yellow-100 rounded-full text-xs font-semibold">Pending</span>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>
