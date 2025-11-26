@php
    $user = auth()->user();
    if ($user) {
        if ($user->role === 'admin') {
            $dashboardRoute = route('admin.dashboard');
            $canAccessWelcome = false;
        } else {
            $dashboardRoute = route('customer.dashboard');
            $canAccessWelcome = true;
        }
    } else {
        $dashboardRoute = route('welcome');
        $canAccessWelcome = true; // Guests can access welcome
    }
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
     <script src="https://cdn.jsdelivr.net/npm/flowbite@2.5.2/dist/flowbite.min.js"></script>
</head>
<body>
   <nav class="fixed top-0 z-50 w-full bg-white border-b border-gray-200 dark:bg-gray-800 dark:border-gray-700">
    <div class="px-3 py-3 lg:px-5 lg:pl-3">
      <div class="flex items-center justify-between">
        <div class="flex items-center justify-start rtl:justify-end">
          <button data-drawer-target="logo-sidebar" data-drawer-toggle="logo-sidebar" aria-controls="logo-sidebar" type="button" class="inline-flex items-center p-2 text-sm text-gray-500 rounded-lg sm:hidden hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-gray-200 dark:text-gray-400 dark:hover:bg-gray-700 dark:focus:ring-gray-600">
              <span class="sr-only">Open sidebar</span>
              <svg class="w-6 h-6" aria-hidden="true" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                <path clip-rule="evenodd" fill-rule="evenodd" d="M2 4.75A.75.75 0 012.75 4h14.5a.75.75 0 010 1.5H2.75A.75.75 0 012 4.75zm0 10.5a.75.75 0 01.75-.75h7.5a.75.75 0 010 1.5h-7.5a.75.75 0 01-.75-.75zM2 10a.75.75 0 01.75-.75h14.5a.75.75 0 010 1.5H2.75A.75.75 0 012 10z"></path>
              </svg>
          </button>
          <a href="https://flowbite.com" class="flex ms-2 md:me-24 items-center">
              <!-- Your custom SVG logo -->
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
              <!-- Brand text -->
              <span class="self-center text-xl font-semibold sm:text-2xl whitespace-nowrap dark:text-white">
                  Hotel
              </span>
          </a>
        </div>
        <div class="flex items-center">
            <div class="flex items-center ms-3">
              <div>
                  <button type="button" class="flex text-sm bg-gray-800 rounded-full focus:ring-4 focus:ring-gray-300 dark:focus:ring-gray-600" aria-expanded="false" data-dropdown-toggle="dropdown-user">
                      <span class="sr-only">Open user menu</span>
                      <img class="w-8 h-8 rounded-full filter grayscale"
                          src="https://cdn.pixabay.com/photo/2023/02/18/11/00/icon-7797704_1280.png"
                          alt="user photo"
                          onerror="this.onerror=null; this.src='https://www.w3schools.com/howto/img_avatar2.png';">
                  </button>
              </div>
              <div class="z-50 hidden my-4 text-base list-none bg-white divide-y divide-gray-100 rounded-sm shadow-sm dark:bg-gray-700 dark:divide-gray-600" id="dropdown-user">
                <div class="px-4 py-3" role="none">
                  <p class="text-sm text-gray-900 dark:text-white" role="none">
                    {{ Auth::user()->customer->name ?? Auth::user()->admin->name ?? 'Guest' }}
                  </p>
                  <p class="text-sm font-medium text-gray-900 truncate dark:text-gray-300" role="none">
                    {{ Auth::user()->email }}
                  </p>
                </div>
                <ul class="py-1" role="none">
                  <li>
                    <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 dark:text-gray-300 dark:hover:bg-gray-600 dark:hover:text-white" role="menuitem">
                      {{ __('Profile') }}
                    </a>
                  </li>
                  <li>
                      <form method="POST" action="{{ route('logout') }}">
                          @csrf
                          <a :href="route('logout')" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 dark:text-gray-300 dark:hover:bg-gray-600 dark:hover:text-white" role="menuitem" onclick="event.preventDefault();
                              this.closest('form').submit();">
                              {{ __('Log Out') }}
                          </a>
                      </form>
                  </li>
                  <li>
                      @if ($canAccessWelcome)
                          <a href="{{ route('welcome') }}" 
                            class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 dark:text-gray-300 dark:hover:bg-gray-600">
                            {{ __('Welcome Page') }}
                          </a>
                      @endif
                  </li>
                </ul>
              </div>
            </div>
          </div>
        </div>
    </div>
  </nav>
</body>
</html>