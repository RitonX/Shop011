<x-app-layout>

<div class="max-w-4xl mx-auto px-4 py-8">

    <!-- Header با دکمه چاپ -->
    <div class="flex items-center justify-between mb-6 print:hidden">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">جزئیات سفارش</h1>
            <p class="text-sm text-gray-500 mt-1">شماره سفارش: {{ $order->order_number }}</p>
        </div>
        <div class="flex gap-2">
            <button onclick="window.print()"
                    class="px-4 py-2 bg-gray-100 text-gray-700 rounded-xl text-sm font-medium hover:bg-gray-200 transition-colors">
                <svg class="w-4 h-4 inline-block ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                </svg>
                چاپ فاکتور
            </button>
            <a href="{{ route('orders.index') }}"
               class="px-4 py-2 border border-gray-300 text-gray-700 rounded-xl text-sm font-medium hover:bg-gray-50 transition-colors">
                بازگشت
            </a>
        </div>
    </div>

    <!-- ===== فاکتور اصلی ===== -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8" id="invoice">

        <!-- هدر فاکتور -->
        <div class="flex items-start justify-between pb-6 mb-6 border-b-2 border-indigo-200">
            <div>
                {{-- لوگو سایت --}}
                <div class="flex items-center gap-3 mb-3">
                    <x-authentication-card-logo />
                    <div>
                        <h2 class="text-xl font-bold text-gray-800">{{ config('app.name') }}</h2>
                        <p class="text-xs text-gray-500">فروشگاه عمده</p>
                    </div>
                </div>
            </div>
            <div class="text-left space-y-1">
                <p class="text-2xl font-bold text-indigo-600">فاکتور فروش</p>
                <p class="text-sm text-gray-600">
                    شماره: <span class="font-mono font-bold">{{ $order->order_number }}</span>
                </p>
                <p class="text-sm text-gray-600">
                    تاریخ: {{ \App\Helpers\Jalali::toJalaliWithMonthName($order->created_at) }} --  ساعت: {{ $order->created_at->format('H:i') }}
                </p>
                <!-- <p class="text-sm text-gray-600">
                    ساعت: {{ $order->created_at->format('H:i') }}
                </p> -->
            </div>
        </div>

        <!-- اطلاعات مشتری و وضعیت -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8 print:grid-cols-1">

            
            <!-- اطلاعات مشتری -->
            <div class="bg-gray-50 rounded-xl p-4">
                <h3 class="font-bold text-gray-800 mb-3 flex items-center gap-2 text-sm uppercase tracking-wide">
                    <svg class="w-4 h-4 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                    مشخصات خریدار
                </h3>

                <!-- حالت عادی (صفحه نمایش) -->
                <div class="space-y-2 text-sm print:hidden">
                    <div class="flex justify-between">
                        <span class="text-gray-500">نام خریدار:</span>
                        <span class="font-medium text-gray-800">
                            {{ $order->user->name ?? '—' }}
                        </span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">تلفن:</span>
                        <span class="font-medium text-gray-800 font-mono">
                            {{ $order->user->mobile ?? '—' }}
                        </span>
                    </div>
                    @if($order->user?->email)
                    <div class="flex justify-between">
                        <span class="text-gray-500">ایمیل:</span>
                        <span class="font-medium text-gray-800">
                            {{ $order->user->email }}
                        </span>
                    </div>
                    @endif
                    <div class="flex justify-between">
                        <span class="text-gray-500">شهر:</span>
                        <span class="font-medium text-gray-800">
                            {{ $order->delivery_city ?? '—' }}
                        </span>
                    </div>
                    @if($order->delivery_postal_code)
                    <div class="flex justify-between">
                        <span class="text-gray-500">کد پستی:</span>
                        <span class="font-medium text-gray-800 font-mono">
                            {{ $order->delivery_postal_code }}
                        </span>
                    </div>
                    @endif
                    <div class="pt-2 border-t border-gray-200">
                        <span class="text-gray-500 block mb-1">آدرس:</span>
                        <span class="font-medium text-gray-800 text-xs leading-relaxed">
                            {{ $order->delivery_address ?? '—' }}
                        </span>
                    </div>
                </div>

                <!-- حالت چاپ (فشرده - دو سطر) -->
                <div class="hidden print:block text-sm">
                    <div class="flex flex-wrap gap-x-6 gap-y-1 mb-1">
                        <span>
                            <span class="text-gray-500">نام خریدار:</span>
                            <span class="font-medium text-gray-800">{{ $order->user->name ?? '—' }}</span>
                        </span>
                        <span> / </span>
                        <span>
                            <span class="text-gray-500">تلفن:</span>
                            <span class="font-medium text-gray-800 font-mono">{{ $order->user->mobile ?? '—' }}</span>
                        </span>
                        <span> / </span>
                        <span>
                            <span class="text-gray-500">شهر:</span>
                            <span class="font-medium text-gray-800">{{ $order->delivery_city ?? '—' }}</span>
                        </span>
                        <span> / </span>
                        @if($order->delivery_postal_code)
                        <span>
                            <span class="text-gray-500">کد پستی:</span>
                            <span class="font-medium text-gray-800 font-mono">{{ $order->delivery_postal_code }}</span>
                        </span>
                        @endif
                    </div>
                    <div class="pt-1 border-t border-gray-300">
                        <span class="text-gray-500">آدرس:</span>
                        <span class="font-medium text-gray-800 text-xs">{{ $order->delivery_address ?? '—' }}</span>
                    </div>
                </div>

            </div>


            <!-- وضعیت سفارش -->
            <div class="bg-gray-50 rounded-xl p-4 print:hidden">
                <h3 class="font-bold text-gray-800 mb-3 flex items-center gap-2 text-sm uppercase tracking-wide">
                    <svg class="w-4 h-4 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    وضعیت سفارش
                </h3>

                <!-- Progress Steps -->
                <div class="space-y-2 text-sm">
                    @php
                        $steps = [
                            'pending'    => ['label' => 'ثبت شده', 'icon' => '📝'],
                            'confirmed'  => ['label' => 'تایید شده', 'icon' => '✅'],
                            'processing' => ['label' => 'در حال پردازش', 'icon' => '⚙️'],
                            'completed'  => ['label' => 'تکمیل شده', 'icon' => '🎉'],
                        ];
                        $statusOrder = array_keys($steps);
                        $currentIndex = array_search($order->status, $statusOrder);
                    @endphp

                    @foreach($steps as $key => $step)
                        @php
                            $stepIndex = array_search($key, $statusOrder);
                            $isDone = $currentIndex >= $stepIndex;
                        @endphp
                        <div class="flex items-center gap-3 {{ $isDone ? 'opacity-100' : 'opacity-40' }}">
                            <span class="text-lg">{{ $step['icon'] }}</span>
                            <div class="flex-1">
                                <div class="h-1.5 rounded-full {{ $isDone ? 'bg-indigo-500' : 'bg-gray-200' }}"></div>
                            </div>
                            <span class="{{ $isDone ? 'font-medium text-gray-800' : 'text-gray-400' }}">
                                {{ $step['label'] }}
                            </span>
                        </div>
                    @endforeach

                    @if($order->status === 'cancelled')
                        <div class="mt-3 px-3 py-2 bg-red-50 rounded-lg border border-red-200">
                            <p class="text-red-700 text-xs font-medium">❌ این سفارش لغو شده است</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- ===== جدول اقلام سفارش ===== -->
        <div class="mb-6">
            <h3 class="font-bold text-gray-800 mb-3 flex items-center gap-2">
                <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                </svg>
                اقلام سفارش
            </h3>

            <div class="overflow-x-auto rounded-xl border border-gray-200">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="bg-indigo-600 text-white">
                            <th class="px-4 py-3 text-right font-semibold">#</th>
                            <th class="px-4 py-3 text-right font-semibold">نام محصول</th>
                            <th class="px-4 py-3 text-right font-semibold">برند</th>
                            <th class="px-4 py-3 text-right font-semibold">تعداد</th>
                            <th class="px-4 py-3 text-right font-semibold">قیمت واحد</th>
                            <th class="px-4 py-3 text-right font-semibold">جمع</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($order->items as $index => $item)
                            <tr class="hover:bg-gray-50 transition-colors {{ $index % 2 === 0 ? 'bg-white' : 'bg-gray-50/50' }}">
                                <td class="px-4 py-3 text-gray-500">{{ $index + 1 }}</td>
                                <td class="px-4 py-3">
                                    <div>
                                        <p class="font-medium text-gray-800">{{ $item->product_name }}</p>
                                        @if($item->notes)
                                            <p class="text-xs text-gray-500 mt-0.5">{{ $item->notes }}</p>
                                        @endif
                                    </div>
                                </td>
                                <td class="px-4 py-3 text-gray-600">{{ $item->product_brand ?? '-' }}</td>
                                <td class="px-4 py-3">
                                    <span class="bg-indigo-50 text-indigo-700 px-2 py-0.5 rounded-lg font-medium">
                                        {{ number_format($item->quantity) }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-gray-700 font-mono">
                                    {{ number_format($item->unit_price) }} تومان
                                </td>
                                <td class="px-4 py-3 font-bold text-gray-800 font-mono">
                                    {{ number_format($item->subtotal) }} تومان
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- ===== جمع‌بندی مالی ===== -->
        <div class="flex justify-end">
            <div class="w-full md:w-80 space-y-2">
                <div class="flex justify-between text-sm py-2 border-b border-gray-100">
                    <span class="text-gray-600">جمع اقلام ({{ $order->items->count() }} قلم)</span>
                    <span class="font-medium">{{ number_format($order->total_amount) }} تومان</span>
                </div>
                <div class="flex justify-between text-sm py-2 border-b border-gray-100">
                    <span class="text-gray-600">هزینه ارسال</span>
                    <span class="text-green-600 font-medium">توافقی</span>
                </div>
                <div class="flex justify-between py-3 bg-indigo-50 rounded-xl px-4 mt-2">
                    <span class="font-bold text-gray-800 text-lg">مبلغ کل</span>
                    <span class="font-bold text-indigo-600 text-lg font-mono">
                        {{ number_format($order->total_amount) }} تومان
                    </span>
                </div>
            </div>
        </div>

        <!-- توضیحات سفارش -->
        @if($order->notes)
            <div class="mt-6 pt-6 border-t border-gray-200">
                <h4 class="font-semibold text-gray-700 mb-2">توضیحات سفارش:</h4>
                <p class="text-gray-600 text-sm bg-yellow-50 border border-yellow-100 rounded-xl p-3">
                    {{ $order->notes }}
                </p>
            </div>
        @endif

        <!-- فوتر فاکتور -->
        <div class="mt-8 pt-6 border-t-2 border-gray-200 text-center">
            <p class="text-gray-500 text-sm">با تشکر از خرید شما | {{ config('app.name') }}</p>
            <p class="text-gray-400 text-xs mt-1">این فاکتور به صورت سیستمی صادر شده است</p>
        </div>

    </div>

    <!-- دکمه‌های پایین صفحه -->
    <div class="mt-6 flex flex-col sm:flex-row gap-3 print:hidden">
        <button onclick="window.print()"
                class="flex-1 py-4 bg-indigo-600 text-white rounded-xl font-bold hover:bg-indigo-700 transition-colors text-center shadow-lg shadow-indigo-100">
            🖨️ چاپ / دانلود فاکتور
        </button>
        <a href="{{ route('orders.create') }}"
           class="flex-1 sm:flex-none px-8 py-4 border-2 border-indigo-600 text-indigo-600 rounded-xl font-bold hover:bg-indigo-50 transition-colors text-center">
            ثبت سفارش جدید
        </a>
        <a href="{{ route('orders.index') }}"
           class="flex-1 sm:flex-none px-8 py-4 border-2 border-gray-300 text-gray-700 rounded-xl font-bold hover:bg-gray-50 transition-colors text-center">
            لیست سفارشات
        </a>
    </div>

</div>

<!-- استایل چاپ -->
<style>
@media print {
    body { background: white !important; }

    /* مخفی کردن همه چیز */
    .print\:hidden,
    nav,
    header,
    footer,
    aside {
        display: none !important;
    }

    /* فقط invoice نمایش داده بشه */
    #invoice {
        display: block !important;
        box-shadow: none !important;
        border: none !important;
        border-radius: 0 !important;
        padding: 20px !important;
        margin: 0 !important;
        width: 100% !important;
    }

    /* مخفی کردن دکمه‌های بالا و پایین */
    #invoice ~ div,
    #invoice ~ * {
        display: none !important;
    }

    @page {
        size: A4;
        margin: 1cm;
    }

    .print\:block {
        display: block !important;
    }
    .print\:hidden {
        display: none !important;
    }
}
</style>



</x-app-layout>
