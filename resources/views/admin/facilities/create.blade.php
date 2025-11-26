<x-app-layout>
    <div class="flex">
        @include('admin.dashboard')
        <div class="p-4 flex-1">
            <div class="p-4 sm:ml-64">
                <div class="mt-14">
                    <form class="relative bg-white rounded-lg shadow-sm dark:bg-gray-700" method="POST" action="{{ route('admin.facilities.store') }}">
                        @csrf
                        <div class="flex items-start justify-between p-4 border-b rounded-t dark:border-gray-600 border-gray-200">
                            <h3 class="text-xl font-semibold text-gray-900 dark:text-white">
                                Create Facility
                            </h3>
                        </div>
                        <div class="p-6 space-y-6">
                            <div class="grid grid-cols-6 gap-6">
                                {{-- Hotels Multi-Select --}}
                                <div class="col-span-6 sm:col-span-6">
                                    <label for="hotels" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Select Hotels</label>
                                    <div class="max-h-48 overflow-y-auto border border-gray-300 rounded-lg p-3 bg-gray-50 dark:bg-gray-600">
                                        @foreach($hotels as $hotel)
                                            <label class="flex items-center mb-3 p-2 hover:bg-gray-100 dark:hover:bg-gray-500 rounded cursor-pointer">
                                                <input type="checkbox" name="hotels[]" value="{{ $hotel->id }}" 
                                                       class="rounded border-gray-300 text-blue-600 focus:ring-blue-500 mr-3 dark:bg-gray-700 dark:border-gray-600"
                                                       {{ in_array($hotel->id, old('hotels', [])) ? 'checked' : '' }}>
                                                <div>
                                                    <span class="font-medium text-gray-800 dark:text-white">{{ $hotel->name }}</span>
                                                    <span class="text-sm text-gray-500 dark:text-gray-300 ml-2">⭐ {{ $hotel->star_rating }}/5</span>
                                                </div>
                                            </label>
                                        @endforeach
                                    </div>
                                    <x-input-error :messages="$errors->get('hotels')" class="mt-2" />
                                    @if($errors->has('hotels.*'))
                                        <p class="text-red-500 text-sm mt-1">Please select valid hotels</p>
                                    @endif
                                </div>

                                {{-- Facility Name --}}
                                <div class="col-span-6 sm:col-span-3">
                                    <label for="name" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Facility Name</label>
                                    <input type="text" name="name" id="name" value="{{ old('name') }}"
                                        class="shadow-sm bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-600 focus:border-blue-600 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:text-white" 
                                        placeholder="e.g., Swimming Pool" required>
                                    <x-input-error :messages="$errors->get('name')" class="mt-2" />
                                </div>

                                {{-- Facility Category --}}
                                <div class="col-span-6 sm:col-span-3">
                                    <label for="category" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Category</label>
                                    <select name="category" id="category" 
                                        class="shadow-sm bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-600 focus:border-blue-600 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:text-white" required>
                                        <option value="">Select Category</option>
                                        <option value="pool" {{ old('category') == 'pool' ? 'selected' : '' }}>Pool & Recreation</option>
                                        <option value="fitness" {{ old('category') == 'fitness' ? 'selected' : '' }}>Fitness & Wellness</option>
                                        <option value="dining" {{ old('category') == 'dining' ? 'selected' : '' }}>Dining & Bar</option>
                                        <option value="business" {{ old('category') == 'business' ? 'selected' : '' }}>Business</option>
                                        <option value="service" {{ old('category') == 'service' ? 'selected' : '' }}>Services</option>
                                        <option value="transport" {{ old('category') == 'transport' ? 'selected' : '' }}>Transportation</option>
                                        <option value="parking" {{ old('category') == 'parking' ? 'selected' : '' }}>Parking</option>
                                        <option value="family" {{ old('category') == 'family' ? 'selected' : '' }}>Family & Kids</option>
                                        <option value="entertainment" {{ old('category') == 'entertainment' ? 'selected' : '' }}>Entertainment</option>
                                    </select>
                                    <x-input-error :messages="$errors->get('category')" class="mt-2" />
                                </div>

                                {{-- SVG Icon --}}
                                <div class="col-span-6 sm:col-span-6">
                                    <label for="svg_icon" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">SVG Icon</label>
                                    <textarea name="svg_icon" id="svg_icon" rows="4"
                                        class="shadow-sm bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-600 focus:border-blue-600 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:text-white font-mono text-sm"
                                        placeholder='&lt;svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20"&gt;...&lt;/svg&gt;'
                                        required>{{ old('svg_icon') }}</textarea>
                                    <x-input-error :messages="$errors->get('svg_icon')" class="mt-2" />
                                    <p class="text-gray-500 text-sm mt-1 dark:text-gray-400">Paste the full SVG code. Use class="w-6 h-6" for consistent sizing.</p>
                                </div>
                            </div>
                        </div>
                        <div class="flex items-center p-6 space-x-3 rtl:space-x-reverse border-t border-gray-200 rounded-b dark:border-gray-600">
                            <button type="submit" class="text-white bg-gradient-to-r from-blue-500 via-blue-600 to-blue-700 hover:bg-gradient-to-br focus:ring-4 focus:outline-none focus:ring-blue-300 dark:focus:ring-blue-800 shadow-lg shadow-blue-500/50 dark:shadow-lg dark:shadow-blue-800/80 font-medium rounded-lg text-sm px-5 py-2.5 text-center me-2 mb-2">Create Facility</button>
                            <a href="{{ route('admin.facilities.index') }}" class="text-gray-900 bg-white border border-gray-300 focus:outline-none hover:bg-gray-100 focus:ring-4 focus:ring-gray-200 font-medium rounded-lg text-sm px-5 py-2.5 me-2 mb-2 dark:bg-gray-800 dark:text-white dark:border-gray-600 dark:hover:bg-gray-700 dark:hover:border-gray-600 dark:focus:ring-gray-700">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Select All Hotels functionality
        document.addEventListener('DOMContentLoaded', function() {
            const selectAllCheckbox = document.getElementById('selectAllHotels');
            const hotelCheckboxes = document.querySelectorAll('input[name="hotels[]"]');
            
            if (selectAllCheckbox) {
                selectAllCheckbox.addEventListener('change', function() {
                    hotelCheckboxes.forEach(checkbox => {
                        checkbox.checked = selectAllCheckbox.checked;
                    });
                });
            }

            // Update select all checkbox state when individual checkboxes change
            hotelCheckboxes.forEach(checkbox => {
                checkbox.addEventListener('change', function() {
                    const allChecked = Array.from(hotelCheckboxes).every(cb => cb.checked);
                    const someChecked = Array.from(hotelCheckboxes).some(cb => cb.checked);
                    
                    if (selectAllCheckbox) {
                        selectAllCheckbox.checked = allChecked;
                        selectAllCheckbox.indeterminate = someChecked && !allChecked;
                    }
                });
            });
        });
    </script>
</x-app-layout>