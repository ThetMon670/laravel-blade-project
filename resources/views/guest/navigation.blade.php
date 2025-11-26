<x-app-layout>
    <nav class="bg-white border-gray-200 dark:bg-gray-900 border">
            <div class="max-w-screen-xl flex flex-wrap items-center justify-between mx-auto p-4">
                <a href="https://flowbite.com/" class="flex items-center space-x-3 rtl:space-x-reverse">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 48 48" class="h-8 me-3" aria-hidden="true">
                        <g id="Hotel_Building" data-name="Hotel Building">
                            <path fill="#dad7e5" d="M23 6V2a1 1 0 0 1 2 0v4a1 1 0 0 1-2 0z"/>
                            <path fill="#dad7e5" d="M16 5h16v4H16z"/>
                            <path fill="#edebf2" d="M32 5v2H21a2 2 0 0 1-2-2z"/>
                            <path fill="#dad7e5" d="M10 9h28v4H10z"/>
                            <path fill="#edebf2" d="M38 9v2H15a2 2 0 0 1-2-2z"/>
                            <path fill="#dad7e5" d="M10 13h28v34H10z"/>
                            <path fill="#edebf2" d="M38 13c0 33.18-.1 32 0 32a25 25 0 0 1-25-25v-7z"/>
                            <path fill="#dad7e5" d="M1 13h9v4H1z"/>
                            <path fill="#edebf2" d="M8 13v2H6a2 2 0 0 1-2-2z"/>
                            <path fill="#9fdbf3" d="M14 20h4v4h-4z"/>
                            <path fill="#b2e5fb" d="M18 20v3a3 3 0 0 1-3-3z"/>
                            <path fill="#9fdbf3" d="M14 28h4v4h-4z"/>
                            <path fill="#b2e5fb" d="M18 28v3a3 3 0 0 1-3-3z"/>
                            <path fill="#9fdbf3" d="M22 20h4v4h-4zM22 28h4v4h-4z"/>
                            <path fill="#b2e5fb" d="M26 28v3a3 3 0 0 1-3-3z"/>
                            <path fill="#9fdbf3" d="M30 20h4v4h-4zM30 28h4v4h-4z"/>
                            <path fill="#df8761" d="M30 39v8H18v-8a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2z"/>
                            <path fill="#f29b75" d="M30 39v6h-1a8 8 0 0 1-8-8h7a2 2 0 0 1 2 2z"/>
                            <path fill="#cc734c" d="M23 37h2v10h-2z"/>
                            <path fill="#dad7e5" d="M1 17h9v28H1z"/>
                            <path fill="#edebf2" d="M8 17v25.65A6 6 0 0 1 4 37V17z"/>
                            <path fill="#9fdbf3" d="M5 21h5v4H5z"/>
                            <path fill="#b2e5fb" d="M8 21v2.82A3 3 0 0 1 6 21z"/>
                            <path fill="#9fdbf3" d="M5 29h5v4H5z"/>
                            <path fill="#b2e5fb" d="M8 29v2.82A3 3 0 0 1 6 29z"/>
                            <path fill="#9fdbf3" d="M5 37h5v4H5z"/>
                            <path fill="#b2e5fb" d="M8 37v2.82A3 3 0 0 1 6 37z"/>
                            <path fill="#dad7e5" d="M38 13h9v4h-9z"/>
                            <path fill="#edebf2" d="M47 13v2h-4a2 2 0 0 1-2-2z"/>
                            <path fill="#dad7e5" d="M38 17h9v28h-9z"/>
                            <path fill="#edebf2" d="M47 17c0 27.19-.1 26 0 26a6 6 0 0 1-6-6V17z"/>
                            <path fill="#9fdbf3" d="M38 21h5v4h-5z"/>
                            <path fill="#b2e5fb" d="M43 21v3h-1a3 3 0 0 1-3-3z"/>
                            <path fill="#9fdbf3" d="M38 29h5v4h-5z"/>
                            <path fill="#b2e5fb" d="M43 29v3h-1a3 3 0 0 1-3-3z"/>
                            <path fill="#9fdbf3" d="M38 37h5v4h-5z"/>
                            <path fill="#b2e5fb" d="M43 37v3h-1a3 3 0 0 1-3-3zM26 20v3a3 3 0 0 1-3-3zM34 20v3a3 3 0 0 1-3-3zM34 28v3a3 3 0 0 1-3-3z"/>
                            <path fill="#c6c3d8" d="M8 15h2v2H8z"/>
                        </g>
                    </svg>
                    <span class="self-center text-xl font-semibold sm:text-2xl whitespace-nowrap dark:text-white">
                        Hotel
                    </span>
                </a>
                <div class="items-center justify-between hidden w-full md:flex md:w-auto md:order-1" id="navbar-language">
                    <ul class="flex flex-col font-medium p-4 md:p-0 mt-4 border border-gray-100 rounded-lg bg-gray-50 
                            md:space-x-8 rtl:space-x-reverse md:flex-row md:mt-0 md:border-0 md:bg-white 
                            dark:bg-gray-800 md:dark:bg-gray-900 dark:border-gray-700">

                        {{-- Home --}}
                        <li>
                            <a href="{{ url('/') }}"
                            @class([
                                'block py-2 px-3 md:p-0 rounded-sm',
                                'text-white bg-blue-700 md:bg-transparent md:text-blue-700 md:dark:text-blue-500' => Route::is('welcome'),
                                'text-gray-900 hover:bg-gray-100 md:hover:bg-transparent md:hover:text-blue-700 
                                    md:dark:hover:text-blue-500 dark:text-white dark:hover:bg-gray-700 
                                    dark:hover:text-white md:dark:hover:bg-transparent' => ! Route::is('welcome'),
                            ])>
                            Home
                            </a>
                        </li>
                        
                        {{-- Auth Links --}}
                        @if (Route::has('login'))
                            @auth
                                @php
                                    $user = auth()->user();
                                    $dashboardRoute = $user->role === 'admin'
                                        ? 'admin.dashboard'
                                        : 'customer.dashboard';
                                @endphp

                                {{-- Dashboard --}}
                                <li>
                                    <a href="{{ route($dashboardRoute) }}"
                                    @class([
                                        'block py-2 px-3 md:p-0 rounded-sm',
                                        'text-white bg-blue-700 md:bg-transparent md:text-blue-700 md:dark:text-blue-500' => Route::is($dashboardRoute),
                                        'text-gray-900 hover:bg-gray-100 md:hover:bg-transparent md:hover:text-blue-700 
                                            md:dark:hover:text-blue-500 dark:text-white dark:hover:bg-gray-700 
                                            dark:hover:text-white md:dark:hover:bg-transparent' => ! Route::is($dashboardRoute),
                                    ])>
                                    Dashboard
                                    </a>
                                </li>
                            @else
                                {{-- Guest: Login --}}
                                <li>
                                    <a href="{{ route('login') }}"
                                    @class([
                                        'block py-2 px-3 md:p-0 rounded-sm',
                                        'text-white bg-blue-700 md:bg-transparent md:text-blue-700 md:dark:text-blue-500' => Route::is('login'),
                                        'text-gray-900 hover:bg-gray-100 md:hover:bg-transparent md:hover:text-blue-700 
                                            md:dark:hover:text-blue-500 dark:text-white dark:hover:bg-gray-700 
                                            dark:hover:text-white md:dark:hover:bg-transparent' => ! Route::is('login'),
                                    ])>
                                    Log in
                                    </a>
                                </li>

                                {{-- Guest: Register --}}
                                @if (Route::has('register'))
                                    <li>
                                        <a href="{{ route('register') }}"
                                        @class([
                                            'block py-2 px-3 md:p-0 rounded-sm',
                                            'text-white bg-blue-700 md:bg-transparent md:text-blue-700 md:dark:text-blue-500' => Route::is('register'),
                                            'text-gray-900 hover:bg-gray-100 md:hover:bg-transparent md:hover:text-blue-700 
                                                md:dark:hover:text-blue-500 dark:text-white dark:hover:bg-gray-700 
                                                dark:hover:text-white md:dark:hover:bg-transparent' => ! Route::is('register'),
                                        ])>
                                        Register
                                        </a>
                                    </li>
                                @endif
                            @endauth
                        @endif
                        
                        {{-- About --}}
                        <li>
                            <a href="{{ url('/about') }}"
                            @class([
                                'block py-2 px-3 md:p-0 rounded-sm',
                                'text-white bg-blue-700 md:bg-transparent md:text-blue-700 md:dark:text-blue-500' => Route::is('about'),
                                'text-gray-900 hover:bg-gray-100 md:hover:bg-transparent md:hover:text-blue-700 
                                    md:dark:hover:text-blue-500 dark:text-white dark:hover:bg-gray-700 
                                    dark:hover:text-white md:dark:hover:bg-transparent' => ! Route::is('about'),
                            ])>
                            About
                            </a>
                        </li>
                        {{-- Contact --}}
                        <li>
                            <a href="{{ route('contact') }}"
                            @class([
                                'block py-2 px-3 md:p-0 rounded-sm',
                                'text-white bg-blue-700 md:bg-transparent md:text-blue-700 md:dark:text-blue-500' => Route::is('contact'),
                                'text-gray-900 hover:bg-gray-100 md:hover:bg-transparent md:hover:text-blue-700 
                                    md:dark:hover:text-blue-500 dark:text-white dark:hover:bg-gray-700 
                                    dark:hover:text-white md:dark:hover:bg-transparent' => ! Route::is('contact'),
                            ])>
                            Contact
                            </a>
                        </li>
                        <!-- Cart -->
                        <li class="relative">
                            <a href="{{ route('customer.cart.index') }}"
                            class="flex items-center space-x-1 py-2 px-3 md:p-0 relative text-gray-900 hover:bg-gray-100 
                            md:hover:text-blue-700 dark:text-white dark:hover:bg-gray-700 md:dark:hover:text-blue-500">

                                <i class="fas fa-shopping-cart"></i>
                                <span>Cart</span>

                                <span id="cart-count"
                                    class="absolute -top-2 -right-3 bg-blue-500 text-white text-xs font-bold rounded-full 
                                            w-5 h-5 flex items-center justify-center shadow">{{ Cart::session(auth()->check() ? auth()->id() : session()->getId())->getContent()->count() }}
                                </span>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
    </nav>
</x-app-layout>