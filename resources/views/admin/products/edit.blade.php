<x-admin-layout>

    <x-slot name="title">ویرایش محصول: {{ $product->name }}</x-slot>

    <div class="p-6 max-w-4xl mx-auto">

        <!-- بخش نمایش خطاها -->
        @if ($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4">
                <strong class="font-bold">خطا!</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- فرم اصلی ویرایش محصول و آپلود عکس جدید -->
        <form action="{{ route('admin.products.update', $product->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6 bg-white p-6 rounded-lg shadow-md mb-8">
            @csrf
            @method('PUT')

            <div>
                <label class="block font-medium text-gray-700">نام محصول</label>
                <input type="text" name="name" value="{{ old('name', $product->name) }}" class="w-full border-gray-300 rounded-md p-2 mt-1">
            </div>

            <div>
                <label class="block font-medium text-gray-700">دسته‌بندی</label>
                <select name="category_id" class="w-full border-gray-300 rounded-md p-2 mt-1">
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ old('category_id', $product->category_id) == $cat->id ? 'selected' : '' }}>
                            {{ $cat->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block font-medium text-gray-700">قیمت تک (تومان)</label>
                    <input type="number" name="price_single" value="{{ old('price_single', $product->price_single) }}" class="w-full border-gray-300 rounded-md p-2 mt-1">
                </div>
                <div>
                    <label class="block font-medium text-gray-700">قیمت عمده (تومان) (اختیاری)</label>
                    <input type="number" name="price_wholesale" value="{{ old('price_wholesale', $product->price_wholesale) }}" class="w-full border-gray-300 rounded-md p-2 mt-1">
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div>
                    <label class="block font-medium text-gray-700">برند</label>
                    <input type="text" name="brand" value="{{ old('brand', $product->brand) }}" class="w-full border-gray-300 rounded-md p-2 mt-1">
                </div>
                <div>
                    <label class="block font-medium text-gray-700">وزن</label>
                    <input type="text" name="weight" value="{{ old('weight', $product->weight) }}" class="w-full border-gray-300 rounded-md p-2 mt-1">
                </div>
                <div>
                    <label class="block font-medium text-gray-700">نوع محصول</label>
                    <input type="text" name="type" value="{{ old('type', $product->type) }}" class="w-full border-gray-300 rounded-md p-2 mt-1">
                </div>
            </div>

            <div>
                <label class="block font-medium text-gray-700">توضیحات</label>
                <textarea name="description" rows="4" class="w-full border-gray-300 rounded-md p-2 mt-1">{{ old('description', $product->description) }}</textarea>
            </div>

            <!-- بخش آپلود تصاویر جدید -->
            <div class="mt-6 pt-6 border-t">
                <label class="block mb-2 font-medium text-gray-700">آپلود تصاویر جدید (در صورت نیاز)</label>
                <div id="dropzone" class="border-2 border-dashed rounded-lg p-8 text-center cursor-pointer bg-gray-50">
                    <p class="text-gray-500">فایل‌ها را بکشید و اینجا رها کنید یا برای انتخاب کلیک کنید</p>
                    <input type="file" id="productImages" name="images[]" multiple class="hidden">
                </div>
                <div id="imagePreview" class="flex flex-wrap gap-4 mt-4"></div>
            </div>

            <div class="flex justify-end pt-6">
                <button type="submit" class="bg-indigo-600 text-white px-6 py-2 rounded-md hover:bg-indigo-700">
                    ذخیره تغییرات و آپلود عکس جدید
                </button>
            </div>
        </form>
        <!-- پایان فرم اصلی ویرایش -->


        <!-- مدیریت عکس های فعلی (کاملا جدا از فرم بالا) -->
        <div class="bg-white p-6 rounded-lg shadow-md">
            <h3 class="font-bold text-lg border-b pb-2">مدیریت تصاویر فعلی محصول</h3>
            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-4 mt-4">
                @forelse($product->images as $image)
                    <div class="relative border rounded-lg p-2 shadow-sm bg-gray-50">
                        <img src="{{ asset('storage/'.$image->image) }}" class="w-full h-32 object-cover rounded-md">
                        
                        @if($image->is_featured)
                            <span class="absolute top-1 right-1 bg-green-600 text-white text-xs px-2 py-1 rounded-full">اصلی</span>
                        @endif
                        
                        <div class="flex items-center justify-center gap-2 mt-3">
                            <!-- فرم حذف عکس -->
                            <form action="{{ route('admin.products.deleteImage', $image->id) }}" method="POST" onsubmit="return confirm('آیا از حذف این تصویر مطمئن هستید؟');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="bg-red-100 text-red-600 px-2 py-1 rounded hover:bg-red-200 text-xs font-semibold">حذف</button>
                            </form>

                            @unless($image->is_featured)
                                <!-- فرم اصلی کردن عکس -->
                                <form method="POST" action="{{ route('admin.products.image.featured', $image->id) }}">
                                    @csrf
                                    <button type="submit" class="bg-blue-100 text-blue-600 px-2 py-1 rounded hover:bg-blue-200 text-xs font-semibold">انتخاب اصلی</button>
                                </form>
                            @endunless
                        </div>
                    </div>
                @empty
                    <p class="text-gray-500 col-span-full">این محصول در حال حاضر تصویری ندارد.</p>
                @endforelse
            </div>
        </div>

    </div>

    <!-- اسکریپت جاوا اسکریپت برای درگ و دراپ -->
    <script>
        const dropzone = document.getElementById('dropzone');
        const input = document.getElementById('productImages');
        const previewContainer = document.getElementById('imagePreview');

        dropzone.addEventListener('click', () => input.click());
        dropzone.addEventListener('dragover', (e) => {
            e.preventDefault();
            dropzone.classList.add('bg-indigo-50', 'border-indigo-500');
        });
        dropzone.addEventListener('dragleave', () => {
            dropzone.classList.remove('bg-indigo-50', 'border-indigo-500');
        });
        dropzone.addEventListener('drop', (e) => {
            e.preventDefault();
            dropzone.classList.remove('bg-indigo-50', 'border-indigo-500');
            input.files = e.dataTransfer.files;
            showPreview(input.files);
        });
        input.addEventListener('change', () => showPreview(input.files));

        function showPreview(files) {
            previewContainer.innerHTML = '';
            for (const file of files) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const div = document.createElement('div');
                    div.className = "relative w-28 h-28 border rounded-lg overflow-hidden shadow-sm";
                    const img = document.createElement('img');
                    img.src = e.target.result;
                    img.className = "w-full h-full object-cover";
                    div.appendChild(img);
                    previewContainer.appendChild(div);
                }
                reader.readAsDataURL(file);
            }
        }
    </script>
</x-admin-layout>
