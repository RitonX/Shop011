<x-admin-layout>
    <x-slot name="title">ویرایش کاربر: {{ $user->name }}</x-slot>

    <div class="p-4 sm:p-6">
        <div class="max-w-2xl mx-auto">
            <div class="flex items-center gap-4 mb-8">
                <a href="{{ route('admin.users.index') }}" class="p-2 bg-white rounded-xl shadow-sm border hover:bg-gray-50 transition-colors">
                    <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                    </svg>
                </a>
                <h2 class="text-2xl font-bold text-gray-800">ویرایش اطلاعات کاربر</h2>
            </div>

            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 sm:p-8">
                <form action="{{ route('admin.users.update', $user) }}" method="POST">
                    @csrf
                    @method('PATCH')

                    <div class="space-y-6">
                        {{-- نام --}}
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">نام و نام خانوادگی</label>
                            <input type="text" name="name" value="{{ old('name', $user->name) }}" 
                                   class="w-full rounded-xl border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                            @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        {{-- موبایل (غیرقابل ویرایش) --}}
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">شماره موبایل (نام کاربری)</label>
                            <input type="text" value="{{ $user->mobile }}" disabled 
                                   class="w-full rounded-xl border-gray-200 bg-gray-50 text-gray-500 cursor-not-allowed">
                        </div>

                        {{-- نقش --}}
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">نقش کاربری</label>
                            <select name="role" class="w-full rounded-xl border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                                <option value="user" {{ old('role', $user->role) === 'user' ? 'selected' : '' }}>مشتری عادی</option>
                                <option value="admin" {{ old('role', $user->role) === 'admin' ? 'selected' : '' }}>مدیر سیستم</option>
                            </select>
                            @error('role') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        {{-- شغل --}}
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">دسته شغلی</label>
                            <input type="text" name="job_category" value="{{ old('job_category', $user->job_category) }}" 
                                   class="w-full rounded-xl border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                        </div>

                        {{-- شهر --}}
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">شهر</label>
                            <input type="text" name="city" value="{{ old('city', $user->city) }}" 
                                   class="w-full rounded-xl border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                        </div>

                        {{-- آدرس --}}
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">آدرس کامل</label>
                            <textarea name="address" rows="3" 
                                      class="w-full rounded-xl border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500">{{ old('address', $user->address) }}</textarea>
                        </div>

                        <div class="pt-4">
                            <button type="submit" class="w-full bg-indigo-600 text-white font-bold py-3 rounded-xl hover:bg-indigo-700 transition-colors shadow-lg shadow-indigo-200">
                                بروزرسانی اطلاعات
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-admin-layout>
