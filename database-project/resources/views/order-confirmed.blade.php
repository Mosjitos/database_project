<x-app-layout>
    <main class="bg-[#112D4E] min-h-screen py-20">
        <div class="max-w-2xl mx-auto px-6">
            <div class="bg-white rounded-lg shadow-2xl p-12">
                {{-- Success Icon --}}
                <div class="text-center mb-8">
                    <div class="w-24 h-24 bg-green-500 rounded-full flex items-center justify-center mx-auto mb-6 animate-bounce">
                        <svg class="w-12 h-12 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                    </div>
                    
                    <h1 class="text-4xl font-bold text-gray-800 mb-3">Order Confirmed</h1>
                    <p class="text-gray-600 text-lg">Thank you for your purchase.</p>
                </div>

                {{-- Order ID --}}
                <div class="bg-gradient-to-r from-[#3F72AF] to-[#2d5a8a] rounded-lg p-8 mb-8 text-center">
                    <p class="text-white text-sm opacity-90 mb-2">Order ID</p>
                    <p class="text-4xl font-bold text-white">#{{ $order->id }}</p>
                </div>

                {{-- Order Details --}}
                <div class="bg-gray-50 rounded-lg p-8 mb-8">
                    <h2 class="text-2xl font-bold text-gray-800 mb-6">Order Details</h2>
                    
                    {{-- Customer Info --}}
                    <div class="mb-6 pb-6 border-b-2 border-gray-200">
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <p class="text-gray-600 text-sm">Customer Name</p>
                                <p class="text-gray-800 font-semibold">{{ $order->name }}</p>
                            </div>
                            <div>
                                <p class="text-gray-600 text-sm">Email</p>
                                <p class="text-gray-800 font-semibold">{{ $order->email }}</p>
                            </div>
                        </div>
                    </div>

                    {{-- Order Items --}}
                    <div class="mb-8">
                        <h3 class="text-lg font-bold text-gray-800 mb-4">Items Ordered</h3>
                        <div class="space-y-4">
                            @foreach($order->items as $item)
                                <div class="flex justify-between items-center pb-4 border-b border-gray-200">
                                    <div>
                                        <p class="font-semibold text-gray-800">{{ $item->product->title ?? 'Product' }}</p>
                                        <p class="text-sm text-gray-600">Quantity: {{ $item->quantity }}</p>
                                    </div>
                                    <p class="text-lg font-bold text-red-600">฿{{ number_format($item->price * $item->quantity) }}</p>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    {{-- Order Summary --}}
                    <div class="bg-white rounded-lg p-6 space-y-3">
                        <div class="flex justify-between text-gray-700">
                            <span>Subtotal :</span>
                            <span class="font-semibold">฿{{ number_format($order->subtotal) }}</span>
                        </div>
                        <div class="flex justify-between text-gray-700">
                            <span>Tax (3%) :</span>
                            <span class="font-semibold">฿{{ number_format($order->tax) }}</span>
                        </div>
                        <div class="border-t-2 border-gray-200 pt-3 flex justify-between items-center">
                            <span class="text-lg font-bold text-gray-800">Total :</span>
                            <span class="text-2xl font-bold text-[#3F72AF]">฿{{ number_format($order->total) }}</span>
                        </div>
                    </div>
                </div>

                {{-- Order Status --}}
                <div class="bg-blue-50 border-2 border-blue-200 rounded-lg p-6 mb-8">
                    <p class="text-gray-700"><span class="font-semibold">Status:</span> <span class="text-blue-600 font-bold uppercase">{{ $order->status }}</span></p>
                    <p class="text-gray-600 text-sm mt-2">We will send you an email confirmation shortly.</p>
                </div>

                {{-- Action Buttons --}}
                <div class="grid grid-cols-2 gap-4">
                    <a href="{{ route('home') }}" class="bg-[#3F72AF] hover:bg-[#2d5a8a] text-white font-bold py-3 rounded-lg transition text-center">
                        Continue Shopping
                    </a>
                    <a href="{{ route('order.detail', $order->id) }}" class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-3 rounded-lg transition text-center">
                        View Details
                    </a>
                </div>

                {{-- Footer Message --}}
                <div class="mt-8 p-6 bg-gray-100 rounded-lg text-center">
                    <p class="text-gray-700">Thank you for shopping with us!</p>
                    <p class="text-gray-600 text-sm mt-2">If you have any questions, please don't hesitate to contact us.</p>
                </div>
            </div>
        </div>
    </main>
</x-app-layout>