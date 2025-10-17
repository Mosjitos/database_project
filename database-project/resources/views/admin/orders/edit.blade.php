<x-app-layout>
    <div class="max-w-3xl mx-auto p-8 bg-white dark:bg-gray-800 rounded-xl shadow-md space-y-6">

        <div class="flex justify-between items-center border-b border-[#DBE2EF] pb-4">
            <h1 class="text-2xl font-bold text-[#112D4E] dark:text-[#DBE2EF]">✏️ Edit Order #{{ $order->id }}</h1>
            <a href="{{ route('admin.orders.index') }}"
               class="text-sm text-[#3F72AF] hover:text-[#112D4E] font-semibold border border-[#3F72AF] px-3 py-1.5 rounded">
                ← Back
            </a>
        </div>

        <form method="POST" action="{{ route('admin.orders.update', $order->id) }}" class="space-y-5">
            @csrf
            @method('PATCH')

            <div>
                <label class="block text-sm font-medium text-[#112D4E] dark:text-[#DBE2EF]">Customer</label>
                <input type="text" value="{{ $order->user->name }}" disabled
                       class="w-full rounded-md border border-[#DBE2EF] dark:border-gray-700 dark:bg-gray-700 dark:text-white p-2 mt-1">
            </div>

            <div>
                <label class="block text-sm font-medium text-[#112D4E] dark:text-[#DBE2EF]">Total (฿)</label>
                <input type="number" step="0.01" name="total" value="{{ $order->total }}" required
                       class="w-full rounded-md border border-[#DBE2EF] dark:border-gray-700 dark:bg-gray-700 dark:text-white p-2 mt-1">
            </div>

            <div>
                <label class="block text-sm font-medium text-[#112D4E] dark:text-[#DBE2EF]">Status</label>
                <select name="status"
                        class="w-full rounded-md border border-[#DBE2EF] dark:border-gray-700 dark:bg-gray-700 dark:text-white p-2 mt-1">
                    @foreach (['pending', 'paid', 'complete', 'cancel'] as $status)
                        <option value="{{ $status }}" {{ $order->status === $status ? 'selected' : '' }}>
                            {{ ucfirst($status) }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="flex justify-end gap-3 pt-4">
                <a href="{{ route('admin.orders.index') }}"
                   class="border border-gray-400 text-gray-600 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 px-4 py-2 rounded-lg">
                    Cancel
                </a>
                <button type="submit"
                        class="bg-[#3F72AF] hover:bg-[#112D4E] text-white px-5 py-2 rounded-lg font-semibold transition">
                    💾 Save Changes
                </button>
            </div>
        </form>
    </div>
</x-app-layout>
