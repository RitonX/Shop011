<x-admin-layout>

{{-- ============================================================ --}}
{{-- ========== بخش نمایش عادی (پنل ادمین) — مخفی در چاپ ======== --}}
{{-- ============================================================ --}}
<div class="max-w-5xl mx-auto px-4 py-6 sm:py-8 print:hidden">

    <!-- هدر -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-6">
        <div>
            <h1 class="text-xl sm:text-2xl font-bold text-gray-800">سفارش {{ $order->order_number }}</h1>
            <p class="text-sm text-gray-500 mt-1">ثبت شده در {{ $order->created_at->format('Y/m/d H:i') }}</p>
        </div>
        <div class="flex gap-2">
            <button onclick="window.print()"
                    class="px-4 py-2 bg-gray-100 text-gray-700 rounded-xl text-sm font-medium hover:bg-gray-200">
                🖨️ چاپ فاکتور
            </button>
            <a href="{{ route('admin.orders.index') }}"
               class="px-4 py-2 border border-gray-300 text-gray-700 rounded-xl text-sm font-medium hover:bg-gray-50">
                بازگشت
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        <!-- ===== ستون اصلی (اقلام سفارش) ===== -->
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-4 sm:p-6">
                <h2 class="font-bold text-gray-800 mb-4">اقلام سفارش</h2>

                <!-- جدول دسکتاپ -->
                <div class="hidden sm:block overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="bg-gray-50">
                                <th class="px-3 py-2 text-right text-gray-600 font-semibold">#</th>
                                <th class="px-3 py-2 text-right text-gray-600 font-semibold">محصول</th>
                                <th class="px-3 py-2 text-right text-gray-600 font-semibold">تعداد</th>
                                <th class="px-3 py-2 text-right text-gray-600 font-semibold">قیمت واحد</th>
                                <th class="px-3 py-2 text-right text-gray-600 font-semibold">جمع</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach($order->items as $i => $item)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-3 py-3 text-gray-400">{{ $i + 1 }}</td>
                                    <td class="px-3 py-3">
                                        <div class="flex items-center gap-3">
                                            @if($item->product && $item->product->images->first())
                                                <img src="{{ asset('storage/' . $item->product->images->first()->image) }}"
                                                     alt="{{ $item->product_name }}"
                                                     class="w-10 h-10 object-cover rounded-lg flex-shrink-0">
                                            @else
                                                <div class="w-10 h-10 bg-gray-100 rounded-lg flex items-center justify-center flex-shrink-0">
                                                    <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                              d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14"/>
                                                    </svg>
                                                </div>
                                            @endif
                                            <div>
                                                <p class="font-medium text-gray-800">{{ $item->product_name }}</p>
                                                @if($item->product_brand)
                                                    <p class="text-xs text-gray-500">{{ $item->product_brand }}</p>
                                                @endif
                                                @if($item->notes)
                                                    <p class="text-xs text-orange-500 mt-0.5">📌 {{ $item->notes }}</p>
                                                @endif
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-3 py-3">
                                        <span class="bg-blue-50 text-blue-700 px-2 py-1 rounded-lg font-bold text-sm">{{ $item->quantity }}</span>
                                    </td>
                                    <td class="px-3 py-3 font-mono text-gray-700">{{ number_format($item->unit_price) }} تومان</td>
                                    <td class="px-3 py-3 font-mono font-bold text-gray-800">{{ number_format($item->subtotal) }} تومان</td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr class="bg-indigo-50 font-bold">
                                <td colspan="4" class="px-3 py-3 text-right text-gray-700">مبلغ کل:</td>
                                <td class="px-3 py-3 font-mono text-indigo-700 text-lg">{{ number_format($order->total_amount) }} تومان</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                <!-- کارت‌های موبایل -->
                <div class="sm:hidden space-y-3">
                    @foreach($order->items as $i => $item)
                        <div class="bg-gray-50 rounded-xl p-3 border border-gray-100">
                            <div class="flex gap-3">
                                @if($item->product && $item->product->images->first())
                                    <img src="{{ asset('storage/' . $item->product->images->first()->image) }}"
                                         alt="{{ $item->product_name }}"
                                         class="w-14 h-14 object-cover rounded-lg flex-shrink-0">
                                @else
                                    <div class="w-14 h-14 bg-gray-200 rounded-lg flex items-center justify-center flex-shrink-0">
                                        <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                  d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14"/>
                                        </svg>
                                    </div>
                                @endif
                                <div class="flex-1 min-w-0">
                                    <p class="font-bold text-gray-800 text-sm truncate">{{ $item->product_name }}</p>
                                    @if($item->product_brand)
                                        <p class="text-xs text-gray-500">{{ $item->product_brand }}</p>
                                    @endif
                                    @if($item->notes)
                                        <p class="text-xs text-orange-500 mt-0.5">📌 {{ $item->notes }}</p>
                                    @endif
                                </div>
                            </div>
                            <div class="flex justify-between items-center mt-3 pt-2 border-t border-gray-200 text-sm">
                                <div class="flex gap-3">
                                    <span class="text-gray-500">تعداد: <span class="bg-blue-50 text-blue-700 px-1.5 py-0.5 rounded font-bold">{{ $item->quantity }}</span></span>
                                    <span class="text-gray-500">واحد: <span class="font-mono">{{ number_format($item->unit_price) }}</span></span>
                                </div>
                                <span class="font-bold font-mono text-indigo-700">{{ number_format($item->subtotal) }} ت</span>
                            </div>
                        </div>
                    @endforeach
                    <div class="bg-indigo-50 rounded-xl p-4 flex justify-between items-center">
                        <span class="font-bold text-gray-800">مبلغ کل:</span>
                        <span class="font-bold font-mono text-indigo-700 text-lg">{{ number_format($order->total_amount) }} تومان</span>
                    </div>
                </div>

                @if($order->notes)
                    <div class="mt-4 p-3 bg-yellow-50 border border-yellow-200 rounded-xl">
                        <p class="text-xs font-semibold text-yellow-700 mb-1">💬 توضیحات مشتری:</p>
                        <p class="text-sm text-gray-700">{{ $order->notes }}</p>
                    </div>
                @endif
            </div>
        </div>

        <!-- ===== ستون کناری ===== -->
        <div class="space-y-6">

            <!-- مشخصات مشتری -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-4 sm:p-6">
                <h2 class="font-bold text-gray-800 mb-4 flex items-center gap-2">
                    <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                    مشخصات مشتری
                </h2>
                <div class="space-y-3 text-sm">
                    <div class="flex justify-between items-center">
                        <span class="text-gray-500">نام:</span>
                        <span class="font-medium text-gray-800">{{ $order->customer_name ?? $order->user->name ?? '—' }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-gray-500">تلفن:</span>
                        @php $phone = $order->customer_phone ?? $order->user->mobile ?? null; @endphp
                        @if($phone)
                            <a href="tel:{{ $phone }}" class="font-medium text-indigo-600 hover:underline font-mono">{{ $phone }}</a>
                        @else
                            <span class="text-gray-400">—</span>
                        @endif
                    </div>
                    @php $email = $order->customer_email ?? $order->user->email ?? null; @endphp
                    @if($email)
                    <div class="flex justify-between items-center">
                        <span class="text-gray-500">ایمیل:</span>
                        <a href="mailto:{{ $email }}" class="text-indigo-600 hover:underline text-xs">{{ $email }}</a>
                    </div>
                    @endif
                    <div class="flex justify-between items-center">
                        <span class="text-gray-500">شهر:</span>
                        <span class="font-medium text-gray-800">{{ $order->customer_city ?? $order->delivery_city ?? '—' }}</span>
                    </div>
                    @php $postalCode = $order->customer_postal_code ?? $order->delivery_postal_code ?? null; @endphp
                    @if($postalCode)
                    <div class="flex justify-between items-center">
                        <span class="text-gray-500">کد پستی:</span>
                        <span class="font-mono text-gray-800">{{ $postalCode }}</span>
                    </div>
                    @endif
                    <div class="pt-2 border-t border-gray-200">
                        <span class="text-gray-500 block mb-1">آدرس:</span>
                        <p class="text-gray-700 text-xs leading-relaxed">{{ $order->customer_address ?? $order->delivery_address ?? '—' }}</p>
                    </div>
                </div>
            </div>

            <!-- تغییر وضعیت -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-4 sm:p-6">
                <h2 class="font-bold text-gray-800 mb-4 flex items-center gap-2">
                    <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    وضعیت سفارش
                </h2>
                <div class="mb-4">
                    @php
                        $statusLabels = ['pending'=>'در انتظار','confirmed'=>'تایید شده','processing'=>'در پردازش','completed'=>'تکمیل شده','cancelled'=>'لغو شده'];
                        $sl = $statusLabels[$order->status] ?? $order->status;
                    @endphp
                    <span class="px-3 py-1.5 rounded-xl text-sm font-medium
                        @if($order->status === 'pending') bg-yellow-100 text-yellow-700
                        @elseif($order->status === 'confirmed') bg-green-100 text-green-700
                        @elseif($order->status === 'processing') bg-blue-100 text-blue-700
                        @elseif($order->status === 'completed') bg-emerald-100 text-emerald-700
                        @elseif($order->status === 'cancelled') bg-red-100 text-red-700
                        @else bg-gray-100 text-gray-700
                        @endif">
                        وضعیت فعلی: {{ $sl }}
                    </span>
                </div>
                <form action="{{ route('admin.orders.updateStatus', $order) }}" method="POST" class="space-y-3">
                    @csrf
                    @method('PATCH')
                    <select name="status"
                            class="w-full px-4 py-2.5 rounded-xl border border-gray-200 focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 outline-none text-sm">
                        <option value="pending"    {{ $order->status === 'pending'    ? 'selected' : '' }}>⏳ در انتظار تایید</option>
                        <option value="confirmed"  {{ $order->status === 'confirmed'  ? 'selected' : '' }}>✅ تایید شده</option>
                        <option value="processing" {{ $order->status === 'processing' ? 'selected' : '' }}>⚙️ در حال پردازش</option>
                        <option value="completed"  {{ $order->status === 'completed'  ? 'selected' : '' }}>🎉 تکمیل شده</option>
                        <option value="cancelled"  {{ $order->status === 'cancelled'  ? 'selected' : '' }}>❌ لغو شده</option>
                    </select>
                    <button type="submit"
                            class="w-full py-2.5 bg-indigo-600 text-white rounded-xl font-medium hover:bg-indigo-700 transition-colors">
                        ذخیره وضعیت
                    </button>
                </form>
            </div>

            <!-- خلاصه مالی -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-4 sm:p-6">
                <h2 class="font-bold text-gray-800 mb-4 flex items-center gap-2">
                    <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2z"/>
                    </svg>
                    خلاصه مالی
                </h2>
                <div class="space-y-2 text-sm">
                    <div class="flex justify-between py-2 border-b border-gray-100">
                        <span class="text-gray-500">تعداد اقلام:</span>
                        <span class="font-medium">{{ $order->items->count() }} قلم</span>
                    </div>
                    <div class="flex justify-between py-2 border-b border-gray-100">
                        <span class="text-gray-500">تعداد کل:</span>
                        <span class="font-medium">{{ $order->items->sum('quantity') }} عدد</span>
                    </div>
                    <div class="flex justify-between py-2 border-b border-gray-100">
                        <span class="text-gray-500">هزینه ارسال:</span>
                        <span class="text-green-600 font-medium">توافقی</span>
                    </div>
                    <div class="flex justify-between py-3 bg-indigo-50 rounded-xl px-3 mt-2">
                        <span class="font-bold text-gray-800">مبلغ کل:</span>
                        <span class="font-bold text-indigo-600 font-mono text-lg">{{ number_format($order->total_amount) }} تومان</span>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>


{{-- ============================================================ --}}
{{-- ========== فاکتور چاپی حرفه‌ای — فقط در پرینت ============== --}}
{{-- ============================================================ --}}
@php
    $phone = $order->customer_phone ?? $order->user->mobile ?? null;
    $email = $order->customer_email ?? $order->user->email ?? null;
    $postalCode = $order->customer_postal_code ?? $order->delivery_postal_code ?? null;
    $city = $order->customer_city ?? $order->delivery_city ?? null;
    $address = $order->customer_address ?? $order->delivery_address ?? null;
    $customerName = $order->customer_name ?? $order->user->name ?? '—';
@endphp

<div class="hidden print:block font-sans" id="printable-invoice">
    <div style="max-width: 210mm; margin: 0 auto; font-family: Vazirmatn ,Tahoma, Arial, sans-serif; font-size: 12px; color: #1a1a1a; direction: rtl;">

        {{-- === سربرگ فاکتور === --}}
        <table style="width: 100%; border-bottom: 3px solid #333; padding-bottom: 12px; margin-bottom: 16px;">
            <tr>
                <td style="vertical-align: middle;">
                    {{-- لوگو — مسیر لوگو رو مطابق پروژه‌ات تغییر بده --}}
                    {{-- <img src="{{ asset('images/logo.png') }}" alt="لوگو" style="height: 50px;"> --}}
                    <div style="font-size: 20px; font-weight: bold; color: #333;">{{ config('app.name', 'فروشگاه') }}</div>
                    <div style="font-size: 10px; color: #777; margin-top: 2px;">09114190909 <span>📞</span></div>
                </td>
                <td style="text-align: left; vertical-align: middle;">
                    <div style="font-size: 22px; font-weight: bold; color: #333; letter-spacing: 1px;">فاکتور فروش</div>
                </td>
            </tr>
        </table>

        {{-- === اطلاعات فاکتور + مشتری === --}}
        <table class="" style="width: 100%; margin-bottom: 16px; font-size: 11px;">
            <tr>
                <td style="width: 33%; vertical-align: top;">
                    <table style="width: 100%;">
                        <tr>
                            <td style="padding: 3px 0; color: #555; width: 80px;">شماره فاکتور:</td>
                            <td style="padding: 3px 0; font-weight: bold;">{{ $order->order_number }}</td>
                        </tr>
                        <tr>
                            <td style="padding: 3px 0; color: #555;">تاریخ صدور:</td>
                            <td style="padding: 3px 0;">{{ $order->created_at->format('Y/m/d') }} -- {{ $order->created_at->format('H:i') }}</td>
                        </tr>
                        
                    </table>
                </td>
                <td style="width: 67%; vertical-align: top;">
                    <table style="width: 100%;">
                        <tr>
                            

                            <td style="padding: 3px 0; color: #555; width: 60px;">خریدار:</td>
                            <td style="padding: 3px 0; font-weight: bold;">{{ $customerName }}</td>
                            @if($phone)
                                <td style="padding: 3px 0; color: #555;">تلفن:</td>
                                <td style="padding: 3px 0; direction: ltr; text-align: right;">{{ $phone }}</td>
                            @endif
                            @if($city)
                            
                                <td style="padding: 3px 0; color: #555;">شهر:</td>
                                <td style="padding: 3px 0;">{{ $city }}</td>
                            @endif
                        </tr>
                        <tr>
                        <td style="padding: 2px 0; color: #555;">وضعیت:</td>
                            <td style="padding: 2px 0; color: darkgreen ; font-weight: 800;">
                                @php
                                    $printStatusLabels = ['pending'=>'در انتظار تایید','confirmed'=>'تایید شده','processing'=>'در حال پردازش','completed'=>'تکمیل شده','cancelled'=>'لغو شده'];
                                @endphp
                                {{ $printStatusLabels[$order->status] ?? $order->status }}
                            </td>
                         @if($postalCode)
                            <td style="padding: 3px 0; color: #555;">کد پستی:</td>
                            <td style="padding: 3px 0; direction: ltr; text-align: right;">{{ $postalCode }}</td>
                         @endif
                         @if($address)
                            <td style="padding: 3px 0; color: #555; vertical-align: top;">آدرس:</td>
                            <td style="padding: 3px 0; font-size: 10px; line-height: 1.6;">{{ $address }}</td>
                         @endif
                        </tr>
                        
                        
                    </table>
                </td>
            </tr>
        </table>

        {{-- === جدول اقلام === --}}
        <table style="width: 100%; border-collapse: collapse; margin-bottom: 16px;">
            <thead>
                <tr style="background: #f3f4f6;">
                    <th style="border: 1px solid #d1d5db; padding: 8px 6px; text-align: center; font-size: 11px; width: 35px;">ردیف</th>
                    <th style="border: 1px solid #d1d5db; padding: 8px 6px; text-align: right; font-size: 11px;">نام محصول</th>
                    <th style="border: 1px solid #d1d5db; padding: 8px 6px; text-align: center; font-size: 11px; width: 55px;">تعداد</th>
                    <th style="border: 1px solid #d1d5db; padding: 8px 6px; text-align: center; font-size: 11px; width: 110px;">قیمت واحد (تومان)</th>
                    <th style="border: 1px solid #d1d5db; padding: 8px 6px; text-align: center; font-size: 11px; width: 120px;">جمع (تومان)</th>
                </tr>
            </thead>
            <tbody>
                @foreach($order->items as $i => $item)
                    <tr>
                        <td style="border: 1px solid #d1d5db; padding: 7px 6px; text-align: center; color: #666;">{{ $i + 1 }}</td>
                        <td style="border: 1px solid #d1d5db; padding: 7px 6px; text-align: right;">
                            <span style="font-weight: 600;">{{ $item->product_name }}</span>
                            @if($item->product_brand)
                                <span style="color: #888; font-size: 10px; margin-right: 4px;">({{ $item->product_brand }})</span>
                            @endif
                            @if($item->notes)
                                <div style="font-size: 9px; color: #b45309; margin-top: 2px;">📌 {{ $item->notes }}</div>
                            @endif
                        </td>
                        <td style="border: 1px solid #d1d5db; padding: 7px 6px; text-align: center; font-weight: bold;">{{ $item->quantity }}</td>
                        <td style="border: 1px solid #d1d5db; padding: 7px 6px; text-align: center; font-family: monospace;">{{ number_format($item->unit_price) }}</td>
                        <td style="border: 1px solid #d1d5db; padding: 7px 6px; text-align: center; font-family: monospace; font-weight: bold;">{{ number_format($item->subtotal) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        {{-- === خلاصه مالی === --}}
            <table style="width: 320px; margin-right: auto; margin-left: 0; border-collapse: collapse; margin-bottom: 20px;">
            <tr>
                <td style="padding: 6px 10px; border: 1px solid #d1d5db; color: #555; font-size: 11px;">تعداد اقلام:</td>
                <td style="padding: 6px 10px; border: 1px solid #d1d5db; text-align: center; font-size: 11px;">{{ $order->items->count() }} قلم ({{ $order->items->sum('quantity') }} عدد)</td>
            </tr>
            <tr>
                <td style="padding: 6px 10px; border: 1px solid #d1d5db; color: #555; font-size: 11px;">هزینه ارسال:</td>
                <td style="padding: 6px 10px; border: 1px solid #d1d5db; text-align: center; font-size: 11px;">توافقی</td>
            </tr>
            <tr style="background: #eef2ff;">
                <td style="padding: 8px 10px; border: 1px solid #d1d5db; font-weight: bold; font-size: 12px;">مبلغ قابل پرداخت:</td>
                <td style="padding: 8px 10px; border: 1px solid #d1d5db; text-align: center; font-family: monospace; font-weight: bold; font-size: 14px; color: #3730a3;">
                    {{ number_format($order->total_amount) }} تومان
                </td>
            </tr>
        </table>

        {{-- === توضیحات مشتری (اگر وجود داشته باشد) === --}}
        @if($order->notes)
            <div style="border: 1px solid #fbbf24; background: #fffbeb; padding: 8px 12px; border-radius: 4px; margin-bottom: 20px; font-size: 11px;">
                <strong style="color: #92400e;">توضیحات مشتری:</strong>
                <span style="color: #555; margin-right: 6px;">{{ $order->notes }}</span>
            </div>
        @endif

        {{-- === خط جداکننده نقطه‌چین === --}}
        <div style="border-top: 2px dashed #d1d5db; margin: 24px 0 16px;"></div>

        {{-- === بخش امضا و مهر === --}}
        <table style="width: 100%; margin-bottom: 20px;">
            <tr>
                <td style="width: 33%; text-align: center; vertical-align: bottom; padding-top: 40px;">
                    <div style="border-top: 1px solid #999; width: 140px; margin: 0 auto; padding-top: 6px; font-size: 10px; color: #666;">
                        مهر و امضای فروشنده
                    </div>
                </td>
                <td style="width: 33%; text-align: center; vertical-align: bottom; padding-top: 40px;">
                    <div style="border-top: 1px solid #999; width: 140px; margin: 0 auto; padding-top: 6px; font-size: 10px; color: #666;">
                        تحویل‌دهنده
                    </div>
                </td>
                <td style="width: 33%; text-align: center; vertical-align: bottom; padding-top: 40px;">
                    <div style="border-top: 1px solid #999; width: 140px; margin: 0 auto; padding-top: 6px; font-size: 10px; color: #666;">
                        امضای خریدار
                    </div>
                </td>
            </tr>
        </table>

        {{-- === فوتر فاکتور === --}}
        <div style="border-top: 1px solid #e5e7eb; padding-top: 10px; text-align: center; font-size: 9px; color: #999; line-height: 1.8;">
            <div>از خرید شما متشکریم — کالای فروخته شده پس گرفته نمی‌شود مگر با توافق طرفین.</div>
            <div style="margin-top: 2px;">
                این فاکتور به صورت سیستمی صادر شده و دارای اعتبار است.
                &nbsp;|&nbsp;
                تاریخ چاپ: <span id="print-date-invoice"></span>
            </div>
        </div>

    </div>
</div>


{{-- ============================================================ --}}
{{-- ========== استایل‌های چاپ ================================== --}}
{{-- ============================================================ --}}
<style>
    @media print {
        /* مخفی‌سازی کامل پنل ادمین */
        .print\:hidden,
        nav, header, footer, aside,
        [class*="sidebar"], [class*="nav-"] {
            display: none !important;
        }

        /* نمایش فاکتور چاپی */
        .print\:block {
            display: block !important;
        }

        /* تنظیمات صفحه A4 */
        @page {
            size: A4 portrait;
            margin: 10mm 12mm;
        }

        /* حذف پس‌زمینه و سایه */
        body {
            background: white !important;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }

        /* اطمینان از نمایش رنگ پس‌زمینه جدول */
        tr[style*="background"],
        td[style*="background"],
        div[style*="background"] {
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }

        /* جلوگیری از شکستن جدول بین صفحات */
        table { page-break-inside: avoid; }
        tr { page-break-inside: avoid; }
    }

    /* استایل چاپ تاریخ — اسکریپت پایین پر می‌کنه */
    @media screen {
        #printable-invoice { display: none; }
    }
</style>

{{-- ============================================================ --}}
{{-- ========== اسکریپت تاریخ چاپ ============================== --}}
{{-- ============================================================ --}}
<script>
    // تاریخ و ساعت فعلی رو موقع چاپ نشون بده
    document.addEventListener('DOMContentLoaded', function() {
        const el = document.getElementById('print-date-invoice');
        if (el) {
            const now = new Date();
            const y = now.getFullYear();
            const m = String(now.getMonth() + 1).padStart(2, '0');
            const d = String(now.getDate()).padStart(2, '0');
            const h = String(now.getHours()).padStart(2, '0');
            const mi = String(now.getMinutes()).padStart(2, '0');
            el.textContent = y + '/' + m + '/' + d + ' ' + h + ':' + mi;
        }
    });
</script>

</x-admin-layout>
