<x-admin-layout>

<div class="max-w-7xl mx-auto px-4 py-6 sm:py-8">

    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <h1 class="text-xl sm:text-2xl font-bold text-gray-800">مدیریت سفارشات</h1>
            <p class="text-sm text-gray-500 mt-1">
                مجموع: <span class="font-bold text-indigo-600">{{ $orders->count() }}</span> سفارش
            </p>
        </div>

        <!-- فیلتر وضعیت -->
        <div class="flex gap-2 overflow-x-auto pb-2 sm:pb-0 sm:flex-wrap -mx-4 px-4 sm:mx-0 sm:px-0">
            @foreach(['all' => 'همه', 'pending' => 'در انتظار', 'confirmed' => 'تایید شده', 'processing' => 'پردازش', 'completed' => 'تکمیل', 'cancelled' => 'لغو'] as $key => $label)
                <a href="{{ route('admin.orders.index', ['status' => $key]) }}"
                   class="px-3 py-1.5 rounded-lg text-xs font-medium transition-colors whitespace-nowrap flex-shrink-0
                          {{ (request('status', 'all') === $key) ? 'bg-indigo-600 text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">
                    {{ $label }}
                </a>
            @endforeach
        </div>
    </div>

    <!-- ============================================ -->
    <!-- ========== جدول دسکتاپ (lg به بالا) ======== -->
    <!-- ============================================ -->
    <div class="hidden md:block bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="bg-gray-50 border-b border-gray-200">
                        <th class="px-4 py-3 text-right font-semibold text-gray-700">شماره سفارش</th>
                        <th class="px-4 py-3 text-right font-semibold text-gray-700">مشتری</th>
                        <th class="px-4 py-3 text-right font-semibold text-gray-700">تلفن</th>
                        <th class="px-4 py-3 text-right font-semibold text-gray-700">شهر</th>
                        <th class="px-4 py-3 text-right font-semibold text-gray-700">اقلام</th>
                        <th class="px-4 py-3 text-right font-semibold text-gray-700">مبلغ کل</th>
                        <th class="px-4 py-3 text-right font-semibold text-gray-700">تاریخ</th>
                        <th class="px-4 py-3 text-right font-semibold text-gray-700">وضعیت</th>
                        <th class="px-4 py-3 text-right font-semibold text-gray-700">عملیات</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($orders as $order)
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="px-4 py-3">
                                <span class="font-mono text-xs text-indigo-600 font-bold">{{ $order->order_number }}</span>
                            </td>
                            <td class="px-4 py-3 font-medium text-gray-800">
                                {{ $order->customer_name ?? $order->user->name ?? '—' }}
                            </td>
                            <td class="px-4 py-3 font-mono text-gray-600">
                                @php $phone = $order->customer_phone ?? $order->user->mobile ?? null; @endphp
                                @if($phone)
                                    <a href="tel:{{ $phone }}" class="hover:text-indigo-600">{{ $phone }}</a>
                                @else
                                    <span class="text-gray-400">—</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-gray-600">
                                {{ $order->customer_city ?? $order->delivery_city ?? '—' }}
                            </td>
                            <td class="px-4 py-3 text-center">
                                <span class="bg-gray-100 text-gray-700 px-2 py-0.5 rounded-lg text-xs font-medium">
                                    {{ $order->items->count() }} قلم
                                </span>
                            </td>
                            <td class="px-4 py-3 font-bold text-gray-800 font-mono whitespace-nowrap">
                                {{ number_format($order->total_amount) }} تومان
                            </td>
                            <td class="px-4 py-3 text-gray-500 text-xs whitespace-nowrap">
                                {{ $order->created_at->format('Y/m/d H:i') }}
                            </td>
                            <td class="px-4 py-3">
                                @php
                                    $statusColors = [
                                        'pending'    => 'yellow',
                                        'confirmed'  => 'green',
                                        'processing' => 'blue',
                                        'completed'  => 'emerald',
                                        'cancelled'  => 'red',
                                    ];
                                    $statusLabels = [
                                        'pending'    => 'در انتظار',
                                        'confirmed'  => 'تایید شده',
                                        'processing' => 'در پردازش',
                                        'completed'  => 'تکمیل شده',
                                        'cancelled'  => 'لغو شده',
                                    ];
                                    $sc = $statusColors[$order->status] ?? 'gray';
                                    $sl = $statusLabels[$order->status] ?? $order->status;
                                @endphp
                                <span class="px-2 py-1 rounded-lg text-xs font-medium
                                    @if($order->status === 'pending') bg-yellow-100 text-yellow-700
                                    @elseif($order->status === 'confirmed') bg-green-100 text-green-700
                                    @elseif($order->status === 'processing') bg-blue-100 text-blue-700
                                    @elseif($order->status === 'completed') bg-emerald-100 text-emerald-700
                                    @elseif($order->status === 'cancelled') bg-red-100 text-red-700
                                    @else bg-gray-100 text-gray-700
                                    @endif">
                                    {{ $sl }}
                                </span>
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex gap-2">
                                    <a href="{{ route('admin.orders.show', $order) }}"
                                       class="px-3 py-1 bg-indigo-50 text-indigo-600 rounded-lg text-xs hover:bg-indigo-100 font-medium">
                                        مشاهده
                                    </a>
                                    <form action="{{ route('admin.orders.updateStatus', $order) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <select name="status" onchange="this.form.submit()"
                                                class="text-xs px-2 py-1 border border-gray-200 rounded-lg bg-white text-gray-700 cursor-pointer">
                                            <option value="pending"    {{ $order->status === 'pending'    ? 'selected' : '' }}>در انتظار</option>
                                            <option value="confirmed"  {{ $order->status === 'confirmed'  ? 'selected' : '' }}>تایید شده</option>
                                            <option value="processing" {{ $order->status === 'processing' ? 'selected' : '' }}>در پردازش</option>
                                            <option value="completed"  {{ $order->status === 'completed'  ? 'selected' : '' }}>تکمیل شده</option>
                                            <option value="cancelled"  {{ $order->status === 'cancelled'  ? 'selected' : '' }}>لغو شده</option>
                                        </select>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="px-4 py-12 text-center text-gray-400">
                                <div class="flex flex-col items-center gap-2">
                                    <svg class="w-12 h-12 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                              d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                                    </svg>
                                    <p class="text-lg">هیچ سفارشی یافت نشد</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- ============================================ -->
    <!-- ========== کارت‌های موبایل (زیر lg) ========= -->
    <!-- ============================================ -->
    <div class="md:hidden space-y-3">
        @forelse($orders as $order)
            @php
                $statusColors = [
                    'pending'    => 'yellow',
                    'confirmed'  => 'green',
                    'processing' => 'blue',
                    'completed'  => 'emerald',
                    'cancelled'  => 'red',
                ];
                $statusLabels = [
                    'pending'    => 'در انتظار',
                    'confirmed'  => 'تایید شده',
                    'processing' => 'در پردازش',
                    'completed'  => 'تکمیل شده',
                    'cancelled'  => 'لغو شده',
                ];
                $sc = $statusColors[$order->status] ?? 'gray';
                $sl = $statusLabels[$order->status] ?? $order->status;
                $phone = $order->customer_phone ?? $order->user->mobile ?? null;
            @endphp

            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4">
                <!-- ردیف بالا: شماره سفارش + وضعیت -->
                <div class="flex items-center justify-between mb-3">
                    <span class="font-mono text-xs text-indigo-600 font-bold">{{ $order->order_number }}</span>
                    <span class="px-2 py-1 rounded-lg text-xs font-medium
                        @if($order->status === 'pending') bg-yellow-100 text-yellow-700
                        @elseif($order->status === 'confirmed') bg-green-100 text-green-700
                        @elseif($order->status === 'processing') bg-blue-100 text-blue-700
                        @elseif($order->status === 'completed') bg-emerald-100 text-emerald-700
                        @elseif($order->status === 'cancelled') bg-red-100 text-red-700
                        @else bg-gray-100 text-gray-700
                        @endif">
                        {{ $sl }}
                    </span>
                </div>

                <!-- اطلاعات -->
                <div class="space-y-2 text-sm">
                    <div class="flex justify-between">
                        <span class="text-gray-500">مشتری:</span>
                        <span class="font-medium text-gray-800">
                            {{ $order->customer_name ?? $order->user->name ?? '—' }}
                        </span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">تلفن:</span>
                        @if($phone)
                            <a href="tel:{{ $phone }}" class="font-mono text-indigo-600">{{ $phone }}</a>
                        @else
                            <span class="text-gray-400">—</span>
                        @endif
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">شهر:</span>
                        <span class="text-gray-700">
                            {{ $order->customer_city ?? $order->delivery_city ?? '—' }}
                        </span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">اقلام:</span>
                        <span class="bg-gray-100 text-gray-700 px-2 py-0.5 rounded text-xs font-medium">
                            {{ $order->items->count() }} قلم
                        </span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">مبلغ کل:</span>
                        <span class="font-bold font-mono text-gray-800">
                            {{ number_format($order->total_amount) }} تومان
                        </span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">تاریخ:</span>
                        <span class="text-gray-500 text-xs">
                            {{ $order->created_at->format('Y/m/d H:i') }}
                        </span>
                    </div>
                </div>

                <!-- دکمه‌ها -->
                <div class="flex gap-2 mt-3 pt-3 border-t border-gray-100">
                    <a href="{{ route('admin.orders.show', $order) }}"
                       class="flex-1 text-center py-2 bg-indigo-50 text-indigo-600 rounded-lg text-xs font-medium hover:bg-indigo-100 transition-colors">
                        مشاهده
                    </a>
                    <form action="{{ route('admin.orders.updateStatus', $order) }}" method="POST" class="flex-1">
                        @csrf
                        @method('PATCH')
                        <select name="status" onchange="this.form.submit()"
                                class="w-full text-xs px-2 py-2 border border-gray-200 rounded-lg bg-white text-gray-700 cursor-pointer">
                            <option value="pending"    {{ $order->status === 'pending'    ? 'selected' : '' }}>⏳ در انتظار</option>
                            <option value="confirmed"  {{ $order->status === 'confirmed'  ? 'selected' : '' }}>✅ تایید</option>
                            <option value="processing" {{ $order->status === 'processing' ? 'selected' : '' }}>⚙️ پردازش</option>
                            <option value="completed"  {{ $order->status === 'completed'  ? 'selected' : '' }}>🎉 تکمیل</option>
                            <option value="cancelled"  {{ $order->status === 'cancelled'  ? 'selected' : '' }}>❌ لغو</option>
                        </select>
                    </form>
                </div>
            </div>
        @empty
            <div class="text-center py-12 text-gray-400">
                <div class="flex flex-col items-center gap-2">
                    <svg class="w-12 h-12 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                              d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                    </svg>
                    <p class="text-lg">هیچ سفارشی یافت نشد</p>
                </div>
            </div>
        @endforelse
    </div>

    <!-- Pagination -->
    @if(method_exists($orders, 'links'))
        <div class="mt-6">
            {{ $orders->appends(request()->query())->links() }}
        </div>
    @endif

</div>

</x-admin-layout>
