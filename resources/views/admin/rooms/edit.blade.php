<x-app-layout>
    <div class="flex">
        @include('admin.dashboard')
        <div class="p-4 flex-1">
            <div class="p-4 sm:ml-64">
                <div class="mt-14">
                    <form class="relative bg-white rounded-lg shadow-sm dark:bg-gray-700" method="POST" action="{{  route('admin.rooms.update',$room) }}">
                    @csrf
                    @method('PUT')
                <div class="flex items-start justify-between p-4 border-b rounded-t dark:border-gray-600 border-gray-200">
                    <h3 class="text-xl font-semibold text-gray-900 dark:text-white">
                        Edit Room
                    </h3>
                </div>
                <div class="p-6 space-y-6">
                    <div class="grid grid-cols-6 gap-6">
                        <div class="col-span-6 sm:col-span-3">
                            <label for="hotel_id" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Hotel_id</label>
                            <input type="hidden" hotel_id="id" id="id" class="shadow-xs bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-600 focus:border-blue-600 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" required="" value="{{ $room->id }}" >
                            <input type="number" name="hotel_id" id="hotel_id" class="shadow-xs bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-600 focus:border-blue-600 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" required="" value="{{ old('hotel_id', $room->hotel_id) }}">
                            <x-input-error :messages="$errors->get('hotel_id')" class="mt-2" />
                        </div>
                        <div class="col-span-6 sm:col-span-3">
                            <label for="room_number" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">room_number</label>
                            <input type="number" name="room_number" id="room_number" class="shadow-xs bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-600 focus:border-blue-600 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" required="" value="{{ old('room_number', $room->room_number) }}">
                            <x-input-error :messages="$errors->get('room_number')" class="mt-2" />
                        </div>
                        <div class="col-span-6 sm:col-span-3">
                            <label for="room_type" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">room_type</label>
                            <input type="text" name="room_type" id="room_type" class="shadow-xs bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-600 focus:border-blue-600 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" required="" value="{{ old('room_type', $room->room_type) }}">
                            <x-input-error :messages="$errors->get('room_type')" class="mt-2" />
                        </div>
                        <div class="col-span-6 sm:col-span-3">
                            <label for="integer" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Size_m2</label>
                            <input type="integer" name="size_m2" id="size_m2" class="shadow-xs bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-600 focus:border-blue-600 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500 h-20" required="" value="{{ old('size_m2', $room->size_m2) }}"></input>
                            <x-input-error :messages="$errors->get('size_m2')" class="mt-2" />
                        </div>
                        <div class="col-span-6 sm:col-span-3">
                            <label for="view" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">view</label>
                            <input type="text" name="view" id="view" class="shadow-xs bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-600 focus:border-blue-600 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" required="" value="{{ old('view', $room->view) }}">
                            <x-input-error :messages="$errors->get('view')" class="mt-2" />
                        </div>
                        <div class="col-span-6 sm:col-span-3">
                            <label for="max_adult" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">max_adult</label>
                            <input type="number" name="max_adult" id="max_adult" class="shadow-xs bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-600 focus:border-blue-600 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" required="" value="{{ old('max_adult', $room->max_adult) }}">
                            <x-input-error :messages="$errors->get('max_adult')" class="mt-2" />
                        </div>
                        <div class="col-span-6 sm:col-span-3">
                            <label for="max_children" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">max_children</label>
                            <input type="number" name="max_children" id="max_children" class="shadow-xs bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-600 focus:border-blue-600 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" required="" value="{{ old('max_children', $room->max_children) }}">
                            <x-input-error :messages="$errors->get('max_children')" class="mt-2" />
                        </div>
                        <div class="col-span-6 sm:col-span-3">
                            <label for="price" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">price</label>
                            <input type="number" name="price" id="price" class="shadow-xs bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-600 focus:border-blue-600 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" required="" value="{{ old('price', $room->price) }}">
                            <x-input-error :messages="$errors->get('price')" class="mt-2" />
                        </div>
                        <div class="col-span-6 sm:col-span-3">
                            <label for="currency" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">currency</label>
                            <input type="text" name="currency" id="currency" class="shadow-xs bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-600 focus:border-blue-600 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" required="" value="{{ old('currency', $room->currency) }}">
                            <x-input-error :messages="$errors->get('currency')" class="mt-2" />
                        </div>
                        <div class="col-span-6 sm:col-span-3">
                            <label for="text" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Description</label>
                            <textarea type="text" name="description" id="description" class="shadow-xs bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-600 focus:border-blue-600 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" required="">{{ old('description', $room->description) }}</textarea>
                            <x-input-error :messages="$errors->get('description')" class="mt-2" />
                        </div>
                        <div class="col-span-6 sm:col-span-3">
                             <label class="form-label">Amenities</label><br>
                                @foreach($amenities as $amenity)
                                    <div class="form-check form-check-inline">
                                        <input type="checkbox"
                                            name="amenities[]"
                                            value="{{ $amenity->id }}"
                                            class="form-check-input"
                                            id="amenity{{ $amenity->id }}"
                                            {{ in_array($amenity->id, $room->amenities->pluck('id')->toArray()) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="amenity{{ $amenity->id }}">
                                            {{ $amenity->name }}
                                        </label>
                                    </div>
                                @endforeach
                            <x-input-error :messages="$errors->get('amenities')" class="mt-2" />
                        </div>
                    </div>
                </div>
                <div class="flex items-center p-6 space-x-3 rtl:space-x-reverse border-t border-gray-200 rounded-b dark:border-gray-600">
                    <button type="submit" class="text-white bg-gradient-to-r from-blue-500 via-blue-600 to-blue-700 hover:bg-gradient-to-br focus:ring-4 focus:outline-none focus:ring-blue-300 dark:focus:ring-blue-800 shadow-lg shadow-blue-500/50 dark:shadow-lg dark:shadow-blue-800/80 font-medium rounded-lg text-sm px-5 py-2.5 text-center me-2 mb-2 ">Edit</button>
                </div>
            </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>