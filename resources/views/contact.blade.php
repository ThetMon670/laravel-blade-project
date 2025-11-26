<script src="//unpkg.com/alpinejs" defer></script>
    @include('components.alerts')
    @include('guest.navigation')
    <div class="min-h-screen py-12 px-4 sm:px-6 lg:px-8">
            <div class="max-w-7xl mx-auto">
                <!-- Header Section -->
                <div class="text-center mb-16">
                    <h1 class="text-4xl font-extrabold text-gray-900 sm:text-5xl mb-4">Contact LuxStay</h1>
                    <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                        Get in touch with our team. We're here to help you with any questions about our hotels and services.
                    </p>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
                    <!-- Contact Information -->
                    <div class="bg-white rounded-2xl shadow-lg p-8">
                        <h2 class="text-2xl font-bold text-gray-900 mb-6">Get in Touch</h2>
                        <p class="text-gray-600 mb-8">
                            Have questions about our hotels or need assistance with your booking? 
                            Our dedicated support team is available to help you every step of the way.
                        </p>

                        <!-- Contact Details -->
                        <div class="space-y-6">
                            <!-- Address -->
                            <div class="flex items-start">
                                <div class="flex-shrink-0">
                                    <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                                        <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a2 2 0 01-2.828 0L6.343 16.657a8 8 0 1111.314 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        </svg>
                                    </div>
                                </div>
                                <div class="ml-4">
                                    <h3 class="text-lg font-semibold text-gray-900">Visit Us</h3>
                                    <p class="text-gray-600 mt-1">123 Paradise Avenue, Cityville, Country 10001</p>
                                </div>
                            </div>

                            <!-- Phone -->
                            <div class="flex items-start">
                                <div class="flex-shrink-0">
                                    <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                                        <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 5h3l2 5-2 1c2 4 6 8 10 10l1-2 5 2v3a2 2 0 01-2 2h-1C9.716 24 3 17.284 3 9V8a2 2 0 012-2z"/>
                                        </svg>
                                    </div>
                                </div>
                                <div class="ml-4">
                                    <h3 class="text-lg font-semibold text-gray-900">Call Us</h3>
                                    <a href="tel:+11234567890" class="text-gray-600 hover:text-blue-600 transition mt-1 block">+1 (123) 456-7890</a>
                                    <p class="text-sm text-gray-500 mt-1">Mon-Fri: 8:00 AM - 8:00 PM EST</p>
                                </div>
                            </div>

                            <!-- Email -->
                            <div class="flex items-start">
                                <div class="flex-shrink-0">
                                    <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                                        <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l9 6 9-6"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 8v10a2 2 0 01-2 2H5a2 2 0 01-2-2V8"/>
                                        </svg>
                                    </div>
                                </div>
                                <div class="ml-4">
                                    <h3 class="text-lg font-semibold text-gray-900">Email Us</h3>
                                    <a href="mailto:info@luxstay.com" class="text-gray-600 hover:text-blue-600 transition mt-1 block">info@luxstay.com</a>
                                    <p class="text-sm text-gray-500 mt-1">We'll respond within 24 hours</p>
                                </div>
                            </div>
                        </div>

                        <!-- Social Media -->
                        <div class="mt-10">
                            <h3 class="text-lg font-semibold text-gray-900 mb-4">Follow Us</h3>
                            <div class="flex space-x-4">
                                <!-- Facebook -->
                                <a href="#" class="w-10 h-10 bg-gray-100 rounded-lg flex items-center justify-center text-gray-600 hover:bg-blue-600 hover:text-white transition">
                                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M22 12a10 10 0 10-11.5 9.9v-7H8v-3h2.5V9.5A3.5 3.5 0 0114 6h2v3h-1.5c-.8 0-1.5.7-1.5 1.5V12h3l-.5 3H13v7A10 10 0 0022 12z"/>
                                    </svg>
                                </a>
                                <!-- Instagram -->
                                <a href="#" class="w-10 h-10 bg-gray-100 rounded-lg flex items-center justify-center text-gray-600 hover:bg-pink-600 hover:text-white transition">
                                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                        <path fill-rule="evenodd" d="M7 2C4.24 2 2 4.24 2 7v10c0 2.76 2.24 5 5 5h10c2.76 0 5-2.24 5-5V7c0-2.76-2.24-5-5-5H7zm10 2a3 3 0 013 3v10a3 3 0 01-3 3H7a3 3 0 01-3-3V7a3 3 0 013-3h10zm-5 4a5 5 0 100 10 5 5 0 000-10zm6.5-.5a1 1 0 11-2 0 1 1 0 012 0z" clip-rule="evenodd"/>
                                    </svg>
                                </a>
                                <!-- Twitter -->
                                <a href="#" class="w-10 h-10 bg-gray-100 rounded-lg flex items-center justify-center text-gray-600 hover:bg-blue-400 hover:text-white transition">
                                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M8 19c7.5 0 11.6-6.3 11.6-11.8v-.5A8.2 8.2 0 0022 4.6a8.2 8.2 0 01-2.4.7A4.1 4.1 0 0021.4 3a8.3 8.3 0 01-2.6 1 4.1 4.1 0 00-7 3.8A11.7 11.7 0 013 4.6a4.1 4.1 0 001.3 5.5A4 4 0 012.8 9v.1a4.1 4.1 0 003.3 4A4 4 0 015 13.3a4.1 4.1 0 003.8 2.8A8.3 8.3 0 012 18a11.6 11.6 0 006 1.7"/>
                                    </svg>
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Hotel Review Form -->
                    <div class="bg-white rounded-2xl shadow-lg p-8">
                        <h2 class="text-2xl font-bold text-gray-900 mb-6">Write a Hotel Review</h2>
                        <form action="{{ route('customer.reviews.store') }}" method="POST" class="space-y-6">
                            @csrf
                            
                            <!-- Hotel Selection -->
                            <div>
                                <label for="hotel_id" class="block text-sm font-medium text-gray-700 mb-2">Select Hotel</label>
                                <select id="hotel_id" name="hotel_id" required
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                                    <option value="" disabled selected>Select a hotel</option>
                                    {{-- Dynamically populate hotels --}}
                                    @foreach($hotels as $hotel)
                                        <option value="{{ $hotel->id }}" {{ old('hotel_id') == $hotel->id ? 'selected' : '' }}>
                                            {{ $hotel->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('hotel_id')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Review Title -->
                            <div>
                                <label for="title" class="block text-sm font-medium text-gray-700 mb-2">Review Title</label>
                                <input type="text" id="title" name="title" required
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition"
                                    placeholder="Give your review a title"
                                    value="{{ old('title') }}">
                                @error('title')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Review Content -->
                            <div>
                                <label for="content" class="block text-sm font-medium text-gray-700 mb-2">Your Review</label>
                                <textarea id="content" name="content" rows="5" required
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition"
                                    placeholder="Write your detailed feedback about the hotel...">{{ old('content') }}</textarea>
                                @error('content')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Rating -->
                            <div>
                                <label for="rating" class="block text-sm font-medium text-gray-700 mb-2">Rating</label>
                                <select id="rating" name="rating" required
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                                    <option value="" disabled selected>Select a rating</option>
                                    <option value="1" {{ old('rating') == 1 ? 'selected' : '' }}>⭐ 1 Star</option>
                                    <option value="2" {{ old('rating') == 2 ? 'selected' : '' }}>⭐⭐ 2 Stars</option>
                                    <option value="3" {{ old('rating') == 3 ? 'selected' : '' }}>⭐⭐⭐ 3 Stars</option>
                                    <option value="4" {{ old('rating') == 4 ? 'selected' : '' }}>⭐⭐⭐⭐ 4 Stars</option>
                                    <option value="5" {{ old('rating') == 5 ? 'selected' : '' }}>⭐⭐⭐⭐⭐ 5 Stars</option>
                                </select>
                                @error('rating')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Submit Button -->
                            <button type="submit" 
                                    class="w-full bg-blue-600 hover:bg-blue-700 text-white font-medium py-3 px-6 rounded-lg transition duration-300 transform hover:scale-105 shadow-lg hover:shadow-blue-500/25">
                                <i class="fas fa-star mr-2"></i> Submit Review
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Additional Info Section -->
                <div class="mt-16 bg-gradient-to-r from-blue-600 to-blue-700 rounded-2xl shadow-xl p-8 text-white">
                    <div class="max-w-4xl mx-auto text-center">
                        <h2 class="text-3xl font-bold mb-4">24/7 Customer Support</h2>
                        <p class="text-blue-100 text-lg mb-6">
                            Our dedicated support team is available around the clock to ensure your stay is perfect. 
                            Whether you need help with booking, have questions about amenities, or require assistance during your stay, we're here for you.
                        </p>
                        <div class="flex flex-col sm:flex-row justify-center space-y-4 sm:space-y-0 sm:space-x-6">
                            <div class="flex items-center justify-center">
                                <i class="fas fa-clock text-2xl mr-3"></i>
                                <span class="text-lg">24/7 Availability</span>
                            </div>
                            <div class="flex items-center justify-center">
                                <i class="fas fa-headset text-2xl mr-3"></i>
                                <span class="text-lg">Multilingual Support</span>
                            </div>
                            <div class="flex items-center justify-center">
                                <i class="fas fa-shield-alt text-2xl mr-3"></i>
                                <span class="text-lg">Secure & Confidential</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
    </div>
    @include('guest.footer')
