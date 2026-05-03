<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            داشبورد کاربری
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <!-- خوش‌آمدگویی و آمار سریع -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-8">
                <div class="md:col-span-1 bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex flex-col items-center text-center">
                    <div class="w-20 h-20 rounded-full bg-indigo-100 flex items-center justify-center text-indigo-600 mb-4">
                        <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                    </div>
                    <h3 class="font-bold text-gray-800">{{ $user->name }}</h3>
                    <p class="text-sm text-gray-500">{{ $user->mobile }}</p>
                    <a href="{{ route('profile.edit') }}" class="mt-4 text-xs text-indigo-600 hover:underline">ویرایش پروفایل ←</a>
                </div>

                <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex items-center gap-4">
                    <div class="w-12 h-12 rounded-xl bg-blue-50 flex items-center justify-center text-blue-600">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                        </svg>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500">کل سفارشات</p>
                        <p class="text-xl font-bold text-gray-800">{{ $stats['total_orders'] }}</p>
                    </div>
                </div>

                <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex items-center gap-4">
                    <div class="w-12 h-12 rounded-xl bg-yellow-50 flex items-center justify-center text-yellow-600">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500">در انتظار تایید</p>
                        <p class="text-xl font-bold text-gray-800">{{ $stats['pending_orders'] }}</p>
                    </div>
                </div>

                <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex items-center gap-4">
                    <div class="w-12 h-12 rounded-xl bg-green-50 flex items-center justify-center text-green-600">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500">تکمیل شده</p>
                        <p class="text-xl font-bold text-gray-800">{{ $stats['completed_orders'] }}</p>
                    </div>
                </div>
            </div>

            <!-- آخرین سفارشات -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="p-6 border-b border-gray-50 flex items-center justify-between">
                    <h3 class="font-bold text-gray-800">آخرین سفارشات</h3>
                    <a href="{{ route('orders.index') }}" class="text-sm text-indigo-600 hover:underline">مشاهده همه ←</a>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-right text-sm">
                        <thead>
                            <tr class="bg-gray-50 text-gray-500 font-medium">
                                <th class="px-6 py-4">شماره سفارش</th>
                                <th class="px-6 py-4">تاریخ</th>
                                <th class="px-6 py-4">مبلغ کل</th>
                                <th class="px-6 py-4">وضعیت</th>
                                <th class="px-6 py-4">عملیات</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse($recentOrders as $order)
                                <tr class="hover:bg-gray-50 transition-colors">
                                    <td class="px-6 py-4 font-mono font-bold text-indigo-600">{{ $order->order_number }}</td>
                                    <td class="px-6 py-4 text-gray-600">{{ \App\Helpers\Jalali::toJalaliWithMonthName($order->created_at) }}</td>
                                    <td class="px-6 py-4 font-bold text-gray-800">{{ number_format($order->total_amount) }} تومان</td>
                                    <td class="px-6 py-4">
                                        <span class="px-2 py-1 rounded-lg text-[10px] font-bold
                                            @if($order->status === 'pending') bg-yellow-100 text-yellow-700
                                            @elseif($order->status === 'confirmed') bg-green-100 text-green-700
                                            @elseif($order->status === 'processing') bg-blue-100 text-blue-700
                                            @elseif($order->status === 'completed') bg-emerald-100 text-emerald-700
                                            @elseif($order->status === 'cancelled') bg-red-100 text-red-700
                                            @endif">
                                            {{ $order->status }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4">
                                        <a href="{{ route('orders.show', $order) }}" class="text-indigo-600 hover:text-indigo-800 font-medium">جزئیات</a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-12 text-center text-gray-400">
                                        هنوز هیچ سفارشی ثبت نکرده‌اید.
                                        <br>
                                        <a href="{{ route('products.index') }}" class="mt-4 inline-block text-indigo-600 hover:underline">شروع خرید ←</a>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
