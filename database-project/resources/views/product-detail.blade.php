<x-app-layout>
    <main class="bg-[#112D4E] min-h-screen py-12">
        <div class="max-w-6xl mx-auto flex flex-col md:flex-row gap-10 px-6 text-white">

            {{-- รูปภาพ --}}
            <div class="w-full md:w-1/3">
                <img src="{{ asset($product->image_url) }}" alt="{{ $product->name }}" class="rounded-xl shadow-lg w-full">
            </div>

            {{-- ข้อมูลสินค้า --}}
            <div class="w-full md:w-2/3">
                <h1 class="text-4xl font-bold mb-4">{{ $product->name }}</h1>
                <p class="text-gray-300 text-lg mb-2">{{ $product->platform }}</p>

                {{-- ราคาและส่วนลด --}}
                <div class="flex items-center gap-4 mb-6">
                    @if ($discountPercent > 0)
                        <p class="text-2xl text-gray-400 line-through">฿{{ number_format($product->price, 2) }}</p>
                        <p class="text-3xl font-bold text-green-400">฿{{ number_format($discountedPrice, 2) }}</p>
                        <span class="bg-red-600 text-white px-3 py-1 rounded-lg text-sm font-semibold">
                            -{{ $discountPercent }}% OFF
                        </span>
                    @else
                        <p class="text-3xl font-bold">฿{{ number_format($product->price, 2) }}</p>
                    @endif
                </div>

                {{-- ปุ่ม --}}
                <div class="flex gap-3 mb-8">
                    @if($product->stock <= 0)
                        {{-- ปุ่มเมื่อของหมด --}}
                        <button disabled
                            class="bg-gray-600 text-gray-400 px-6 py-3 rounded-lg font-semibold cursor-not-allowed opacity-60 flex-1">
                            OUT OF STOCK
                        </button>

                        <button disabled
                            class="bg-gray-600 text-gray-400 px-6 py-3 rounded-lg font-semibold cursor-not-allowed opacity-60 flex-1">
                            CAN'T BUY
                        </button>
                    @else
                        {{-- ปุ่มปกติเมื่อมีของ --}}
                        <a href="{{ Auth::check() ? route('cart.add', ['id' => $product->id]) : route('login') }}"
                            class="bg-gray-200 hover:bg-gray-300 text-black px-6 py-3 rounded-lg font-semibold transition duration-200">
                            ADD TO CART
                        </a>

                        <button type="button"
                            onclick="buyNowHandler(event, '{{ route('cart.add', ['id' => $product->id]) }}')"
                            class="bg-green-500 hover:bg-green-600 text-white px-6 py-3 rounded-lg font-semibold transition duration-200">
                            BUY NOW
                        </button>
                    @endif
                </div>

                {{-- คำเตือนเมื่อ Low Stock --}}
                @if($product->stock > 0 && $product->stock <= 5)
                    <div class="bg-yellow-500/10 border-l-4 border-yellow-500 p-4 mb-6 rounded">
                        <p class="text-yellow-400 font-semibold">
                            ⚠️ Only {{ $product->stock }} item(s) left in stock! Order soon.
                        </p>
                    </div>
                @endif

                {{-- คำเตือนเมื่อหมดสต๊อก --}}
                @if($product->stock <= 0)
                    <div class="bg-red-500/10 border-l-4 border-red-500 p-4 mb-6 rounded">
                        <p class="text-red-400 font-semibold">
                            ✕ This product is currently out of stock.
                        </p>
                    </div>
                @endif

                {{-- รายละเอียด --}}
                <h2 class="text-2xl font-bold mb-2">Description:</h2>
                <p class="text-gray-200 mb-6">{{ $product->description }}</p>

                {{-- จำนวนสินค้าที่เหลือ --}}
                <div class="flex items-center gap-3">
                    <h3 class="text-lg text-gray-300">Stock:</h3>
                    @if($product->stock > 5)
                        <span class="font-bold text-green-400 text-xl">{{ $product->stock }}</span>
                        <span class="px-3 py-1 bg-green-500/20 border border-green-500 text-green-400 rounded-lg text-sm font-semibold">
                            ✓ In Stock
                        </span>
                    @elseif($product->stock > 0)
                        <span class="font-bold text-yellow-400 text-xl">{{ $product->stock }}</span>
                        <span class="px-3 py-1 bg-yellow-500/20 border border-yellow-500 text-yellow-400 rounded-lg text-sm font-semibold">
                            ⚠ Low Stock
                        </span>
                    @else
                        <span class="font-bold text-red-400 text-xl">0</span>
                        <span class="px-3 py-1 bg-red-500/20 border border-red-500 text-red-400 rounded-lg text-sm font-semibold">
                            ✕ Out of Stock
                        </span>
                    @endif
                </div>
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