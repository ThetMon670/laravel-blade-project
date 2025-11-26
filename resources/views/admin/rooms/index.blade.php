<x-app-layout>
    <div class="flex">
        @include('admin.dashboard')
        <div class="p-4 flex-1">
            <div class="p-4 sm:ml-64">
                <div class="mt-14">
                    <div class="w-full p-4 text-center bg-white border border-gray-200 rounded-lg shadow-sm sm:p-8 dark:bg-gray-800 dark:border-gray-700">
                        <h5 class="mb-2 text-3xl font-bold text-gray-900 dark:text-white">Data Overview</h5>
                        <p class="mb-5 text-base text-gray-500 sm:text-lg dark:text-gray-400">This section provides a structured view of key records and metrics for quick analysis.</p>
                        <div class="relative">
                            <div class="flex items-center justify-between flex-column md:flex-row flex-wrap space-y-4 md:space-y-0 py-4 bg-white dark:bg-gray-900">
                                <div>
                                    <a href="{{ route('admin.rooms.create') }}">
                                        <button class="text-white bg-gradient-to-r from-emerald-400 via-emerald-500 to-emerald-600 hover:bg-gradient-to-br focus:ring-4 focus:outline-none focus:ring-emerald-300 dark:focus:ring-emerald-800 shadow-lg shadow-emerald-500/50 dark:shadow-lg dark:shadow-emerald-800/80 font-medium rounded-lg text-sm px-5 py-2.5 text-center me-2 mb-2" type="button" onclick="notClick()">
                                            Create new
                                        </button>
                                    </a>
                                </div>
                                <label for="table-search" class="sr-only">Search</label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 rtl:inset-r-0 start-0 flex items-center ps-3 pointer-events-none">
                                        <svg class="w-4 h-4 text-gray-500 dark:text-gray-400" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 20">
                                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m19 19-4-4m0-7A7 7 0 1 1 1 8a7 7 0 0 1 14 0Z"/>
                                        </svg>
                                    </div>
                                    <form action="{{ route('admin.rooms.find')}}" method="get">
                                        <input type="text" name="search" id="table-search-users" class="block pt-2 ps-10 text-sm text-gray-900 border border-gray-300 rounded-lg w-80 bg-gray-50 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" placeholder="Search for users">
                                    </form>
                                </div>
                            </div>
                            <table class="w-full text-sm text-left rtl:text-right text-gray-500 dark:text-gray-400">
                                <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                                    <tr>
                                        <th scope="col" class="px-6 py-3">
                                            ID
                                        </th>
                                        <th scope="col" class="px-6 py-3">
                                            Hotel_id
                                        </th>
                                        <th scope="col" class="px-6 py-3">
                                            Room_number
                                        </th>
                                        <th scope="col" class="px-6 py-3">
                                            Room_type
                                        </th>
                                        <th scope="col" class="px-6 py-3">
                                            Size_m2
                                        </th>
                                        <th scope="col" class="px-6 py-3">
                                            View
                                        </th>
                                        <th scope="col" class="px-6 py-3">
                                            Adult
                                        </th>
                                        <th scope="col" class="px-6 py-3">
                                            Children
                                        </th>
                                        <th scope="col" class="px-6 py-3">
                                            Price
                                        </th>
                                        <th scope="col" class="px-6 py-3">
                                            Description
                                        </th>
                                        <th scope="col" class="px-6 py-3">
                                            Images
                                        </th>
                                        <th scope="col" class="px-6 py-3">
                                            Action
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($rooms as $room)
                                    <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700 border-gray-200 hover:bg-gray-50 dark:hover:bg-gray-600">
                                        <td class="px-6 py-4">
                                            {{ $room->id }}
                                        </td>
                                        <td class="px-6 py-4">
                                            {{ $room->hotel_id}} 
                                        </td>
                                        <td class="px-6 py-4">
                                            {{ $room->room_number}}
                                        </td>
                                        <td class="px-6 py-4">
                                            {{ $room->room_type}}
                                        </td>
                                        <td class="px-6 py-4">
                                            {{ $room->size_m2}}
                                        </td>
                                        <td class="px-6 py-4">
                                            {{ $room->view}}
                                        </td>
                                        <td class="px-6 py-4">
                                            {{ $room->max_adult}}
                                        </td>
                                        <td class="px-6 py-4">
                                            {{ $room->max_children}}
                                        </td>
                                        <td class="px-6 py-4">
                                            {{ $room->price}}
                                        </td>
                                        <td class="px-6 py-4">
                                            {{ $room->description}}
                                        </td>
                                        <td class="px-6 py-4">
                                            <a href="{{ route('admin.images.index',$room->id)}}">
                                                    <button type="create" class="text-white bg-gradient-to-r from-blue-500 via-blue-600 to-blue-700 hover:bg-gradient-to-br focus:ring-4 focus:outline-none focus:ring-blue-300 dark:focus:ring-blue-800 shadow-lg shadow-blue-500/50 dark:shadow-lg dark:shadow-blue-800/80 font-medium rounded-lg text-sm px-5 py-2.5 text-center me-2 mb-2 ">{{ ('Upload') }}</button>
                                            </a>
                                        </td>
                                        <td>
                                            <div class="flex space-x-2">
                                                <a href="{{ route('admin.rooms.edit',$room->id)}}">
                                                    <button type="edit" class="text-white bg-gradient-to-r from-blue-500 via-blue-600 to-blue-700 hover:bg-gradient-to-br focus:ring-4 focus:outline-none focus:ring-blue-300 dark:focus:ring-blue-800 shadow-lg shadow-blue-500/50 dark:shadow-lg dark:shadow-blue-800/80 font-medium rounded-lg text-sm px-5 py-2.5 text-center me-2 mb-2 ">{{ ('Edit') }}</button>
                                                </a>
                                                <form action="{{ route('admin.rooms.destroy',[$room->id] ) }}" method="post">
                                                    @method('delete')
                                                    @csrf
                                                    <button type="delete" class="text-white bg-gradient-to-r from-red-400 via-red-500 to-red-600 hover:bg-gradient-to-br focus:ring-4 focus:outline-none focus:ring-red-300 dark:focus:ring-red-800 shadow-lg shadow-red-500/50 dark:shadow-lg dark:shadow-red-800/80 font-medium rounded-lg text-sm px-5 py-2.5 text-center me-2 mb-2">{{ ('Delete') }}</button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                    @empty
                                        <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700 border-gray-200 hover:bg-gray-50 dark:hover:bg-gray-600">
                                            <td colspan="5" class="text-center py-4">No Rooms yet!</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

