<x-app-layout>
    <div class="max-w-4xl mx-auto py-10">
        <h2 class="text-2xl font-bold mb-4">🛒 Your Cart</h2>
        @if(count($cart) > 0)
            <table class="w-full border">
                <thead>
                    <tr class="bg-gray-100">
                        <th class="p-2 text-left">Game</th>
                        <th class="p-2 text-left">Price</th>
                        <th class="p-2 text-left">Quantity</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($cart as $item)
                        <tr class="border-t">
                            <td class="p-2">{{ $item['title'] ?? 'Untitled' }}</td>
                            <td class="p-2">฿{{ number_format($item['price'] ?? 0) }}</td>
                            <td class="p-2">{{ $item['quantity'] ?? 1 }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <p>Your cart is empty.</p>
        @endif
    </div>
</x-app-layout>
