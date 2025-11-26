<x-app-layout>
    <div class="flex">
        @include('admin.dashboard')
        <div class="p-4 flex-1">
            <div class="p-4 sm:ml-64">
                <div class="mt-14">
                    <form class="relative bg-white rounded-lg shadow-sm dark:bg-gray-700" method="post" action="{{ route('admin.images.store',$id) }}" enctype="multipart/form-data">
                    @csrf
                <div class="flex items-start justify-between p-4 border-b rounded-t dark:border-gray-600 border-gray-200">
                    <h3 class="text-xl font-semibold text-gray-900 dark:text-white">
                        Create Images
                    </h3>
                </div>
                <div class="p-6 space-y-6">
                    @if ($errors->any())
                        <ul class="alert alert-warning">
                            @foreach($errors->all() as $error)
                            <li>{{$error}}</li>
                            @endforeach
                        </ul>
                    @endif
                    <div class="grid grid-cols-6 gap-6">
                        <div class="col-span-6 sm:col-span-3">
                            <label for="room_id" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Room_id</label>
                            <input type="room_id" name="room_id" readonly class="shadow-xs bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-600 focus:border-blue-600 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" value="{{ $id }}">
                            <x-input-error :messages="$errors->get('id')" class="mt-2" />
                        </div>
                        <div class="col-span-6 sm:col-span-3"> 
                            <label for="file" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                Upload Images (Max:20 images only)
                            </label>
                            <input type="file" name="images[]" multiple id="imageInput" accept="image/*"
                            class="shadow-xs bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg 
                                    focus:ring-blue-600 focus:border-blue-600 block w-full p-2.5 
                                    dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 
                                    dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                            />
                            <x-input-error :messages="$errors->get('images')" class="mt-2" />
                            <x-input-error :messages="$errors->get('images.*')" class="mt-2" />
                        </div>
                    </div>
                </div>
                <div class="flex items-center p-6 space-x-3 rtl:space-x-reverse border-t border-gray-200 rounded-b dark:border-gray-600">
                    <a href="{{ route('admin.images.index',$id) }}">
                        <button class="text-white bg-gradient-to-r from-yellow-400 via-yellow-500 to-yellow-600 hover:bg-gradient-to-br focus:ring-4 focus:outline-none focus:ring-yellow-300 dark:focus:ring-yellow-800 shadow-lg shadow-yellow-500/50 dark:shadow-lg dark:shadow-yellow-800/80 font-medium rounded-lg text-sm px-5 py-2.5 text-center me-2 mb-2" type="button" onclick="notClick()">Back</button>
                    </a>
                    <button type="submit" class="text-white bg-gradient-to-r from-blue-500 via-blue-600 to-blue-700 hover:bg-gradient-to-br focus:ring-4 focus:outline-none focus:ring-blue-300 dark:focus:ring-blue-800 shadow-lg shadow-blue-500/50 dark:shadow-lg dark:shadow-blue-800/80 font-medium rounded-lg text-sm px-5 py-2.5 text-center me-2 mb-2 ">Create</button>
                    
                </div>
            </form>
            <div id="imagePreview" class="grid grid-cols-2 md:grid-cols-4 gap-4 mt-4"></div>
            <script>
            document.getElementById("imageInput").addEventListener("change", function () {
                const imagePreview = document.getElementById("imagePreview");
                imagePreview.innerHTML = ""; 

                const files = Array.from(this.files);

                files.forEach((file) => {
                if (!file.type.startsWith("image/")) return; 

                const reader = new FileReader();
                reader.onload = function (e) {
                    const img = document.createElement("img");
                    img.src = e.target.result;
                    img.alt = "Image Preview";
                    img.className = "h-48 w-full object-cover rounded-lg shadow-md";

                    const wrapper = document.createElement("div");
                    wrapper.appendChild(img);
                    imagePreview.appendChild(wrapper); // add to grid, don’t overwrite
                };
                reader.readAsDataURL(file);
                });
            });
            </script>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>