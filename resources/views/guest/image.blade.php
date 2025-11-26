<x-app-layout>
   <section class="container mx-auto px-4 py-6 mt-20 mb-20">
            <div class="w-full md:w-4/5 md:mx-auto text-center px-4 md:!px-0 h-60 pt-6">
                <h1 class="mb-6 text-5xl font-extrabold leading-tight sm:text-6xl lg:text-7xl">
                The <span class="text-blue-600"> Feature</span> component
                </h1>
                <p class="text-lg font-thin mb-4 line-clamp-4 mt-4 md:line-clamp-none text-gray-500">
                    Experience comfort, style, and relaxation like never before. Your perfect getaway starts right here. Where luxury meets affordability—welcome to your home away from home. Unwind, recharge, and make every stay unforgettable.
                </p>
		    </div>
            <div class="flex flex-col md:flex-row gap-6">
                <div class="w-full md:w-1/4 bg-gray-100 p-4 rounded-lg"> 
                    <h2 class="flex items-center text-xl font-semibold mb-6 border-b-2 border-b-gray-500 pb-2 text-gray-700">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 mr-2 text-gray-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2a1 1 0 01-.293.707L15 13.414V19a1 1 0 01-.553.894l-4 2A1 1 0 019 21v-7.586L3.293 6.707A1 1 0 013 6V4z" />
                        </svg>
                        Filters
                    </h2>
                    <form action="{{ route('filter') }}" method="GET" class="flex flex-col gap-4">

                        {{-- Hotel Name or Location --}}
                        <div>
                            <label class="block text-sm font-semibold mb-1">Hotel / Location</label>
                            <input type="text" name="search" value="{{ request('search') }}"
                                placeholder="Search..." class="w-full border rounded-lg p-2 hover:border-blue-500">
                        </div>

                        {{-- Guest Filters --}}
                        <div>
                            <label class="block text-sm font-semibold mb-1">Guests</label>
                            <select name="guest" class="w-full border rounded-lg p-2 hover:border-blue-500">
                                <option value="">Any</option>
                                <option value="no_child" {{ request('guest') == 'no_child' ? 'selected' : '' }}>No Child</option>
                                <option value="children_1_5" {{ request('guest') == 'children_1_5' ? 'selected' : '' }}>Children 1–5</option>
                                <option value="family_3_5" {{ request('guest') == 'family_3_5' ? 'selected' : '' }}>Family (3–5)</option>
                                <option value="two_adult" {{ request('guest') == 'two_adult' ? 'selected' : '' }}>Two Adults</option>
                                <option value="one_adult" {{ request('guest') == 'one_adult' ? 'selected' : '' }}>One Adult</option>
                            </select>
                        </div>

                        {{-- Price Filter --}}
                        <div>
                            <label class="block text-sm font-semibold mb-1">Price</label>
                            <select name="price" class="w-full border rounded-lg p-2 hover:border-blue-500">
                                <option value="">Any</option>
                                <option value="above_100000" {{ request('price') == 'above_100000' ? 'selected' : '' }}>Above 100000</option>
                                <option value="below_100000" {{ request('price') == 'below_100000' ? 'selected' : '' }}>Below 100000</option>
                            </select>
                        </div>

                        <button type="submit" class="bg-blue-600 text-white py-2 rounded-lg hover:bg-blue-700">
                            Apply Filters
                        </button>
                    </form>
                </div>
                <div class="w-full grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($rooms as $room)
                    <div class="bg-gradient-to-br from-blue-50 to-gray-100 rounded-xl overflow-hidden shadow-lg hover:shadow-xl transition-all duration-300 border border-gray-200">
                        <div class="flex flex-col relative">
                            @php
                                $img = $images->firstWhere('room_id', $room->id);
                            @endphp

                            @if($img)
                                <img src="{{ asset($img->paths) }}" 
                                    alt="{{ $room->room_type }}" 
                                    class="w-full h-52 object-cover rounded-t-xl">
                            @else
                                <img src="https://images.unsplash.com/photo-1618773928121-c32242e63f39?q=80&w=2670&auto=format&fit=crop"
                                    alt="No image available"
                                    class="w-full h-52 object-cover rounded-t-xl">
                            @endif
                            <div class="absolute z-20 bg-gradient-to-r from-blue-600 to-blue-700 uppercase px-4 py-2 top-4 right-4 text-white text-xs font-bold rounded-full shadow-lg">
                                @if($room->amenities->count() > 0)
                                    {{ $room->amenities->first()->name }}
                                @else
                                    Basic Amenities
                                @endif
                            </div>
                        </div>
                        
                        <div class="flex flex-col p-6">
                            <p class="text-sm text-blue-600 font-semibold uppercase tracking-wide mb-1">
                                {{ $room->view }}
                            </p>
                            <h1 class="text-2xl font-bold text-gray-800 mb-3">
                                <span class="text-blue-700">{{ $room->room_type }}</span> Room
                            </h1>
                            <p class="text-gray-600 leading-relaxed mb-4 line-clamp-3 hover:line-clamp-none transition-all duration-300">
                                {{ $room->description }}
                            </p>
                        </div>

                        <div class="flex flex-row items-center py-4 px-6 border-t border-gray-300 bg-gray-50">
                            <div class="w-1/2 flex flex-row items-center">
                                <span class="text-blue-700 font-bold text-lg">MMK</span>
                                <span class="text-gray-800 font-bold text-lg ml-2">{{ $room->price }}</span>
                            </div>
                            <div class="w-1/2 text-right">
                                <a href="{{ route('room.access', $room->id) }}" 
                                class="inline-block bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 px-4 rounded-lg text-sm transition-all duration-300 transform hover:-translate-y-1 shadow-md hover:shadow-lg">
                                    Room Details
                                </a>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
    </section>
</x-app-layout>
