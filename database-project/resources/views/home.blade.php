<x-app-layout>
    {{-- ---------- Main Home Content ---------- --}}
     <main class="bg-[#F9F7F7] min-h-screen py-10">
        <div class="max-w-7xl mx-auto px-6">
            <h1 class="text-3xl font-bold text-[#112D4E] mb-6 text-center"> (ตัวอย่าง) Games</h1>
            
            {{-- ใช้ $products จากฐานข้อมูล --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                @forelse ($products as $game)
                    <div class="bg-white rounded-xl shadow hover:shadow-lg transition-all duration-300 p-5">
                             @if($game->image_url)
                                        <img src="{{ $game->image_url }}" alt="{{ $game->name }}" 
                                            class="rounded-md mb-4 w-full h-48 object-cover">
                                    @else
                                        <div class="w-10 h-10 bg-gray-200 dark:bg-gray-700 rounded flex items-center justify-center">
                                            <span class="text-xs text-gray-500">🎮</span>
                                        </div>
                                    @endif
                        <h2 class="text-lg font-semibold text-[#112D4E]">{{ $game->name }}</h2>
                        <p class="text-gray-600 mb-4">฿{{ number_format($game->price) }}</p>

                        <div class="flex gap-2">
                            <a href="{{ Auth::check() ? route('cart.add', ['id' => $game->id]) : route('login') }}"
                               class="flex-1 text-center bg-gray-200 hover:bg-gray-300 text-gray-800 font-semibold py-2 rounded-lg transition">
                                ADD
                            </a>
                            <a href="#"
                               class="flex-1 text-center bg-[#3F72AF] hover:bg-[#112D4E] text-white font-semibold py-2 rounded-lg transition">
                                Buy Now
                            </a>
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
</x-app-layout>