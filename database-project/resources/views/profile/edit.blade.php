<x-app-layout>
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            {{-- ---------- Tabs Navbar ---------- --}}
            <div class="bg-white dark:bg-gray-800 shadow-md rounded-lg overflow-hidden">
                <nav class="flex flex-wrap sm:flex-nowrap justify-around sm:justify-start gap-2 sm:gap-6 p-4 border-b border-[#DBE2EF]">
                    @php
                        $tab = request('tab', 'info');
                    @endphp

                    <a href="{{ route('profile.edit', ['tab' => 'info']) }}"
                       class="px-3 py-2 rounded-md text-sm font-semibold transition
                              {{ $tab === 'info'
                                  ? 'bg-[#3F72AF] text-white shadow'
                                  : 'text-[#112D4E] hover:text-[#3F72AF] hover:bg-[#DBE2EF]' }}">
                        🧍 Profile Information
                    </a>

                    <a href="{{ route('profile.edit', ['tab' => 'orders']) }}"
                       class="px-3 py-2 rounded-md text-sm font-semibold transition
                              {{ $tab === 'orders'
                                  ? 'bg-[#3F72AF] text-white shadow'
                                  : 'text-[#112D4E] hover:text-[#3F72AF] hover:bg-[#DBE2EF]' }}">
                        📦 Orders
                    </a>

                    <a href="{{ route('profile.edit', ['tab' => 'payments']) }}"
                       class="px-3 py-2 rounded-md text-sm font-semibold transition
                              {{ $tab === 'payments'
                                  ? 'bg-[#3F72AF] text-white shadow'
                                  : 'text-[#112D4E] hover:text-[#3F72AF] hover:bg-[#DBE2EF]' }}">
                        💳 Payment Methods
                    </a>

                    {{-- ถ้าอยากเปิด wishlist ในอนาคต --}}
                    {{-- 
                    <a href="{{ route('profile.edit', ['tab' => 'wishlist']) }}"
                       class="px-3 py-2 rounded-md text-sm font-semibold transition
                              {{ $tab === 'wishlist'
                                  ? 'bg-[#3F72AF] text-white shadow'
                                  : 'text-[#112D4E] hover:text-[#3F72AF] hover:bg-[#DBE2EF]' }}">
                        ❤️ Wishlist
                    </a>
                    --}}
                </nav>
            </div>

            {{-- ---------- Main Content ---------- --}}
                @if ($tab === 'info')
                    <div class="w-full max-w-5xl mx-auto px-6">
                        @include('profile.partials.update-profile-information-form')
                        @include('profile.partials.update-profile-photo-form')
                        @include('profile.partials.update-password-form')
                        @include('profile.partials.delete-user-form')
                    </div>

                @elseif ($tab === 'orders')
                    <div class="w-full max-w-5xl mx-auto px-6">
                        @include('profile.partials.orders-list')
                    </div>

                @elseif ($tab === 'payments')
                    <div class="w-full max-w-5xl mx-auto px-6">
                        @include('profile.partials.payment-methods')
                    </div>
                @endif
        </div>
</x-app-layout>
