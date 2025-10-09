<x-app-layout>
  

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            {{-- Navbar Tabs --}}
            <div class="bg-white dark:bg-gray-800 shadow sm:rounded-lg">
                <nav class="flex space-x-4 p-4">
                    <a href="{{ route('profile.edit', ['tab' => 'info']) }}"
                       class="{{ request('tab', 'info') === 'info' ? 'text-indigo-600 font-semibold' : 'text-gray-600 dark:text-gray-400 hover:text-indigo-400' }}">
                       🧍 Profile Information
                    </a>
                    <a href="{{ route('profile.edit', ['tab' => 'orders']) }}"
                       class="{{ request('tab') === 'orders' ? 'text-indigo-600 font-semibold' : 'text-gray-600 dark:text-gray-400 hover:text-indigo-400' }}">
                       📦 Orders
                    </a>
                    <a href="{{ route('profile.edit', ['tab' => 'payments']) }}"
                       class="{{ request('tab') === 'payments' ? 'text-indigo-600 font-semibold' : 'text-gray-600 dark:text-gray-400 hover:text-indigo-400' }}">
                       💳 Payment Methods
                    </a>
                    <!-- <a href="{{ route('profile.edit', ['tab' => 'wishlist']) }}"
                       class="{{ request('tab') === 'wishlist' ? 'text-indigo-600 font-semibold' : 'text-gray-600 dark:text-gray-400 hover:text-indigo-400' }}">
                       ❤️ Wishlist
                    </a> -->
                </nav>
            </div>

            {{-- Main Content --}}
            <div class="p-4 sm:p-8 bg-white dark:bg-gray-800 shadow sm:rounded-lg">

                @if (request('tab', 'info') === 'info')
                    <div class="max-w-xl">
                        @include('profile.partials.update-profile-information-form')
                        @include('profile.partials.update-profile-photo-form')
                        @include('profile.partials.update-password-form')
                        @include('profile.partials.delete-user-form')
                    </div>

                @elseif (request('tab') === 'orders')
                    @include('profile.partials.orders-list')

                @elseif (request('tab') === 'payments')
                    @include('profile.partials.payment-methods')

                <!-- @elseif (request('tab') === 'wishlist')
                    <h3 class="text-lg font-semibold mb-4 text-gray-700 dark:text-gray-200">❤️ Wishlist</h3>
                    <p class="text-gray-500 dark:text-gray-400">ยังไม่มีสินค้าใน Wishlist ของคุณ</p>
                @endif -->

            </div>
        </div>
    </div>
</x-app-layout>
