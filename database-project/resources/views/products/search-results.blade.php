<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-[#112D4E] leading-tight">
            🔍 Search Results for: "{{ $query }}"
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if($products->isEmpty())
                <div class="bg-white p-6 rounded-lg shadow text-center">
                    <p class="text-gray-600">No results found for "<strong>{{ $query }}</strong>".</p>
                </div>
            @else
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($products as $product)
                        <div class="bg-white p-4 rounded-lg shadow hover:shadow-lg transition">
                            @if($product->image)
                                <img src="{{ asset('storage/' . $product->image) }}"
                                     alt="{{ $product->name }}"
                                     class="w-full h-48 object-cover rounded-md mb-3">
                            @else
                                <div class="w-full h-48 bg-gray-200 flex items-center justify-center rounded-md mb-3">
                                    <span class="text-gray-500">No Image</span>
                                </div>
                            @endif

                            <h3 class="text-lg font-semibold text-[#112D4E]">{{ $product->name }}</h3>
                            <p class="text-gray-600 text-sm mt-1">{{ Str::limit($product->description, 80) }}</p>
                            <p class="text-[#3F72AF] font-bold mt-2">{{ number_format($product->price, 2) }} ฿</p>
                            <a href="#" class="inline-block mt-3 px-4 py-2 bg-[#3F72AF] text-white rounded-md hover:bg-[#112D4E] transition">
                                View Details
                            </a>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
