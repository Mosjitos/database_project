<x-app-layout>
    {{-- ---------- Main Home Content ---------- --}}
    <main class="bg-[#F9F7F7] min-h-screen py-10">
        <div class="max-w-7xl mx-auto px-6">
            <h1 class="text-3xl font-bold text-[#112D4E] mb-6 text-center"> (ตัวอย่าง) Games</h1>

            {{-- Example game cards --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach ([ 
                    ['title' => 'Elden Ring', 'price' => 1599],
                    ['title' => 'Cyberpunk 2077', 'price' => 1399],
                    ['title' => 'Baldur’s Gate 3', 'price' => 1799],
                    ['title' => 'God of War Ragnarök', 'price' => 1690],
                    ['title' => 'Red Dead Redemption 2', 'price' => 1590],
                    ['title' => 'Hogwarts Legacy', 'price' => 1890],
                ] as $game)
                    <div class="bg-white rounded-xl shadow hover:shadow-lg transition p-4">
                        <img src="https://placehold.co/600x350?text={{ urlencode($game['title']) }}"
                            alt="{{ $game['title'] }}" class="rounded-md mb-3">
                        <h2 class="text-lg font-semibold text-[#112D4E]">{{ $game['title'] }}</h2>
                        <p class="text-gray-600 mb-3">฿{{ number_format($game['price']) }}</p>
                        <a href="{{ Auth::check() ? route('cart.index', ['id' => 1]) : route('login') }}"
                            class="block text-center bg-[#3F72AF] hover:bg-[#112D4E] text-[#F9F7F7] font-semibold py-2 rounded-lg transition">
                            Buy Now
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    </main>
</x-app-layout>
