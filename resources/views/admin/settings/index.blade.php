<x-admin-layout>
    <x-slot name="title">تنظیمات سیستم</x-slot>

    <div class="p-4 sm:p-6">
        <div class="max-w-4xl mx-auto">
            <h2 class="text-2xl font-bold text-gray-800 mb-8 flex items-center gap-2">
                <svg class="w-7 h-7 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066-1.543.94-3.31-.826-2.37-2.37-1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
                تنظیمات سیستم
            </h2>

            <form action="{{ route('admin.settings.update') }}" method="POST">
                @csrf
                @method('PATCH')

                <div class="space-y-6">
                    {{-- تنظیمات عمومی --}}
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 sm:p-8">
                        <h3 class="text-lg font-bold text-gray-800 mb-6 pb-2 border-b">تنظیمات عمومی</h3>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">نام فروشگاه</label>
                                <input type="text" name="app_name" value="{{ old('app_name', $settings['app_name']) }}" 
                                       class="w-full rounded-xl border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">زمان ماندگاری نشست (دقیقه)</label>
                                <input type="number" name="session_lifetime" value="{{ old('session_lifetime', $settings['session_lifetime']) }}" 
                                       class="w-full rounded-xl border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                                <p class="text-xs text-gray-400 mt-1">مثلاً ۴۳۲۰۰ برای ۳۰ روز</p>
                            </div>
                        </div>
                    </div>

                    {{-- تنظیمات SMS.ir --}}
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 sm:p-8">
                        <h3 class="text-lg font-bold text-gray-800 mb-6 pb-2 border-b flex items-center justify-between">
                            تنظیمات پنل پیامک (SMS.ir)
                            <span class="text-xs font-normal text-indigo-600 bg-indigo-50 px-2 py-1 rounded-lg">سرویس اطلاع‌رسانی</span>
                        </h3>
                        
                        <div class="grid grid-cols-1 gap-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">API Key</label>
                                <input type="password" name="smsir_api_key" value="{{ old('smsir_api_key', $settings['smsir_api_key']) }}" 
                                       class="w-full rounded-xl border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500 font-mono">
                            </div>

                            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                                <div class="rounded-2xl border border-gray-100 p-5 bg-gray-50/40">
                                    <h4 class="font-bold text-gray-800 mb-4">قالب و خط OTP (کد ورود)</h4>
                                    <div class="grid grid-cols-1 gap-4">
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-2">شماره خط OTP</label>
                                            <input type="text" name="smsir_otp_line_number" value="{{ old('smsir_otp_line_number', $settings['smsir_otp_line_number']) }}" 
                                                   class="w-full rounded-xl border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500 font-mono">
                                        </div>
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-2">Template ID OTP</label>
                                            <input type="text" name="smsir_otp_template_id" value="{{ old('smsir_otp_template_id', $settings['smsir_otp_template_id']) }}" 
                                                   class="w-full rounded-xl border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500 font-mono">
                                            <p class="text-[10px] text-gray-400 mt-1">در قالب OTP متغیر <span class="font-mono">code</span> استفاده می‌شود</p>
                                        </div>
                                    </div>
                                </div>

                                <div class="rounded-2xl border border-gray-100 p-5 bg-gray-50/40">
                                    <h4 class="font-bold text-gray-800 mb-4">قالب و خط سفارش (تأیید/وضعیت)</h4>
                                    <div class="grid grid-cols-1 gap-4">
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-2">شماره خط سفارش</label>
                                            <input type="text" name="smsir_order_line_number" value="{{ old('smsir_order_line_number', $settings['smsir_order_line_number']) }}" 
                                                   class="w-full rounded-xl border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500 font-mono">
                                        </div>
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-2">Template ID سفارش</label>
                                            <input type="text" name="smsir_order_template_id" value="{{ old('smsir_order_template_id', $settings['smsir_order_template_id']) }}" 
                                                   class="w-full rounded-xl border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500 font-mono">
                                            <p class="text-[10px] text-gray-400 mt-1">در قالب سفارش متغیرهای <span class="font-mono">customer_name</span>، <span class="font-mono">order_number</span> و <span class="font-mono">delivery_day</span> استفاده می‌شود</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="mt-6 p-4 bg-blue-50 rounded-xl">
                            <h4 class="text-xs font-bold text-blue-800 mb-2">راهنمای متغیرهای قالب:</h4>
                            <p class="text-[10px] text-blue-700 leading-relaxed">
                                در صورتی که از سیستم Verify استفاده می‌کنید، متغیرهای زیر را در قالب خود تعریف کنید:<br>
                                1. <code class="bg-white px-1 rounded">customer_name</code> (نام مشتری)<br>
                                2. <code class="bg-white px-1 rounded">order_number</code> (شماره سفارش)<br>
                                3. <code class="bg-white px-1 rounded">delivery_day</code> (روز ارسال تقریبی)
                            </p>
                        </div>
                    </div>

                    <div class="flex justify-end pt-4">
                        <button type="submit" class="w-full sm:w-auto px-12 py-3 bg-indigo-600 text-white font-bold rounded-xl hover:bg-indigo-700 transition-all shadow-lg shadow-indigo-200">
                            ذخیره تمام تنظیمات
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</x-admin-layout>
