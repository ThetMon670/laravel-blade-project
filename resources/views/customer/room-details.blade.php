@include('components.alerts')
@include('guest.navigation')
<!-- Room Details Section -->
<div class="container mx-auto px-4 py-8">
    <!-- Breadcrumb -->
    <div class="mb-6 text-sm text-gray-500">
        <a href="route{ 'welcome' }" class="hover:text-primary">Home</a> / 
        <a href="#" class="hover:text-primary">Rooms</a> / 
        <span class="text-gray-800 font-medium">{{ $room->room_type }}</span>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Left Column - Room Images & Details -->
        <div class="lg:col-span-2">
            <!-- Image Gallery -->
            <div class="mb-8">
                <!-- Main Image -->
                <div class="mb-4 rounded-xl overflow-hidden shadow-lg">
                    <img id="mainImage" 
                         src="{{ asset($room->images->first()->paths ?? '/public/upload/room/room1.jpg') }}" 
                         alt="{{ $room->room_type }}" 
                         class="w-full h-80 object-cover cursor-zoom-in transition duration-300">
                </div>

                <!-- Thumbnail Images -->
                @if($room->images->count() > 1)
                <div class="grid grid-cols-4 gap-3">
                    @foreach($room->images as $image)
                    <div class="rounded-lg overflow-hidden shadow-md cursor-pointer transition duration-300 hover:shadow-lg {{ $loop->first ? 'border-2 border-primary' : 'border-2 border-transparent' }}"
                         onclick="changeMainImage('{{ asset($image->paths) }}', this)">
                        <img src="{{ asset($image->paths) }}" 
                             alt="Room View {{ $loop->iteration }}" 
                             class="w-full h-20 object-cover">
                    </div>
                    @endforeach
                </div>
                @endif
            </div>

            <!-- Room Details -->
            <div class="bg-white rounded-xl shadow-md p-6 mb-8">
                <div class="flex flex-wrap gap-4 mb-6">
                    <!-- Room Size -->
                    <div class="flex items-center bg-blue-50 px-3 py-2 rounded-lg">
                        <svg class="w-5 h-5 text-primary mr-2" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M4 4a2 2 0 012-2h8a2 2 0 012 2v12a1 1 0 110 2h-3a1 1 0 01-1-1v-2a1 1 0 00-1-1H9a1 1 0 00-1 1v2a1 1 0 01-1 1H4a1 1 0 110-2V4zm3 1h2v2H7V5zm2 4H7v2h2V9zm2-4h2v2h-2V5zm2 4h-2v2h2V9z" clip-rule="evenodd"></path>
                        </svg>
                        <span class="text-gray-700">{{ $room->size_m2 }} m²</span>
                    </div>
                    
                    <!-- Room View -->
                    <div class="flex items-center bg-blue-50 px-3 py-2 rounded-lg">
                        <svg class="w-5 h-5 text-primary mr-2" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M10 12a2 2 0 100-4 2 2 0 000 4z"></path>
                            <path fill-rule="evenodd" d="M.458 10C1.732 5.943 5.522 3 10 3s8.268 2.943 9.542 7c-1.274 4.057-5.064 7-9.542 7S1.732 14.057.458 10zM14 10a4 4 0 11-8 0 4 4 0 018 0z" clip-rule="evenodd"></path>
                        </svg>
                        <span class="text-gray-700">{{ $room->view }}</span>
                    </div>
                    
                    <!-- Max Adults -->
                    <div class="flex items-center bg-blue-50 px-3 py-2 rounded-lg">
                        <svg class="w-5 h-5 text-primary mr-2" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"></path>
                        </svg>
                        <span class="text-gray-700">Max Adults: {{ $room->max_adult }}</span>
                    </div>
                    
                    <!-- Max Children -->
                    <div class="flex items-center bg-blue-50 px-3 py-2 rounded-lg">
                        <svg class="w-5 h-5 text-primary mr-2" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"></path>
                        </svg>
                        <span class="text-gray-700">Max Children: {{ $room->max_children }}</span>
                    </div>
                </div>
                
                <h2 class="text-2xl font-bold text-gray-800 mb-4">{{ $room->room_type }}</h2>
                <p class="text-gray-600 mb-4">
                    {{ $room->description }}
                </p>
                <p class="text-gray-600">
                    Room Number: <strong>{{ $room->room_number }}</strong> | 
                    Hotel: <strong>{{ $room->hotel->name }}</strong>
                </p>
            </div>

            <!-- Room Facilities -->
            <div class="bg-white rounded-xl shadow-md p-6 mb-8">
                <h3 class="text-xl font-bold text-gray-800 mb-6">Room Facilities</h3>
                <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                    @foreach($room->amenities as $amenity)
                    <div class="flex items-center">
                        <svg class="w-6 h-6 text-primary mr-3" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                        </svg>
                        <span class="text-gray-700">{{ $amenity->name }}</span>
                    </div>
                    @endforeach
                </div>
            </div>

            <!-- Bed Information -->
            <div class="bg-white rounded-xl shadow-md p-6 mb-8">
                <h3 class="text-xl font-bold text-gray-800 mb-4">Sleeping Arrangements</h3>
                @foreach($room->beds as $bed)
                <div class="flex items-center bg-blue-50 p-4 rounded-lg mb-3">
                    <div class="bg-primary p-3 rounded-lg mr-4">
                        <svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M3 4a1 1 0 011-1h12a1 1 0 011 1v2a1 1 0 01-1 1H4a1 1 0 01-1-1V4zM3 10a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H4a1 1 0 01-1-1v-6zM14 9a1 1 0 00-1 1v6a1 1 0 001 1h2a1 1 0 001-1v-6a1 1 0 00-1-1h-2z"></path>
                        </svg>
                    </div>
                    <div>
                        <h4 class="font-bold text-gray-800 text-lg">{{ $bed->bed_type }}</h4>
                        <p class="text-gray-600">Count: {{ $bed->count }}</p>
                    </div>
                </div>
                @endforeach
            </div>

            <!-- Reviews Section -->
            <div class="bg-white rounded-xl shadow-md p-6">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-xl font-bold text-gray-800">Guest Reviews</h3>
                    @if($room->hotel->review->count() > 0)
                    <div class="flex items-center">
                        @php
                            $averageRating = $room->hotel->review->avg('rating');
                            $totalReviews = $room->hotel->review->count();
                        @endphp
                        <div class="flex text-yellow-400 mr-2">
                            @for($i = 1; $i <= 5; $i++)
                                @if($i <= floor($averageRating))
                                    <i class="fas fa-star"></i>
                                @elseif($i - 0.5 <= $averageRating)
                                    <i class="fas fa-star-half-alt"></i>
                                @else
                                    <i class="far fa-star"></i>
                                @endif
                            @endfor
                        </div>
                        <span class="text-gray-700 font-bold">{{ number_format($averageRating, 1) }}/5</span>
                        <span class="text-gray-500 ml-2">({{ $totalReviews }} reviews)</span>
                    </div>
                    @endif
                </div>

                @if($room->hotel->review->count() > 0)
                    @foreach($room->hotel->review as $review)
                    <div class="border-b border-gray-200 pb-6 mb-6 {{ $loop->last ? 'border-b-0' : '' }}">
                        <div class="flex justify-between mb-2">
                            <h4 class="font-bold text-gray-800">{{ $review->title }}</h4>
                            <div class="flex text-yellow-400">
                                @for($i = 1; $i <= 5; $i++)
                                    <i class="{{ $i <= $review->rating ? 'fas' : 'far' }} fa-star"></i>
                                @endfor
                            </div>
                        </div>
                        <p class="text-gray-600 mb-2">
                            {{ $review->content }}
                        </p>
                        <div class="flex justify-between text-sm text-gray-500">
                            <span>
                                @if(isset($review->customer->customer->name))
                                    {{ $review->customer->customer->name }}
                                @else
                                    Customer #{{ $review->customer_id }}
                                @endif
                            </span>
                            <span>{{ \Carbon\Carbon::parse($review->created_at)->format('M d, Y') }}</span>
                        </div>
                    </div>
                    @endforeach
                @else
                    <p class="text-gray-600 text-center py-4">No reviews yet for this hotel.</p>
                @endif
            </div>
        </div>

        <!-- Right Column - Booking & Amenities -->
        <div class="lg:col-span-1">
            <!-- Booking Card -->
            <div class="bg-white rounded-xl shadow-lg p-6 sticky top-4">
                <div class="flex justify-between items-center mb-4">
                    <span class="text-2xl font-bold text-gray-800">{{ number_format($room->price) }} {{ $room->currency }}</span>
                    <span class="text-gray-500">per night</span>
                </div>
                
                <div class="mb-4">
                    <div class="flex justify-between mb-2">
                        <span class="text-gray-700">Check-in</span>
                        <span class="text-gray-700">Check-out</span>
                    </div>
                    <div class="grid grid-cols-2 gap-2">
                        <input type="date" class="border border-gray-300 rounded-lg p-2 text-gray-700">
                        <input type="date" class="border border-gray-300 rounded-lg p-2 text-gray-700">
                    </div>
                </div>
                
                <div class="mb-4">
                    <div class="flex justify-between mb-2">
                        <span class="text-gray-700">Guests</span>
                    </div>
                    <div class="grid grid-cols-2 gap-2">
                        <select class="border border-gray-300 rounded-lg p-2 text-gray-700">
                            @for($i = 1; $i <= $room->max_adult; $i++)
                                <option value="{{ $i }}">{{ $i }} Adult{{ $i > 1 ? 's' : '' }}</option>
                            @endfor
                        </select>
                        <select class="border border-gray-300 rounded-lg p-2 text-gray-700">
                            @for($i = 0; $i <= $room->max_children; $i++)
                                <option value="{{ $i }}">{{ $i }} Child{{ $i != 1 ? 'ren' : '' }}</option>
                            @endfor
                        </select>
                    </div>
                </div>
                <meta name="csrf-token" content="{{ csrf_token() }}">

<button
    data-id="{{ $room->id }}"
    class="add-to-cart w-full bg-blue-500 text-white py-3 rounded-lg font-bold hover:bg-blue-700 transition duration-300 mb-4"
>
    Add to Cart
</button>
                    
                    <div class="text-center text-gray-500 text-sm">
                        <p>No credit card required to book</p>
                        <p>Free cancellation up to 48 hours</p>
                    </div>
            </div>

                <!-- Hotel Information -->
                <div class="bg-white rounded-xl shadow-md p-6 mt-8">
                    <h3 class="text-xl font-bold text-gray-800 mb-4">Hotel Information</h3>
                    <div class="space-y-3">
                        <div class="flex items-center">
                            <svg class="w-5 h-5 text-primary mr-3" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"></path>
                            </svg>
                            <span class="text-gray-700">{{ $room->hotel->location }}</span>
                        </div>
                        <div class="flex items-center">
                            <svg class="w-5 h-5 text-primary mr-3" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"></path>
                            </svg>
                            <span class="text-gray-700">Check-in: {{ $room->hotel->check_in_time }}</span>
                        </div>
                        <div class="flex items-center">
                            <svg class="w-5 h-5 text-primary mr-3" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"></path>
                            </svg>
                            <span class="text-gray-700">Check-out: {{ $room->hotel->check_out_time }}</span>
                        </div>
                        <div class="flex items-center">
                            <svg class="w-5 h-5 text-primary mr-3" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M12.395 2.553a1 1 0 00-1.45-.385c-.345.23-.614.558-.822.88-.214.33-.403.713-.57 1.116-.334.804-.614 1.768-.84 2.734a31.365 31.365 0 00-.613 3.58 2.64 2.64 0 01-.945-1.067c-.328-.68-.398-1.534-.398-2.654A1 1 0 005.05 6.05 6.981 6.981 0 003 11a7 7 0 1011.95-4.95c-.592-.591-.98-.985-1.348-1.467-.363-.476-.724-1.063-1.207-2.03zM12.12 15.12A3 3 0 017 13s.879.5 2.5.5c0-1 .5-4 1.25-4.5.5 1 .786 1.293 1.371 1.879A2.99 2.99 0 0113 13a2.99 2.99 0 01-.879 2.121z" clip-rule="evenodd"></path>
                            </svg>
                            <span class="text-gray-700">Rating: {{ $room->hotel->rating }}/10</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Image Gallery JavaScript -->
    <script>
        //cart
        document.querySelectorAll('.add-to-cart').forEach(button => 
        {
            button.addEventListener('click', function() {
                let roomId = this.dataset.id;

                fetch(`/cart/add/${roomId}`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Accept': 'application/json',
                        'Content-Type': 'application/json'
                    }
                })
                .then(res => res.json())
                .then(data => {
                    console.log(data);
                    if(data.error) {
                        alert(data.error);
                    } else {
                        document.querySelector('#cart-count').innerText = data.count;
                        console.log(data.cart);
                    }
                })
                .catch(err => console.error(err));
            });
        });
         // Add click to zoom functionality for main image
        document.getElementById('mainImage').addEventListener('click', function() {
            this.classList.toggle('scale-150');
        });
        function changeMainImage(imageSrc, element) {
            // Change main image
            document.getElementById('mainImage').src = imageSrc;
            
            // Remove border from all thumbnails
            const thumbnails = document.querySelectorAll('.grid.grid-cols-4 > div');
            thumbnails.forEach(thumb => {
                thumb.classList.remove('border-primary');
                thumb.classList.add('border-transparent');
            });
            
            // Add border to clicked thumbnail
            element.classList.remove('border-transparent');
            element.classList.add('border-primary');
        }
    </script>
    <style>
    .scale-150 {
        transform: scale(1.5);
        transition: transform 0.3s ease;
        cursor: zoom-out;
    }
    </style>
    @include('guest.footer')