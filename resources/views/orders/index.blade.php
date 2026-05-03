<x-app-layout>

<div class="max-w-7xl mx-auto px-4 py-8">
    <!-- Header -->
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">سفارشات من</h1>
            <p class="text-sm text-gray-500 mt-1">مشاهده و پیگیری سفارشات ثبت شده</p>
        </div>
        <a href="{{ route('orders.create') }}"
           class="px-6 py-3 bg-indigo-600 text-white rounded-xl font-medium hover:bg-indigo-700 transition-colors">
            + ثبت سفارش جدید
        </a>
    </div>

    @if($orders->isEmpty())
        <!-- حالت خالی -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-12 text-center">
            <svg class="w-24 h-24 mx-auto mb-4 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
            </svg>
            <h3 class="text-xl font-semibold text-gray-700 mb-2">هنوز سفارشی ثبت نکرده‌اید</h3>
            <p class="text-gray-500 mb-6">برای شروع، اولین سفارش خود را ثبت کنید</p>
            <a href="{{ route('orders.create') }}"
               class="inline-block px-6 py-3 bg-indigo-600 text-white rounded-xl font-medium hover:bg-indigo-700 transition-colors">
                ثبت سفارش جدید
            </a>
        </div>
    @else
        <!-- لیست سفارشات -->
        <div class="space-y-4">
            @foreach($orders as $order)
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 hover:shadow-md transition-shadow">
                    <div class="flex items-start justify-between mb-4">
                        <div>
                            <h3 class="font-bold text-gray-800 text-lg">سفارش #{{ $order->order_number }}</h3>
                            <p class="text-sm text-gray-500 mt-1">
                            {{ \App\Helpers\Jalali::toJalali(now(), 'Y/m/d H:i')   }}
                            </p>
                        </div>
                        <span class="px-4 py-1.5 rounded-full text-sm font-medium
                                     bg-{{ $order->status_color }}-100 text-{{ $order->status_color }}-700">
                            {{ $order->status_label }}
                        </span>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4 pb-4 border-b border-gray-100">
                        <div>
                            <p class="text-xs text-gray-500 mb-1">مشتری</p>
                            <p class="font-medium text-gray-800">{{ $order->customer_name }}</p>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500 mb-1">شماره تماس</p>
                            <p class="font-medium text-gray-800 direction-ltr text-right">{{ $order->customer_phone }}</p>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500 mb-1">مبلغ کل</p>
                            <p class="font-bold text-indigo-600">{{ number_format($order->total_amount) }} تومان</p>
                        </div>
                    </div>

                    <div class="flex items-center justify-between">
                        <div class="text-sm text-gray-600">
                            <span class="font-medium">{{ $order->items->count() }}</span> قلم کالا
                        </div>
                        <a href="{{ route('orders.show', $order) }}"
                           class="px-4 py-2 bg-gray-100 text-gray-700 rounded-xl text-sm font-medium
                                  hover:bg-gray-200 transition-colors">
                            مشاهده جزئیات
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    @endif

</div>

</x-app-layout>
