<nav x-data="{ open: false }" class="bg-[#3F72AF] ">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-20">
            
            {{-- ---------- Left: Logo + Home ---------- --}}
            <div class="flex items-center space-x-4 ">
                <a href="{{ route('home') }}" class="flex flex-col items-center mb-1">
                    <span class="text-4xl font-bold text-white leading-tight">KeyGame</span>
                    <span class="text-lg font-bold text-white-300 leading-tight">SellingIllegalKey</span>
                </a>
                <a>
                    <span class="text-xl font-bold text-white-300 leading-tight px-20">Cheapest Platform Everr.</span>
                </a>
            </div>

            {{-- ---------- Center: Search Bar ---------- --}}
            <div class="flex-1 mx-6 hidden sm:flex justify-center">
                
                {{-- This form submits to your 'search' route --}}
                <form action="{{ route('search') }}" method="GET" class="w-full max-w-md relative">
                    <input type="text" name="q"
                        placeholder="Search by title..."
                        {{-- 
                            CLASSES CHANGED: 
                            - bg-slate-700 (darker)
                            - text-gray-100 (light text)
                            - placeholder-gray-400 (light placeholder)
                            - border-slate-600
                            - focus:ring-blue-500 (brighter focus)
                        --}}
                        class="w-full rounded-full border border-slate-600 bg-slate-700 text-gray-100 placeholder-gray-400 px-4 py-2 pl-10 focus:ring-2 focus:ring-blue-500 focus:outline-none"
                        value="{{ request('q') }}">
                    
                    {{-- Icon (changed text-gray-500 to text-gray-400) --}}
                    <svg xmlns="[http://www.w3.org/2000/svg](http://www.w3.org/2000/svg)" class="w-5 h-5 absolute left-3 top-2.5 text-gray-400"
                        fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M21 21l-4.35-4.35m0 0A7.5 7.5 0 104.5 4.5a7.5 7.5 0 0012.15 12.15z" />
                    </svg>
                </form>
            </div>

            {{-- ---------- Right: Profile + Cart ---------- --}}
            <div class="flex items-center space-x-6 ml-auto">
                
                {{-- 👤 Profile / Guest --}}
                @if (Auth::check())
                    <x-dropdown align="right" width="48">
                        <x-slot name="trigger">
                            <button
                                class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-[#F9F7F7] bg-[#3F72AF] hover:text-[#DBE2EF] focus:outline-none transition ease-in-out duration-150">
                                @if (Auth::user()->profile_photo)
                                    <img src="{{ route('user.photo', ['filename' => Auth::user()->profile_photo]) }}"
                                        alt="Profile Photo"
                                        class="w-9 h-9 object-cover rounded-full mr-2 border border-[#DBE2EF]" />
                                @endif
                                <div>{{ Auth::user()->name }}</div>
                                <div class="ms-2">
                                    <svg class="fill-current h-4 w-4 text-[#F9F7F7]" xmlns="http://www.w3.org/2000/svg"
                                        viewBox="0 0 20 20">
                                        <path fill-rule="evenodd"
                                            d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                            clip-rule="evenodd" />
                                    </svg>
                                </div>
                            </button>
                        </x-slot>
                        <x-slot name="content">
                            <x-dropdown-link :href="route('profile.edit')">
                                {{ __('Profile') }}
                            </x-dropdown-link>

                            {{-- 🧭 Shortcut to Admin Panel --}}
                            @if (Auth::user()->role === 'admin')
                                <x-dropdown-link :href="route('admin.dashboard')">
                                    {{ __('Admin Panel') }}
                                </x-dropdown-link>
                            @endif

                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <x-dropdown-link :href="route('logout')"
                                    onclick="event.preventDefault(); this.closest('form').submit();">
                                    {{ __('Log Out') }}
                                </x-dropdown-link>
                            </form>
                        </x-slot>
                    </x-dropdown>
                @else
                    <div class="flex items-center space-x-2">
                        <a href="{{ route('login') }}"
                            class="text-[#F9F7F7] hover:text-[#DBE2EF] font-medium text-sm border border-[#DBE2EF] px-3 py-1.5 rounded-md transition">
                            Login
                        </a>
                        <a href="{{ route('register') }}"
                            class="text-[#112D4E] bg-[#DBE2EF] hover:bg-[#F9F7F7] font-semibold text-sm px-3 py-1.5 rounded-md transition">
                            Register
                        </a>
                    </div>
                @endif

                {{-- 🛒 Cart Button --}}
                <button onclick="toggleCart()" 
                    class="relative text-white hover:text-[#DBE2EF] transition">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" fill="none"
                        viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2 9h12l-2-9M9 21a2 2 0 11-4 0 2 2 0 014 0zm10 0a2 2 0 11-4 0 2 2 0 014 0z" />
                    </svg>
                    @php
                        $cartCount = collect(session('cart', []))->sum('quantity');
                    @endphp
                    @if($cartCount > 0)
                        <span id="cart-count" 
                            class="absolute -top-1.5 -right-1.5 bg-red-600 text-white text-xs font-bold rounded-full w-5 h-5 flex items-center justify-center">
                            {{ $cartCount }}
                        </span>
                    @endif
                </button>
            </div>
        </div>
    </div>
</nav>

@include('components.cart-sidebar')