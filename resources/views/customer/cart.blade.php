<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Your Room Cart') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Success/Error Messages -->
            @if (session('success'))
                <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
                    <span class="block sm:inline">{{ session('success') }}</span>
                </div>
            @endif

            @if (session('error'))
                <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative" role="alert">
                    <span class="block sm:inline">{{ session('error') }}</span>
                </div>
            @endif

            @if(!$cart->isEmpty())
                <!-- Cart Items -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 bg-white border-b border-gray-200">
                        <h3 class="text-lg font-semibold mb-6">Your Selected Rooms</h3>
                        
                        <div class="space-y-6">
                            @foreach($cart as $item)
                                <div class="flex flex-col md:flex-row items-start md:items-center justify-between p-6 border border-gray-200 rounded-lg hover:shadow-md transition-shadow duration-200">
                                    <!-- Room Info -->
                                    <div class="flex items-start space-x-4 mb-4 md:mb-0">
                                        <div class="w-24 h-24 bg-gray-200 rounded-lg flex items-center justify-center flex-shrink-0">
                                            @if(isset($item->attributes['image']))
                                                <img src="{{ asset('storage/' . $item->attributes['image']) }}" alt="{{ $item->name }}" class="w-full h-full object-cover rounded-lg">
                                            @else
                                                <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                                                </svg>
                                            @endif
                                        </div>
                                        <div>
                                            <h4 class="font-semibold text-gray-800 text-lg">{{ $item->name }}</h4>
                                            <p class="text-gray-600 capitalize">{{ $item->attributes['room_type'] ?? 'Standard Room' }}</p>
                                            <p class="text-green-600 font-semibold text-lg">{{ $item->attributes['currency'] ?? '$' }}{{ number_format($item->price, 2) }} per night</p>
                                            
                                            <!-- Room Details -->
                                            <div class="mt-2 grid grid-cols-2 gap-x-4 gap-y-1 text-sm text-gray-600">
                                                <div class="flex items-center">
                                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 8V4m0 0h4M4 4l5 5m11-1V4m0 0h-4m4 0l-5 5M4 16v4m0 0h4m-4 0l5-5m11 5v-4m0 4h-4m4 0l-5-5"></path>
                                                    </svg>
                                                    Size: {{ $item->attributes['size_m2'] ?? 'N/A' }} m²
                                                </div>
                                                <div class="flex items-center">
                                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                                    </svg>
                                                    View: {{ $item->attributes['view'] ?? 'N/A' }}
                                                </div>
                                                <div class="flex items-center">
                                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"></path>
                                                    </svg>
                                                    Adults: {{ $item->attributes['max_adult'] ?? 'N/A' }}
                                                </div>
                                                <div class="flex items-center">
                                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                                    </svg>
                                                    Children: {{ $item->attributes['max_children'] ?? 'N/A' }}
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Quantity Controls & Actions -->
                                    <div class="flex flex-col sm:flex-row items-center space-y-4 sm:space-y-0 sm:space-x-4">
                                        <!-- Quantity Controls -->
                                        <div class="flex items-center space-x-3">
                                            <!-- room-cart.update -->
                                            <form action="{{ route('welcome', $item->id) }}" method="POST" class="flex items-center space-x-2">
                                                @csrf
                                                @method('PATCH')
                                                <label for="quantity-{{ $item->id }}" class="text-sm font-medium text-gray-700">Qty:</label>
                                                <div class="flex items-center border border-gray-300 rounded-lg">
                                                    <button type="button" onclick="decrementQuantity('{{ $item->id }}')" class="px-3 py-2 text-gray-600 hover:bg-gray-100 rounded-l-lg transition-colors duration-200">
                                                        -
                                                    </button>
                                                    <input 
                                                        type="number" 
                                                        id="quantity-{{ $item->id }}"
                                                        name="quantity" 
                                                        value="{{ $item->quantity }}" 
                                                        min="1" 
                                                        max="10"
                                                        class="w-16 py-2 text-center border-0 focus:ring-0 focus:outline-none bg-white"
                                                        onchange="this.form.submit()"
                                                    >
                                                    <button type="button" onclick="incrementQuantity('{{ $item->id }}')" class="px-3 py-2 text-gray-600 hover:bg-gray-100 rounded-r-lg transition-colors duration-200">
                                                        +
                                                    </button>
                                                </div>
                                            </form>

                                            <!-- Remove Button -->
                                             <!-- room-cart.remove -->
                                            <form action="{{ route('welcome', $item->id) }}" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="p-2 text-red-600 hover:text-red-800 hover:bg-red-50 rounded-lg transition-colors duration-200" onclick="return confirm('Are you sure you want to remove this room from your cart?')">
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                                    </svg>
                                                </button>
                                            </form>
                                        </div>

                                        <!-- Item Total -->
                                        <div class="text-right">
                                            <p class="text-lg font-semibold text-gray-800">
                                                {{ $item->attributes['currency'] ?? '$' }}{{ number_format($item->price * $item->quantity, 2) }}
                                            </p>
                                            <p class="text-sm text-gray-600">{{ $item->quantity }} × {{ $item->attributes['currency'] ?? '$' }}{{ number_format($item->price, 2) }}</p>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <!-- Cart Summary -->
                        <div class="mt-8 p-6 bg-gray-50 rounded-lg border border-gray-200">
                            <div class="flex justify-between items-center mb-4">
                                <span class="text-lg font-semibold text-gray-700">Total Rooms:</span>
                                <span class="text-lg font-semibold text-gray-900">{{ $cart->count() }} room(s)</span>
                            </div>
                            <div class="flex justify-between items-center mb-2">
                                <span class="text-lg font-semibold text-gray-700">Total Nights:</span>
                                <span class="text-lg font-semibold text-gray-900">{{ $total }} night(s)</span>
                            </div>
                            <div class="flex justify-between items-center mb-6 pt-4 border-t border-gray-300">
                                <span class="text-xl font-bold text-gray-900">Total Price:</span>
                                <span class="text-xl font-bold text-green-600">{{ $cart->first()->attributes['currency'] ?? '$' }}{{ number_format($total, 2) }}</span>
                            </div>
                            
                            <!-- Action Buttons -->
                            <div class="flex flex-col sm:flex-row justify-between items-center space-y-4 sm:space-y-0">
                                <a href="{{ route('welcome') }}" class="px-6 py-3 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition duration-200 font-medium w-full sm:w-auto text-center">
                                    Continue Shopping
                                </a>
                                <div class="flex space-x-4 w-full sm:w-auto">
                                    <!-- room-cart.clear -->
                                    <form action="{{ route('welcome') }}" method="POST" class="w-full sm:w-auto">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-6 py-3 border border-red-300 text-red-700 rounded-lg hover:bg-red-50 transition duration-200 font-medium w-full" onclick="return confirm('Are you sure you want to clear your entire cart?')">
                                            Clear Cart
                                        </button>
                                    </form>
                                    <!-- room-cart.checkout -->
                                    <form action="{{ route('welcome') }}" method="POST" class="w-full sm:w-auto">
                                        @csrf
                                        <button type="submit" class="px-8 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition duration-200 font-semibold w-full">
                                            Proceed to Checkout
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @else
                <!-- Empty Cart State -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-12 text-center">
                        <svg class="mx-auto h-16 w-16 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path>
                        </svg>
                        <h3 class="mt-4 text-lg font-medium text-gray-900">Your cart is empty</h3>
                        <p class="mt-2 text-gray-500">Start adding some rooms to your cart!</p>
                        <div class="mt-6">
                            <a href="{{ route('rooms.index') }}" class="inline-flex items-center px-6 py-3 border border-transparent text-base font-medium rounded-lg text-white bg-blue-600 hover:bg-blue-700 transition duration-200">
                                Browse Available Rooms
                            </a>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>

    <script>
        function incrementQuantity(itemId) {
            const input = document.getElementById(`quantity-${itemId}`);
            if (parseInt(input.value) < parseInt(input.max)) {
                input.value = parseInt(input.value) + 1;
                input.form.submit();
            }
        }

        function decrementQuantity(itemId) {
            const input = document.getElementById(`quantity-${itemId}`);
            if (parseInt(input.value) > parseInt(input.min)) {
                input.value = parseInt(input.value) - 1;
                input.form.submit();
            }
        }
    </script>
</x-app-layout>