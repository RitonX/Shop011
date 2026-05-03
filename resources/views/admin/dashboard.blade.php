<x-admin-layout>

<x-slot name="title">داشبورد</x-slot>

<div class="p-4 sm:p-6">

    <!-- کارت‌های آماری -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-6">

        <div class="bg-white rounded-xl shadow p-5 border-b-4 border-indigo-500">
            <h3 class="text-gray-500 text-sm font-medium">کل سفارش‌ها</h3>
            <p class="text-2xl sm:text-3xl font-bold mt-2 text-gray-800">{{ number_format($stats['orders_count']) }}</p>
        </div>

        <div class="bg-white rounded-xl shadow p-5 border-b-4 border-emerald-500">
            <h3 class="text-gray-500 text-sm font-medium">محصولات فعال</h3>
            <p class="text-2xl sm:text-3xl font-bold mt-2 text-gray-800">{{ number_format($stats['products_count']) }}</p>
        </div>

        <div class="bg-white rounded-xl shadow p-5 sm:col-span-2 lg:col-span-1 border-b-4 border-orange-500">
            <h3 class="text-gray-500 text-sm font-medium">کاربران ثبت‌نامی</h3>
            <p class="text-2xl sm:text-3xl font-bold mt-2 text-gray-800">{{ number_format($stats['users_count']) }}</p>
        </div>

    </div>

    <!-- فعالیت اخیر -->
    <div class="grid grid-cols-1 gap-4 sm:gap-6 mt-6 sm:mt-8">

        <div class="bg-white rounded-xl shadow p-6">
            <h3 class="mb-6 font-bold text-gray-800 flex items-center gap-2">
                <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                سفارشات اخیر
            </h3>
            
            <div class="overflow-x-auto">
                <table class="w-full text-right text-sm">
                    <thead>
                        <tr class="text-gray-400 border-b">
                            <th class="pb-3 font-medium">شماره سفارش</th>
                            <th class="pb-3 font-medium">مشتری</th>
                            <th class="pb-3 font-medium">مبلغ</th>
                            <th class="pb-3 font-medium">وضعیت</th>
                            <th class="pb-3 font-medium">عملیات</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        @forelse($stats['recent_orders'] as $order)
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="py-4 font-mono text-indigo-600">{{ $order->order_number }}</td>
                            <td class="py-4">{{ $order->user->name ?? '—' }}</td>
                            <td class="py-4 font-bold">{{ number_format($order->total_amount) }} تومان</td>
                            <td class="py-4">
                                <span class="px-2 py-1 rounded-lg text-xs
                                    @if($order->status === 'pending') bg-yellow-100 text-yellow-700
                                    @elseif($order->status === 'confirmed') bg-green-100 text-green-700
                                    @elseif($order->status === 'processing') bg-blue-100 text-blue-700
                                    @elseif($order->status === 'completed') bg-emerald-100 text-emerald-700
                                    @elseif($order->status === 'cancelled') bg-red-100 text-red-700
                                    @endif">
                                    {{ $order->status }}
                                </span>
                            </td>
                            <td class="py-4">
                                <a href="{{ route('admin.orders.show', $order) }}" class="text-indigo-600 hover:underline">جزئیات</a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="py-8 text-center text-gray-400">سفارشی یافت نشد.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            <div class="mt-6 text-center">
                <a href="{{ route('admin.orders.index') }}" class="text-sm text-indigo-600 font-medium hover:underline">
                    مشاهده تمام سفارشات ←
                </a>
            </div>
        </div>

    </div>

</div>

</x-admin-layout>
