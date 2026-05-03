{{-- resources/views/admin/delivery-schedules/index.blade.php --}}

<x-admin-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            ⏰ مدیریت زمان‌بندی ارسال شهرستان‌ها
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- ======================================== --}}
            {{-- فرم افزودن شهر جدید --}}
            {{-- ======================================== --}}
            <div class="bg-white shadow-lg rounded-xl p-6 mb-6">
                <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center gap-2">
                    <span>➕</span> افزودن شهر جدید
                </h3>

                <form action="{{ route('admin.delivery-schedules.store') }}" method="POST">
                    @csrf

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-end">

                        {{-- نام شهر --}}
                        <div>
                            <label for="city" class="block text-sm font-medium text-gray-700 mb-1">نام شهر</label>
                            <input type="text"
                                   name="city"
                                   id="city"
                                   value="{{ old('city') }}"
                                   placeholder="مثلاً: ساری"
                                   class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
                                   required>
                        </div>

                        {{-- روزهای ارسال --}}
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">روزهای ارسال</label>
                            <div class="flex flex-wrap gap-2">
                                @php
                                    $dayNames = \App\Models\DeliverySchedule::persianDayNames();
                                    $oldDays = old('delivery_days', []);
                                @endphp
                                @foreach($dayNames as $index => $name)
                                    <label class="inline-flex items-center gap-1 bg-gray-50 border border-gray-200 rounded-lg px-2 py-1 text-xs cursor-pointer hover:bg-indigo-50 hover:border-indigo-300 transition">
                                        <input type="checkbox"
                                               name="delivery_days[]"
                                               value="{{ $index }}"
                                               {{ in_array($index, $oldDays) ? 'checked' : '' }}
                                               class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500">
                                        <span>{{ $name }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        {{-- دکمه ثبت --}}
                        <div>
                            <button type="submit"
                                    class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-medium py-2 px-4 rounded-lg text-sm transition">
                                ✅ ثبت شهر
                            </button>
                        </div>
                    </div>
                </form>
            </div>

            {{-- ======================================== --}}
            {{-- لیست شهرها --}}
            {{-- ======================================== --}}
            <div class="bg-white shadow-lg rounded-xl p-6">
                <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center gap-2">
                    <span>📋</span> لیست شهرها و زمان‌بندی ارسال
                </h3>

                @if($schedules->isEmpty())
                    <div class="text-center py-10 text-gray-400">
                        <p class="text-4xl mb-2">🏙️</p>
                        <p class="text-sm">هنوز شهری ثبت نشده است.</p>
                    </div>
                @else

                    {{-- === جدول دسکتاپ === --}}
                    <div class="hidden md:block overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead>
                                <tr class="bg-gray-50 border-b border-gray-200">
                                    <th class="px-4 py-3 text-right font-semibold text-gray-600">#</th>
                                    <th class="px-4 py-3 text-right font-semibold text-gray-600">شهر</th>
                                    <th class="px-4 py-3 text-right font-semibold text-gray-600">روزهای ارسال</th>
                                    <th class="px-4 py-3 text-center font-semibold text-gray-600">وضعیت</th>
                                    <th class="px-4 py-3 text-center font-semibold text-gray-600">نزدیک‌ترین ارسال</th>
                                    <th class="px-4 py-3 text-center font-semibold text-gray-600">عملیات</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @foreach($schedules as $i => $schedule)
                                    @php
                                        $deliveryService = new \App\Services\DeliveryScheduleService();
                                        $nextDelivery = $schedule->is_active ? $deliveryService->getNextDeliveryDate($schedule->city) : null;
                                    @endphp
                                    <tr class="hover:bg-gray-50 transition">
                                        <td class="px-4 py-3 text-gray-400">{{ $i + 1 }}</td>
                                        <td class="px-4 py-3 font-bold text-gray-800">{{ $schedule->city }}</td>
                                        <td class="px-4 py-3">
                                            <div class="flex flex-wrap gap-1">
                                                @foreach($schedule->delivery_days as $day)
                                                    <span class="bg-indigo-50 text-indigo-700 px-2 py-0.5 rounded-full text-xs font-medium">
                                                        {{ $dayNames[$day] ?? $day }}
                                                    </span>
                                                @endforeach
                                            </div>
                                        </td>
                                        <td class="px-4 py-3 text-center">
                                            {{-- تغییر وضعیت --}}
                                            <form action="{{ route('admin.delivery-schedules.toggle', $schedule) }}" method="POST" class="inline">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit"
                                                        class="px-3 py-1 rounded-full text-xs font-medium transition
                                                        {{ $schedule->is_active
                                                            ? 'bg-green-100 text-green-700 hover:bg-green-200'
                                                            : 'bg-red-100 text-red-700 hover:bg-red-200' }}">
                                                    {{ $schedule->is_active ? '✅ فعال' : '❌ غیرفعال' }}
                                                </button>
                                            </form>
                                        </td>
                                        <td class="px-4 py-3 text-center">
                                            @if($nextDelivery)
                                                <span class="text-xs text-gray-600">
                                                    {{ $nextDelivery['day_name'] }}
                                                    <br>
                                                    <span class="font-mono text-indigo-600">{{ $nextDelivery['jalali_date'] }}</span>
                                                </span>
                                            @else
                                                <span class="text-xs text-gray-400">—</span>
                                            @endif
                                        </td>
                                        <td class="px-4 py-3 text-center">
                                            <div class="flex items-center justify-center gap-2">
                                                {{-- دکمه ویرایش --}}
                                                <button type="button"
                                                        onclick="openEditModal({{ $schedule->id }}, '{{ $schedule->city }}', {{ json_encode($schedule->delivery_days) }})"
                                                        class="text-indigo-600 hover:text-indigo-800 text-xs font-medium transition">
                                                    ✏️ ویرایش
                                                </button>

                                                {{-- دکمه حذف --}}
                                                <form action="{{ route('admin.delivery-schedules.destroy', $schedule) }}"
                                                      method="POST"
                                                      onsubmit="return confirm('آیا از حذف «{{ $schedule->city }}» مطمئنید؟')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit"
                                                            class="text-red-500 hover:text-red-700 text-xs font-medium transition">
                                                        🗑️ حذف
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    {{-- === کارت‌های موبایل === --}}
                    <div class="md:hidden space-y-3">
                        @foreach($schedules as $i => $schedule)
                            @php
                                $deliveryService = new \App\Services\DeliveryScheduleService();
                                $nextDelivery = $schedule->is_active ? $deliveryService->getNextDeliveryDate($schedule->city) : null;
                            @endphp
                            <div class="bg-gray-50 rounded-xl p-4 border border-gray-100">
                                <div class="flex items-center justify-between mb-3">
                                    <h4 class="font-bold text-gray-800">{{ $schedule->city }}</h4>
                                    <form action="{{ route('admin.delivery-schedules.toggle', $schedule) }}" method="POST" class="inline">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit"
                                                class="px-3 py-1 rounded-full text-xs font-medium transition
                                                {{ $schedule->is_active
                                                    ? 'bg-green-100 text-green-700 hover:bg-green-200'
                                                    : 'bg-red-100 text-red-700 hover:bg-red-200' }}">
                                            {{ $schedule->is_active ? '✅ فعال' : '❌ غیرفعال' }}
                                        </button>
                                    </form>
                                </div>

                                {{-- روزهای ارسال --}}
                                <div class="flex flex-wrap gap-1 mb-3">
                                    @foreach($schedule->delivery_days as $day)
                                        <span class="bg-indigo-50 text-indigo-700 px-2 py-0.5 rounded-full text-xs font-medium">
                                            {{ $dayNames[$day] ?? $day }}
                                        </span>
                                    @endforeach
                                </div>

                                {{-- نزدیک‌ترین ارسال --}}
                                @if($nextDelivery)
                                    <div class="text-xs text-gray-500 mb-3">
                                        🚚 نزدیک‌ترین ارسال:
                                        <span class="font-bold text-indigo-600">{{ $nextDelivery['day_name'] }} - {{ $nextDelivery['jalali_date'] }}</span>
                                    </div>
                                @endif

                                {{-- عملیات --}}
                                <div class="flex gap-3 pt-2 border-t border-gray-200">
                                    <button type="button"
                                            onclick="openEditModal({{ $schedule->id }}, '{{ $schedule->city }}', {{ json_encode($schedule->delivery_days) }})"
                                            class="text-indigo-600 hover:text-indigo-800 text-xs font-medium">
                                        ✏️ ویرایش
                                    </button>
                                    <form action="{{ route('admin.delivery-schedules.destroy', $schedule) }}"
                                          method="POST"
                                          onsubmit="return confirm('آیا از حذف «{{ $schedule->city }}» مطمئنید؟')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="text-red-500 hover:text-red-700 text-xs font-medium">
                                            🗑️ حذف
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </div>

                @endif
            </div>

        </div>
    </div>

    {{-- ======================================== --}}
    {{-- مودال ویرایش --}}
    {{-- ======================================== --}}
    <div id="editModal"
         class="fixed inset-0 z-50 flex items-center justify-center bg-black/40 backdrop-blur-sm hidden">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md mx-4 p-6">
            <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center gap-2">
                <span>✏️</span> ویرایش زمان‌بندی
            </h3>

            <form id="editForm" method="POST">
                @csrf
                @method('PUT')

                {{-- نام شهر --}}
                <div class="mb-4">
                    <label for="edit_city" class="block text-sm font-medium text-gray-700 mb-1">نام شهر</label>
                    <input type="text"
                           name="city"
                           id="edit_city"
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
                           required>
                </div>

                {{-- روزهای ارسال --}}
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">روزهای ارسال</label>
                    <div class="flex flex-wrap gap-2" id="edit_days_container">
                        @foreach($dayNames as $index => $name)
                            <label class="inline-flex items-center gap-1 bg-gray-50 border border-gray-200 rounded-lg px-3 py-1.5 text-sm cursor-pointer hover:bg-indigo-50 hover:border-indigo-300 transition">
                                <input type="checkbox"
                                       name="delivery_days[]"
                                       value="{{ $index }}"
                                       class="edit-day-checkbox rounded border-gray-300 text-indigo-600 focus:ring-indigo-500">
                                <span>{{ $name }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>

                {{-- دکمه‌ها --}}
                <div class="flex gap-3">
                    <button type="submit"
                            class="flex-1 bg-indigo-600 hover:bg-indigo-700 text-white font-medium py-2 px-4 rounded-lg text-sm transition">
                        💾 ذخیره تغییرات
                    </button>
                    <button type="button"
                            onclick="closeEditModal()"
                            class="px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg text-sm font-medium transition">
                        انصراف
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- ======================================== --}}
    {{-- اسکریپت مودال ویرایش --}}
    {{-- ======================================== --}}
    <script>
        function openEditModal(id, city, days) {
            // تنظیم آدرس فرم
            document.getElementById('editForm').action = '/admin/delivery-schedules/' + id;

            // تنظیم نام شهر
            document.getElementById('edit_city').value = city;

            // ریست همه چک‌باکس‌ها
            document.querySelectorAll('.edit-day-checkbox').forEach(cb => {
                cb.checked = false;
            });

            // فعال کردن روزهای انتخاب‌شده
            days.forEach(day => {
                const cb = document.querySelector('.edit-day-checkbox[value="' + day + '"]');
                if (cb) cb.checked = true;
            });

            // نمایش مودال
            document.getElementById('editModal').classList.remove('hidden');
        }

        function closeEditModal() {
            document.getElementById('editModal').classList.add('hidden');
        }

        // بستن مودال با کلیک بیرون
        document.getElementById('editModal').addEventListener('click', function (e) {
            if (e.target === this) closeEditModal();
        });

        // بستن مودال با Escape
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') closeEditModal();
        });
    </script>

</x-admin-layout>
