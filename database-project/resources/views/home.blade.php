<x-app-layout>

    {{-- ---------- Main Home Content ---------- --}}

     <main class=" min-h-screen py-10">

        <div class="px-6 mx-auto">

            <h1 class="text-3xl font-bold text-white mb-6 text-center"> Coming Soon.</h1>
            {{-- ---------- NEW: Featured Ads Section ---------- --}}
            {{-- This grid matches the layout from your screenshot --}}
            <div class="grid grid-cols-1 lg:grid-cols-4 gap-6 mb-12">

                {{-- Left Banner (Spans 1 column) --}}
                <a href="#" class="relative rounded-lg overflow-hidden h-96 block group">
                    {{-- PUT YOUR LEFT IMAGE URL HERE --}}
                    <img src="{{ asset('img/gyattlefield.png') }}" 
                         alt="Featured Ad 1" 
                         class="absolute w-auto h-auto object-cover transition-transform duration-300 group-hover:scale-105">
                    {{-- Gradient overlay for text readability --}}
                    <div class="absolute inset-0 bg-gradient-to-t from-black/70 to-transparent"></div>
                    {{-- Content --}}
                    <div class="absolute bottom-0 left-0 p-6">
                        <p class="text-gray-200 text-sm">A stunning blend of gyat-scale warfare.</p>
                        <h3 class="text-2xl font-bold text-white mb-2">GYATTLEFIELD 6</h3>
                        <span class="text-sm text-white bg-blue-600 px-3 py-1 rounded-full font-semibold">NOT NOW</span>
                    </div>
                </a>

                {{-- Middle Banner (Spans 2 columns on large screens) --}}
                <a href="#" class="relative rounded-lg overflow-hidden h-96 block lg:col-span-2 group">
                    {{-- PUT YOUR MAIN IMAGE URL HERE --}}
                    <img src="{{ asset('img/banner.png') }}" 
                         alt="Featured Ad 2" 
                         class="absolute w-full h-full object-cover transition-transform duration-300 group-hover:scale-105">
                    {{-- Gradient overlay --}}
                    <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/30 to-transparent"></div>
                    {{-- Content --}}
                    <div class="absolute bottom-0 left-0 p-6">
                        
                        <h3 class="text-4xl font-bold text-white mb-3">Key Game</h3>
                        <span class="text-sm text-white bg-red-600 px-4 py-2 rounded-full font-semibold">SHOP NOW</span>
                    </div>
                </a>

                {{-- Right Banner (Spans 1 column) --}}
                <a href="#" class="relative rounded-lg overflow-hidden h-96 block group">
                    {{-- PUT YOUR RIGHT IMAGE URL HERE --}}
                    <img src="{{ asset('img/pokemon.png') }}" 
                         alt="Featured Ad 3" 
                         class="absolute w-auto h-auto object-cover transition-transform duration-300 group-hover:scale-105">
                    {{-- Gradient overlay --}}
                    <div class="absolute inset-0 bg-gradient-to-t from-black/70 to-transparent"></div>
                    {{-- Content --}}
                    <div class="absolute bottom-0 left-0 p-6">
                        <p class="text-gray-200 text-sm">My only skill is making this face.</p>
                        <h3 class="text-2xl font-bold text-white mb-2">Pokéymon</h3>
                        <span class="text-sm text-black bg-yellow-400 px-3 py-1 rounded-full font-semibold">NOT NOW</span>
                    </div>
                </a>
                
            </div>
            {{-- ---------- END: Featured Ads Section ---------- --}}
           
            <h1 class="text-3xl font-bold text-white mb-6 "> All games</h1>

            {{-- ใช้ $products grid จากฐานข้อมูล --}}

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-6 ">

                @forelse ($products as $game)

                    <div class="bg-slate-900 rounded-xl shadow hover:shadow-lg transition-all duration-300 p-0 mb-6 group">

                             @if($game->image_url)
                                <a href="{{ route('product.show', ['id' => $game->id]) }}" class="relative block">
                                    <img src="{{ $game->image_url }}" alt="{{ $game->name }}"
                                        class="rounded-tr-md rounded-tl-md w-full h-110 object-cover transition-transform duration-100 group-hover:scale-105">
                                        {{-- Discount Badge --}}
                                        @if($game->discount)
                                            <span class="absolute bottom-2 right-2 text-sm text-white bg-red-600 px-3 py-0 rounded-full font-semibold">{{ $game->discount->discount_percent }}% off</span>
                                        @endif

                                        {{-- Stock Status Badge --}}
                                        <div class="absolute bottom-2 left-2">
                                            @if ($game->stock > 5)
                                                <span class="text-xs text-white bg-green-500 px-3 py-1 rounded-full font-semibold">In Stock</span>
                                            @elseif ($game->stock > 0 && $game->stock <= 5)
                                                <span class="text-xs text-white bg-yellow-500 px-3 py-1 rounded-full font-semibold">Low Stock ({{ $game->stock }} left)</span>
                                            @else
                                                <span class="text-xs text-white bg-red-500 px-3 py-1 rounded-full font-semibold">Out of Stock</span>
                                            @endif
                                        </div>
                                    </a>
                            
                            @else
                                <div class="w-full bg-gray-200 dark:bg-gray-700 rounded flex items-center justify-center">
                                    <span class="text-8xl text-gray-500">🎮</span>
                                </div>
                            @endif


                        <h2 class="text-xl font-semibold text-white p-4 mb-2">{{ $game->name }}</h2>

                        @if ($game->discount)
                            @php
                                $discountedPrice = $game->price * (1 - $game->discount->discount_percent / 100);
                            @endphp
                            <p class="text-2xl text-white font-bold p-4">฿{{ number_format($discountedPrice, 2) }}</p>

                        @else
                            <p class="text-2xl text-white font-bold p-4 ">฿{{ number_format($game->price) }}</p>
                        @endif

                        <div class="flex gap-2 p-2 mb-2">

                            @if($game->stock <= 0)
                                {{-- ปุ่มเมื่อของหมด --}}
                                <button disabled
                                    class="flex-1 text-center bg-gray-600 text-gray-400 font-semibold py-2 rounded-lg cursor-not-allowed opacity-60">
                                    Out of Stock
                                </button>
                                
                                <button disabled
                                    class="flex-1 text-center bg-gray-600 text-gray-400 font-semibold py-2 rounded-lg cursor-not-allowed opacity-60">
                                    Can't Buy
                                </button>
                            @else
                                {{-- ปุ่มปกติเมื่อมีของ --}}
                                <a href="{{ Auth::check() ? route('cart.add', ['id' => $game->id]) : route('login') }}"
                                   class="flex-1 text-center border-2 border-gray-500 hover:border-green-500 hover:text-green-500 text-white-800 font-semibold py-2 rounded-lg transition">
                                    ADD
                                </a>

                                <button type="button" 
                                    onclick="buyNowHandler(event, '{{ route('cart.add', ['id' => $game->id]) }}')"
                                    class="flex-1 text-center bg-[#3F72AF] hover:bg-[#112D4E] text-white font-semibold py-2 rounded-lg transition">
                                    Buy Now
                                </button>
                            @endif

                        </div>

                    </div>

                @empty

                    <div class="col-span-full text-center py-10">

                        <p class="text-gray-500 text-lg">No games available yet.</p>

                    </div>

                @endforelse

            </div>

        </div>

    </main>

    <script>
    function buyNowHandler(event, addToCartUrl) {
        event.preventDefault();
        
        // Add to cart
        fetch(addToCartUrl, {
            method: 'GET',
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(response => {
            // Wait 500ms then redirect to checkout
            setTimeout(() => {
                window.location.href = '{{ route("checkout.create") }}';
            }, 500);
        })
        .catch(error => {
            console.error('Error:', error);
            // Still redirect even if there's an error
            setTimeout(() => {
                window.location.href = '{{ route("checkout.create") }}';
            }, 500);
        });
    }
    </script>

</x-app-layout>