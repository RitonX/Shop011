

<x-admin-layout>
    <x-slot name="title">افزودن محصول</x-slot>

    <div class="max-w-3xl mx-auto p-8 bg-white shadow-lg rounded-xl">

        <h2 class="text-2xl font-bold mb-6 text-gray-800">افزودن محصول جدید</h2>

        <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf

            {{-- نام محصول --}}
            <div>
                <label class="block mb-1 text-gray-700 font-medium">نام محصول</label>
                <input type="text" name="name" class="w-full border border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 rounded-lg p-3 transition">
            </div>

            {{-- دسته‌بندی --}}
            <div>
                <label class="block mb-1 text-gray-700 font-medium">دسته‌بندی</label>
                <select name="category_id" class="w-full border border-gray-300 p-3 rounded-lg focus:border-blue-500 focus:ring focus:ring-blue-200 transition">
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>

            {{-- قیمت‌ها --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label class="block mb-1 text-gray-700 font-medium">قیمت تک (تومان)</label>
                    <input type="number" name="price_single" class="w-full border border-gray-300 p-3 rounded-lg focus:border-blue-500 focus:ring focus:ring-blue-200 transition">
                </div>

                <div>
                    <label class="block mb-1 text-gray-700 font-medium">قیمت عمده (تومان)</label>
                    <input type="number" name="price_wholesale" class="w-full border border-gray-300 p-3 rounded-lg focus:border-blue-500 focus:ring focus:ring-blue-200 transition">
                </div>
            </div>

            {{-- برند و وزن --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label class="block mb-1 text-gray-700 font-medium">برند</label>
                    <input type="text" name="brand" class="w-full border border-gray-300 p-3 rounded-lg focus:border-blue-500 focus:ring focus:ring-blue-200 transition">
                </div>

                <div>
                    <label class="block mb-1 text-gray-700 font-medium">وزن</label>
                    <input type="text" name="weight" class="w-full border border-gray-300 p-3 rounded-lg focus:border-blue-500 focus:ring focus:ring-blue-200 transition">
                </div>
            </div>

            {{-- نوع محصول --}}
            <div>
                <label class="block mb-1 text-gray-700 font-medium">نوع محصول</label>
                <input type="text" name="type" class="w-full border border-gray-300 p-3 rounded-lg focus:border-blue-500 focus:ring focus:ring-blue-200 transition">
            </div>

            {{-- توضیحات --}}
            <div>
                <label class="block mb-1 text-gray-700 font-medium">توضیحات</label>
                <textarea name="description" rows="4" class="w-full border border-gray-300 p-3 rounded-lg focus:border-blue-500 focus:ring focus:ring-blue-200 transition"></textarea>
            </div>

            {{-- Dropzone تصاویر --}}
            <div>
                <label class="block mb-2 font-medium text-gray-700">تصاویر محصول</label>

                <div
                    id="dropzone"
                    class="flex items-center justify-center border-2 border-dashed border-gray-300 rounded-xl p-10 bg-gray-50 hover:bg-gray-100 transition cursor-pointer text-gray-500">

                    <div>
                        <svg class="mx-auto w-12 h-12 text-gray-400 mb-3" fill="none" stroke-width="1.5" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M3 16.5V19a2 2 0 002 2h14a2 2 0 002-2v-2.5m-4.5-4.5L12 6m0 0L7.5 12m4.5-6v12" />
                        </svg>
                        <p class="text-sm">برای آپلود، فایل را بکشید و رها کنید یا کلیک کنید</p>
                    </div>

                    <input type="file" id="productImages" name="images[]" multiple class="hidden">
                </div>

                <div id="imagePreview" class="flex flex-wrap gap-4 mt-4"></div>
            </div>

            <button class="bg-blue-600 hover:bg-blue-700 transition text-white px-6 py-3 rounded-lg font-medium shadow">
                ثبت محصول
            </button>
        </form>

    </div>

    <script>
        const dropzone = document.getElementById('dropzone');
        const input = document.getElementById('productImages');
        const preview = document.getElementById('imagePreview');

        dropzone.addEventListener('click', () => input.click());

        dropzone.addEventListener('dragover', (e) => {
            e.preventDefault();
            dropzone.classList.add('bg-gray-100');
        });

        dropzone.addEventListener('dragleave', () => dropzone.classList.remove('bg-gray-100'));

        dropzone.addEventListener('drop', (e) => {
            e.preventDefault();
            dropzone.classList.remove('bg-gray-100');
            input.files = e.dataTransfer.files;
            showPreview(e.dataTransfer.files);
        });

        input.addEventListener('change', function () {
            showPreview(this.files);
        });

        function showPreview(files) {
            preview.innerHTML = '';

            [...files].forEach(file => {
                const reader = new FileReader();

                reader.onload = (e) => {
                    const container = document.createElement('div');
                    container.className = "w-28 h-28 rounded-lg overflow-hidden shadow border";

                    const img = document.createElement('img');
                    img.src = e.target.result;
                    img.className = "w-full h-full object-cover";

                    container.appendChild(img);
                    preview.appendChild(container);
                };

                reader.readAsDataURL(file);
            });
        }
    </script>
</x-admin-layout>
