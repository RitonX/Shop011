<x-admin-layout>

<x-slot name="title">مدیریت محصولات</x-slot>

<div class="p-4 sm:p-6">

    <!-- هدر -->
    <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-3 mb-5">
        <h2 class="text-xl font-bold">محصولات</h2>

        <div class="flex flex-wrap gap-2">
            <a href="{{ route('admin.products.import.form') }}"
               class="bg-green-600 text-white px-4 py-2 rounded text-sm text-center flex-1 sm:flex-none">
                ورود از اکسل
            </a>
            <a href="{{ route('admin.products.create') }}"
               class="bg-blue-600 text-white px-4 py-2 rounded text-sm text-center flex-1 sm:flex-none">
                افزودن محصول جدید
            </a>
        </div>
    </div>

    <!-- === جدول دسکتاپ === -->
    <div class="hidden md:block bg-white rounded-xl shadow overflow-hidden">
        <table class="w-full text-right text-sm">
            <thead class="bg-gray-100">
                <tr>
                    <th class="p-3">تصویر</th>
                    <th class="p-3">نام</th>
                    <th class="p-3">دسته</th>
                    <th class="p-3">قیمت</th>
                    <th class="p-3">عملیات</th>
                </tr>
            </thead>
            <tbody>
                @foreach($products as $product)
                <tr class="border-t hover:bg-gray-50">
                    <td class="p-3">
                        @if($product->images->first())
                        <img src="{{ asset('storage/'.$product->images->first()->image) }}"
                             class="w-14 h-14 rounded-lg object-cover">
                        @else
                        <div class="w-14 h-14 bg-gray-100 rounded-lg flex items-center justify-center">
                            <svg class="w-6 h-6 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14"/>
                            </svg>
                        </div>
                        @endif
                    </td>
                    <td class="p-3 font-medium text-gray-800">{{ $product->name }}</td>
                    <td class="p-3 text-gray-600">{{ $product->category->name ?? '-' }}</td>
                    <td class="p-3 font-mono">{{ number_format($product->price_single) }} تومان</td>
                    <td class="p-3">
                        <div class="flex gap-3">
                            <a href="{{ route('admin.products.show', $product->id) }}" class="text-blue-600 hover:underline">نمایش</a>
                            <a href="{{ route('admin.products.edit', $product->id) }}" class="text-yellow-600 hover:underline">ویرایش</a>
                            <form action="{{ route('admin.products.destroy', $product->id) }}" method="POST">
                                @csrf @method('DELETE')
                                <button class="text-red-600 hover:underline" onclick="return confirm('حذف شود؟')">حذف</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- === کارت‌های موبایل === -->
    <div class="md:hidden space-y-3">
        @foreach($products as $product)
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4">
            <div class="flex gap-3">
                <!-- تصویر -->
                @if($product->images->first())
                <img src="{{ asset('storage/'.$product->images->first()->image) }}"
                     class="w-16 h-16 rounded-lg object-cover flex-shrink-0">
                @else
                <div class="w-16 h-16 bg-gray-100 rounded-lg flex items-center justify-center flex-shrink-0">
                    <svg class="w-6 h-6 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14"/>
                    </svg>
                </div>
                @endif

                <!-- اطلاعات -->
                <div class="flex-1 min-w-0">
                    <h3 class="font-bold text-gray-800 text-sm truncate">{{ $product->name }}</h3>
                    <p class="text-xs text-gray-500 mt-0.5">{{ $product->category->name ?? '-' }}</p>
                    <p class="text-sm font-mono font-bold text-indigo-600 mt-1">
                        {{ number_format($product->price_single) }} تومان
                    </p>
                </div>
            </div>

            <!-- دکمه‌ها -->
            <div class="flex gap-2 mt-3 pt-3 border-t border-gray-100">
                <a href="{{ route('admin.products.show', $product->id) }}"
                   class="flex-1 text-center py-1.5 bg-blue-50 text-blue-600 rounded-lg text-xs font-medium">
                    نمایش
                </a>
                <a href="{{ route('admin.products.edit', $product->id) }}"
                   class="flex-1 text-center py-1.5 bg-yellow-50 text-yellow-600 rounded-lg text-xs font-medium">
                    ویرایش
                </a>
                <form action="{{ route('admin.products.destroy', $product->id) }}" method="POST" class="flex-1">
                    @csrf @method('DELETE')
                    <button class="w-full py-1.5 bg-red-50 text-red-600 rounded-lg text-xs font-medium"
                            onclick="return confirm('حذف شود؟')">
                        حذف
                    </button>
                </form>
            </div>
        </div>
        @endforeach
    </div>

</div>

</x-admin-layout>
