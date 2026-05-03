<x-admin-layout>
    <x-slot name="title">مدیریت دسته‌بندی‌ها</x-slot>

    <div class="p-4 sm:p-6">

        <!-- هدر -->
        <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-3 mb-6">
            <h2 class="text-xl sm:text-2xl font-bold">دسته‌بندی‌ها</h2>
            <a href="{{ route('admin.categories.create') }}"
               class="bg-blue-600 text-white px-4 py-2 rounded text-sm text-center">
                افزودن دسته‌بندی
            </a>
        </div>

        <!-- === جدول دسکتاپ === -->
        <div class="hidden md:block bg-white rounded-xl shadow overflow-hidden">
            <table class="w-full text-right text-sm border-collapse">
                <thead>
                    <tr class="bg-gray-100 border-b">
                        <th class="p-4">تصویر</th>
                        <th class="p-4">نام</th>
                        <th class="p-4">والد</th>
                        <th class="p-4">عملیات</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($categories as $category)
                    <tr class="border-b hover:bg-gray-50">
                        <td class="p-4">
                            @if($category->image)
                                <img src="{{ asset('storage/'.$category->image) }}" class="w-14 h-14 object-cover rounded-lg">
                            @else
                                <div class="w-14 h-14 bg-gray-100 rounded-lg"></div>
                            @endif
                        </td>
                        <td class="p-4 font-medium">{{ $category->name }}</td>
                        <td class="p-4 text-gray-600">{{ $category->parent->name ?? 'اصلی' }}</td>
                        <td class="p-4">
                            <div class="flex gap-3">
                                <a href="{{ route('admin.categories.edit', $category->id) }}" class="text-yellow-600 hover:underline">ویرایش</a>
                                <form action="{{ route('admin.categories.destroy', $category->id) }}" method="POST">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:underline" onclick="return confirm('مطمئنید؟')">حذف</button>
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
            @foreach($categories as $category)
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4">
                <div class="flex gap-3 items-center">
                    @if($category->image)
                        <img src="{{ asset('storage/'.$category->image) }}" class="w-14 h-14 object-cover rounded-lg flex-shrink-0">
                    @else
                        <div class="w-14 h-14 bg-gray-100 rounded-lg flex-shrink-0"></div>
                    @endif

                    <div class="flex-1 min-w-0">
                        <h3 class="font-bold text-gray-800 text-sm">{{ $category->name }}</h3>
                        <p class="text-xs text-gray-500 mt-0.5">
                            والد: {{ $category->parent->name ?? 'اصلی' }}
                        </p>
                    </div>
                </div>

                <div class="flex gap-2 mt-3 pt-3 border-t border-gray-100">
                    <a href="{{ route('admin.categories.edit', $category->id) }}"
                       class="flex-1 text-center py-1.5 bg-yellow-50 text-yellow-600 rounded-lg text-xs font-medium">
                        ویرایش
                    </a>
                    <form action="{{ route('admin.categories.destroy', $category->id) }}" method="POST" class="flex-1">
                        @csrf @method('DELETE')
                        <button type="submit"
                                class="w-full py-1.5 bg-red-50 text-red-600 rounded-lg text-xs font-medium"
                                onclick="return confirm('مطمئنید؟')">
                            حذف
                        </button>
                    </form>
                </div>
            </div>
            @endforeach
        </div>

    </div>
</x-admin-layout>
