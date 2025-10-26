{{-- In resources/views/search-results.blade.php --}}

<x-app-layout>
    <main class=" min-h-screen py-10">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">

            {{-- Show the search query --}}
            <h1 class="text-3xl font-bold text-gray-200 mb-8 text-center">
                Search Results for: <span class="text-green-400">{{ $query }}</span>
            </h1>
            
            {{-- Re-use your same game grid --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-6 ">
                
                {{-- Use @forelse to check if any products were found --}}
                
                @forelse ($products as $game)
                    <div class="bg-slate-900 rounded-xl shadow hover:shadow-lg transition-all duration-300 p-0 mb-6 group">
                        <div class="overflow-hidden mb-3 relative block">
                            <img src="{{ $game->image_url }}" alt="{{ $game->name }}" 
                                 class="rounded-tr-md rounded-tl-md w-full h-110 object-cover transition-transform duration-100 group-hover:scale-105">
                                @if($game->discount_id)
                                        <span class="absolute bottom-2 right-2 text-sm text-black bg-yellow-400 px-3 py-0 rounded-full font-semibold">{{ $game->discount->discount_percent }}% off</span>
                                @endif
                        </div>
                        
                        <h2 class="text-xl font-semibold text-white p-4 mb-2">{{ $game->name }}</h2>
                        <p class="text-2xl text-white font-bold p-4">฿{{ number_format($game->price) }}</s-p>

                        <div class="flex gap-2 p-2 mb-2">
                            <a href="{{ Auth::check() ? route('cart.add', ['id' => $game->id]) : route('login') }}"
                               class="flex-1 text-center bg-gray-200 hover:bg-gray-300 text-gray-800 font-semibold py-2 rounded-lg transition">
                                ADD
                            </a>
                            <a href="#"
                               class="flex-1 text-center bg-[#3F72AF] hover:bg-[#112D4E] text-white font-semibold py-2 rounded-lg transition">
                                BUY
                            </a>
                        </div>
                    </div>
                @empty
                    {{-- This shows if no games matched the search --}}
                    <div class="col-span-full text-center py-10">
                        <p class="text-gray-400 text-lg">Sorry, no games found for "{{ $query }}".</p>
                    </div>
                @endforelse
                </div>    
            </div>
        </div>
    </main>
</x-app-layout>
