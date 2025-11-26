<x-app-layout>
    <section class="relative h-screen bg-center bg-no-repeat bg-cover bg-gray-400 bg-blend-multiply"
            style="background-image: url('https://images.trvl-media.com/lodging/2000000/1610000/1607500/1607401/046540d1.jpg?impolicy=resizecrop&rw=575&rh=575&ra=fill');">
            <div class="absolute inset-0 bg-black/40"></div>
            <div class="relative z-10 flex flex-col items-center justify-center h-full px-6 text-center text-white">
                <h1 class="mb-6 text-5xl font-extrabold leading-tight sm:text-6xl lg:text-7xl">
                    Book Your Perfect Stay
                </h1>
                <p class="mb-10 text-lg text-gray-200 max-w-2xl">
                    Discover top hotels, compare prices, and book instantly. Enjoy secure payments and instant confirmation — stress-free travel starts here.
                </p>
            </div>
            <div class="relative z-20 -mt-20">
                <form action="{{ route('bed') }}" method="GET" class="font-barlow bg-white max-w-screen-xl mx-auto p-6 md:p-8 grid grid-cols-1 lg:grid-cols-4 gap-4 shadow-lg rounded-2xl items-end">
                    <div class="relative flex flex-col">
                        <label for="datepicker-range-start" class="text-gray-700 text-sm font-semibold mb-1">Check In</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 flex items-center pl-4 pointer-events-none">
                                <img src="{{ asset('upload/hotel/calendar.jpg') }}" alt="Calendar Icon" class="w-5 h-5">
                            </div>
                            <input id="datepicker-range-start" name="start" type="text" autocomplete="off" placeholder="Select date"
                                class="datepicker-input w-full bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg 
                                focus:ring-blue-500 focus:border-blue-500 pl-12 p-4 h-14 cursor-pointer" />
                        </div>
                    </div>
                    <div class="relative flex flex-col">
                        <label for="datepicker-range-end" class="text-gray-700 text-sm font-semibold mb-1">Check Out</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 flex items-center pl-4 pointer-events-none">
                                <img src="{{ asset('upload/hotel/calendar.jpg') }}" alt="Calendar Icon" class="w-5 h-5">
                            </div>
                            <input id="datepicker-range-end" name="end" type="text" autocomplete="off" placeholder="Select date"
                                class="datepicker-input w-full bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg 
                                focus:ring-blue-500 focus:border-blue-500 pl-12 p-4 h-14 cursor-pointer" />
                        </div>
                    </div>
                    <div class="flex flex-col">
                        <label for="bedrooms-input" class="text-gray-700 text-sm font-semibold mb-1">
                            Choose bedrooms
                        </label>
                        <div class="relative flex items-center">
                            <!-- Decrement -->
                            <button
                            type="button"
                            id="decrement-button"
                            data-input-counter-decrement="bedrooms-input"
                            class="bg-gray-100 dark:bg-gray-700 dark:hover:bg-gray-600 dark:border-gray-600 hover:bg-gray-200 border border-gray-300 rounded-s-lg p-3 h-14 focus:ring-gray-100 dark:focus:ring-gray-700 focus:ring-2 focus:outline-none"
                            >
                            <svg
                                class="w-3 h-3 text-gray-900 dark:text-white"
                                aria-hidden="true"
                                xmlns="http://www.w3.org/2000/svg"
                                fill="none"
                                viewBox="0 0 18 2"
                            >
                                <path
                                stroke="currentColor"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M1 1h16"
                                />
                            </svg>
                            </button>

                            <input
                            type="text" name="bed"
                            id="bedrooms-input"
                            data-input-counter
                            data-input-counter-min="1"
                            data-input-counter-max="10"
                            class="bg-gray-50 border-x-0 border-gray-300 h-14 font-medium text-center text-gray-900 text-sm focus:ring-blue-500 focus:border-blue-500 block w-full pb-6 dark:bg-gray-700 dark:border-gray-600 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                            placeholder="1"
                            readonly
                            required
                            />

                            <div
                            class="absolute bottom-1 start-1/2 -translate-x-1/2 rtl:translate-x-1/2 flex items-center text-xs text-gray-400 space-x-1 rtl:space-x-reverse"
                            >
                            <svg
                                class="w-2.5 h-2.5 text-gray-400"
                                aria-hidden="true"
                                xmlns="http://www.w3.org/2000/svg"
                                fill="none"
                                viewBox="0 0 20 20"
                            >
                                <path
                                stroke="currentColor"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M3 8v10a1 1 0 0 0 1 1h4v-5a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v5h4a1 1 0 0 0 1-1V8M1 10l9-9 9 9"
                                />
                            </svg>
                            <span>Bedrooms</span>
                            </div>

                            <button
                            type="button"
                            id="increment-button"
                            data-input-counter-increment="bedrooms-input"
                            class="bg-gray-100 dark:bg-gray-700 dark:hover:bg-gray-600 dark:border-gray-600 hover:bg-gray-200 border border-gray-300 rounded-e-lg p-3 h-14 focus:ring-gray-100 dark:focus:ring-gray-700 focus:ring-2 focus:outline-none"
                            >
                            <svg
                                class="w-3 h-3 text-gray-900 dark:text-white"
                                aria-hidden="true"
                                xmlns="http://www.w3.org/2000/svg"
                                fill="none"
                                viewBox="0 0 18 18"
                            >
                                <path
                                stroke="currentColor"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M9 1v16M1 9h16"
                                />
                            </svg>
                            </button>
                        </div>
                    </div>
                    <div class="flex flex-col">
                        <label class="text-transparent mb-1">Search</label>
                        <button type="submit" onclick="notClick()"
                            class="flex items-center justify-center gap-2 text-white bg-gradient-to-r from-blue-500 via-blue-600 to-blue-700 
                            hover:bg-gradient-to-br focus:ring-4 focus:outline-none focus:ring-blue-300 
                            font-medium rounded-lg text-sm h-14 px-6 shadow-md transition-all duration-200 whitespace-nowrap">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"
                                xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M21 21l-4.35-4.35m0 0A7 7 0 1 0 6.65 6.65a7 7 0 0 0 9.9 9.9z"></path>
                            </svg>
                            <span>Search Rooms</span>
                        </button>
                    </div>
                </form>
            </div>
            <script>
                document.addEventListener('DOMContentLoaded', function () {
                    new Datepicker(document.getElementById('datepicker-range-start'), {
                        autohide: true,
                        format: 'yyyy-mm-dd'
                    });
                    new Datepicker(document.getElementById('datepicker-range-end'), {
                        autohide: true,
                        format: 'yyyy-mm-dd'
                    });
                });
            </script>
    </section>
</x-app-layout>