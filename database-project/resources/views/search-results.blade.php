<x-app-layout>
    <main class="bg-[#112D4E] min-h-screen py-10">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">

            {{-- Search Query Display --}}
            <div class="mb-8">
                <h1 class="text-3xl font-bold text-white mb-2">
                    Search Results for: <span class="text-green-400">"{{ $query }}"</span>
                </h1>
                <p class="text-gray-400">Found {{ $products->count() }} game(s)</p>
            </div>

            {{-- Search Results Grid --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-6">
                
                @forelse ($products as $game)
                    <div class="bg-slate-900 rounded-xl shadow hover:shadow-lg transition-all duration-300 p-0 mb-6 group overflow-hidden">
                        
                        {{-- Product Image --}}
                        @if($game->image_url)
                            <a href="{{ route('product.show', ['id' => $game->id]) }}" class="relative block overflow-hidden">
                                <img src="{{ $game->image_url }}" alt="{{ $game->name }}" 
                                     class="rounded-tr-md rounded-tl-md w-full h-56 object-cover transition-transform duration-300 group-hover:scale-110">
                                
                                {{-- Discount Badge --}}
                                @if($game->discount)
                                    <span class="absolute top-2 right-2 text-sm text-white bg-red-600 px-3 py-1 rounded-full font-semibold">
                                        {{ $game->discount->discount_percent }}% OFF
                                    </span>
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
                            <div class="w-full h-56 bg-gray-700 rounded-tr-md rounded-tl-md flex items-center justify-center">
                                <span class="text-6xl">🎮</span>
                            </div>
                        @endif
                        
                        {{-- Product Info --}}
                        <div class="p-4">
                            <h2 class="text-lg font-semibold text-white mb-2 truncate">{{ $game->name }}</h2>
                            
                            {{-- Price Display --}}
                            <div class="mb-4">
                                @if($game->discount)
                                    @php
                                        $originalPrice = $game->price;
                                        $discountedPrice = $originalPrice * (1 - $game->discount->discount_percent / 100);
                                    @endphp
                                    <p class="text-sm text-gray-400 line-through">฿{{ number_format($originalPrice, 2) }}</p>
                                    <p class="text-2xl text-green-400 font-bold">฿{{ number_format($discountedPrice, 2) }}</p>
                                @else
                                    <p class="text-2xl text-white font-bold">฿{{ number_format($game->price, 2) }}</p>
                                @endif
                            </div>

                            {{-- Buttons --}}
                            <div class="flex gap-2">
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
                                       class="flex-1 text-center border-2 border-gray-600 hover:border-green-500 hover:text-green-500 text-white font-semibold py-2 rounded-lg transition">
                                        ADD
                                    </a>
                                    
                                    <button type="button" 
                                        onclick="buyNowHandler(event, '{{ route('cart.add', ['id' => $game->id]) }}')"
                                        class="flex-1 text-center bg-green-500 hover:bg-green-600 text-white font-semibold py-2 rounded-lg transition">
                                        BUY NOW
                                    </button>
                                @endif
                            </div>
                        </div>
                    </div>

                @empty
                    {{-- No Results Message --}}
                    <div class="col-span-full text-center py-16">
                        <div class="inline-block">
                            <p class="text-6xl mb-4">🔍</p>
                            <h3 class="text-2xl font-bold text-white mb-2">No Games Found</h3>
                            <p class="text-gray-400 mb-6">Sorry, we couldn't find any games matching "{{ $query }}"</p>
                            <a href="{{ route('home') }}"
                               class="inline-block bg-green-500 hover:bg-green-600 text-white font-bold px-6 py-3 rounded-lg transition">
                                Browse All Games
                            </a>
                        </div>
                    </div>
                @endforelse
                
            </div>

        </div>
    </main>

    <script>
    function buyNowHandler(event, addToCartUrl) {
        event.preventDefault();
        
        // Check if user is logged in
        @if(!Auth::check())
            window.location.href = '{{ route('login') }}';
            return;
        @endif
        
        // Add to cart
        fetch(addToCartUrl, {
            method: 'GET',
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(response => {
            // Wait 300ms then redirect to checkout
            setTimeout(() => {
                window.location.href = '{{ route('checkout.create') }}';
            }, 300);
        })
        .catch(error => {
            console.error('Error:', error);
            // Still redirect even if there's an error
            setTimeout(() => {
                window.location.href = '{{ route('checkout.create') }}';
            }, 300);
        });
    }
    </script>
</x-app-layout>