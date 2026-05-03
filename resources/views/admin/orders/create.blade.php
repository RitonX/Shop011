<x-admin-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            ثبت سفارش جدید (پنل مدیریت)
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-6">
                
                <form action="{{ route('admin.orders.store') }}" method="POST" id="adminOrderForm">
                    @csrf

                    <!-- انتخاب مشتری -->
                    <div class="mb-6 pb-6 border-b">
                        <h3 class="text-lg font-semibold mb-4 flex items-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
                            اطلاعات مشتری
                        </h3>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="md:col-span-2">
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    انتخاب مشتری <span class="text-red-500">*</span>
                                </label>
                                <select name="user_id" id="user_id" class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required>
                                    <option value="">انتخاب مشتری</option>
                                    @foreach($users as $user)
                                        <option value="{{ $user->id }}" 
                                                data-name="{{ $user->name }}"
                                                data-mobile="{{ $user->mobile }}"
                                                data-address="{{ $user->address }}"
                                                data-city="{{ $user->city }}"
                                                data-postal="{{ $user->postal_code }}"
                                                data-lat="{{ $user->latitude }}"
                                                data-lng="{{ $user->longitude }}"
                                                {{ old('user_id') == $user->id ? 'selected' : '' }}>
                                            {{ $user->name }} - {{ $user->mobile }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">نام</label>
                                <input type="text" id="customer_name" class="w-full rounded-md border-gray-300 bg-gray-100" readonly>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">شماره تماس</label>
                                <input type="text" id="customer_mobile" class="w-full rounded-md border-gray-300 bg-gray-100" readonly>
                            </div>
                        </div>
                    </div>

                    <!-- آدرس تحویل -->
                    <div class="mb-6 pb-6 border-b">
                        <h3 class="text-lg font-semibold mb-4 flex items-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                            آدرس تحویل
                        </h3>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="md:col-span-2">
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    آدرس کامل <span class="text-red-500">*</span>
                                </label>
                                <textarea name="delivery_address" id="delivery_address" rows="3" 
                                          class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" 
                                          required>{{ old('delivery_address') }}</textarea>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    شهر <span class="text-red-500">*</span>
                                </label>
                                <input type="text" name="delivery_city" id="delivery_city" 
                                       value="{{ old('delivery_city') }}"
                                       class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" 
                                       required>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    کد پستی
                                </label>
                                <input type="text" name="delivery_postal_code" id="delivery_postal_code" 
                                       value="{{ old('delivery_postal_code') }}"
                                       class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            </div>
                        </div>
                    </div>

                    <!-- موقعیت جغرافیایی -->
                    <div class="mb-6 pb-6 border-b">
                        <h3 class="text-lg font-semibold mb-4 flex items-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/>
                            </svg>
                            موقعیت جغرافیایی (GPS)
                        </h3>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    عرض جغرافیایی (Latitude)
                                </label>
                                <input type="number" step="any" name="delivery_latitude" id="delivery_latitude" 
                                       value="{{ old('delivery_latitude') }}"
                                       class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                       placeholder="مثال: 35.6892">
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    طول جغرافیایی (Longitude)
                                </label>
                                <input type="number" step="any" name="delivery_longitude" id="delivery_longitude" 
                                       value="{{ old('delivery_longitude') }}"
                                       class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                       placeholder="مثال: 51.3890">
                            </div>
                        </div>
                    </div>

                    <!-- محصولات -->
                    <div class="mb-6 pb-6 border-b">
                        <h3 class="text-lg font-semibold mb-4 flex items-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                            </svg>
                            محصولات
                        </h3>
                        
                        <div id="items-container">
                            <div class="item-row border rounded-lg p-4 mb-4 bg-gray-50">
                                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">
                                            محصول <span class="text-red-500">*</span>
                                        </label>
                                        <select name="items[0][product_id]" class="product-select w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required>
                                            <option value="">انتخاب محصول</option>
                                            @foreach($products as $product)
                                                <option value="{{ $product->id }}" 
                                                        data-price="{{ $product->price }}"
                                                        {{ old('items.0.product_id') == $product->id ? 'selected' : '' }}>
                                                    {{ $product->name }} 
                                                    @if($product->brand)
                                                        - {{ $product->brand }}
                                                    @endif
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">
                                            تعداد <span class="text-red-500">*</span>
                                        </label>
                                        <input type="number" name="items[0][quantity]" 
                                               class="quantity-input w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" 
                                               min="1" value="{{ old('items.0.quantity', 1) }}" required>
                                    </div>

                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">
                                            قیمت واحد (تومان) <span class="text-red-500">*</span>
                                        </label>
                                        <input type="number" name="items[0][unit_price]" 
                                               class="unit-price-input w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" 
                                               min="0" step="1000" value="{{ old('items.0.unit_price', 0) }}" required>
                                    </div>

                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">
                                            جمع (تومان)
                                        </label>
                                        <input type="text" class="subtotal-display w-full rounded-md border-gray-300 bg-gray-100" 
                                               value="0" readonly>
                                    </div>

                                    <div class="md:col-span-4">
                                        <label class="block text-sm font-medium text-gray-700 mb-2">
                                            توضیحات محصول
                                        </label>
                                        <input type="text" name="items[0][notes]" 
                                               class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                               placeholder="توضیحات خاص این محصول...">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <button type="button" id="add-item" 
                                class="mt-2 px-4 py-2 bg-green-600 text-white rounded-md hover:bg-green-700 transition flex items-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                            </svg>
                            افزودن محصول
                        </button>

                        <div class="mt-4 p-4 bg-blue-50 rounded-lg">
                            <div class="flex justify-between items-center">
                                <span class="text-lg font-semibold text-gray-700">جمع کل سفارش:</span>
                                <span id="total-amount" class="text-2xl font-bold text-indigo-600">0 تومان</span>
                            </div>
                        </div>
                    </div>

                    <!-- توضیحات -->
                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 mb-2 flex items-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z"/>
                            </svg>
                            توضیحات کلی سفارش
                        </label>
                        <textarea name="notes" rows="3" 
                                  class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                  placeholder="توضیحات کلی سفارش...">{{ old('notes') }}</textarea>
                    </div>

                    <!-- دکمه‌ها -->
                    <div class="flex justify-end gap-3 pt-4 border-t">
                        <a href="{{ route('admin.orders.index') }}" 
                           class="px-6 py-2 bg-gray-300 text-gray-700 rounded-md hover:bg-gray-400 transition">
                            انصراف
                        </a>
                        <button type="submit" 
                                class="px-6 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700 transition flex items-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                            ثبت سفارش
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        let itemIndex = 1;

        // پر کردن اطلاعات مشتری
        document.getElementById('user_id').addEventListener('change', function() {
            const selectedOption = this.options[this.selectedIndex];
            
            if (selectedOption.value) {
                document.getElementById('customer_name').value = selectedOption.dataset.name || '';
                document.getElementById('customer_mobile').value = selectedOption.dataset.mobile || '';
                document.getElementById('delivery_address').value = selectedOption.dataset.address || '';
                document.getElementById('delivery_city').value = selectedOption.dataset.city || '';
                document.getElementById('delivery_postal_code').value = selectedOption.dataset.postal || '';
                document.getElementById('delivery_latitude').value = selectedOption.dataset.lat || '';
                document.getElementById('delivery_longitude').value = selectedOption.dataset.lng || '';
            } else {
                document.getElementById('customer_name').value = '';
                document.getElementById('customer_mobile').value = '';
                document.getElementById('delivery_address').value = '';
                document.getElementById('delivery_city').value = '';
                document.getElementById('delivery_postal_code').value = '';
                document.getElementById('delivery_latitude').value = '';
                document.getElementById('delivery_longitude').value = '';
            }
        });

        // پر کردن قیمت هنگام انتخاب محصول
        document.addEventListener('change', function(e) {
            if (e.target.classList.contains('product-select')) {
                const selectedOption = e.target.options[e.target.selectedIndex];
                const itemRow = e.target.closest('.item-row');
                const priceInput = itemRow.querySelector('.unit-price-input');
                
                if (selectedOption.value && selectedOption.dataset.price) {
                    priceInput.value = selectedOption.dataset.price;
                    calculateSubtotal(itemRow);
                }
            }
        });

        // محاسبه جمع هر ردیف
        function calculateSubtotal(itemRow) {
            const quantity = parseFloat(itemRow.querySelector('.quantity-input').value) || 0;
            const unitPrice = parseFloat(itemRow.querySelector('.unit-price-input').value) || 0;
            const subtotal = quantity * unitPrice;
            
            itemRow.querySelector('.subtotal-display').value = subtotal.toLocaleString('fa-IR');
            calculateTotal();
        }

        // محاسبه جمع کل
        function calculateTotal() {
            let total = 0;
            document.querySelectorAll('.item-row').forEach(row => {
                const quantity = parseFloat(row.querySelector('.quantity-input').value) || 0;
                const unitPrice = parseFloat(row.querySelector('.unit-price-input').value) || 0;
                total += quantity * unitPrice;
            });
            
            document.getElementById('total-amount').textContent = total.toLocaleString('fa-IR') + ' تومان';
        }

        // محاسبه خودکار هنگام تغییر تعداد یا قیمت
        document.addEventListener('input', function(e) {
            if (e.target.classList.contains('quantity-input') || e.target.classList.contains('unit-price-input')) {
                const itemRow = e.target.closest('.item-row');
                calculateSubtotal(itemRow);
            }
        });

        // افزودن محصول جدید
        document.getElementById('add-item').addEventListener('click', function() {
            const container = document.getElementById('items-container');
            const newItem = `
                <div class="item-row border rounded-lg p-4 mb-4 bg-gray-50">
                    <div class="flex justify-between items-start mb-3">
                        <h4 class="font-medium text-gray-700">محصول ${itemIndex + 1}</h4>
                        <button type="button" class="remove-item text-red-600 hover:text-red-800 transition">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </button>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                محصول <span class="text-red-500">*</span>
                            </label>
                            <select name="items[${itemIndex}][product_id]" class="product-select w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required>
                                <option value="">انتخاب محصول</option>
                                @foreach($products as $product)
                                    <option value="{{ $product->id }}" data-price="{{ $product->price }}">
                                        {{ $product->name }} 
                                        @if($product->brand)
                                            - {{ $product->brand }}
                                        @endif
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                تعداد <span class="text-red-500">*</span>
                            </label>
                            <input type="number" name="items[${itemIndex}][quantity]" 
                                   class="quantity-input w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" 
                                   min="1" value="1" required>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                قیمت واحد (تومان) <span class="text-red-500">*</span>
                            </label>
                            <input type="number" name="items[${itemIndex}][unit_price]" 
                                   class="unit-price-input w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" 
                                   min="0" step="1000" value="0" required>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                جمع (تومان)
                            </label>
                            <input type="text" class="subtotal-display w-full rounded-md border-gray-300 bg-gray-100" 
                                   value="0" readonly>
                        </div>
                        <div class="md:col-span-4">
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                توضیحات محصول
                            </label>
                            <input type="text" name="items[${itemIndex}][notes]" 
                                   class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                   placeholder="توضیحات خاص این محصول...">
                        </div>
                    </div>
                </div>
            `;
            container.insertAdjacentHTML('beforeend', newItem);
            itemIndex++;
        });

        // حذف محصول
        document.addEventListener('click', function(e) {
            if (e.target.closest('.remove-item')) {
                const itemRow = e.target.closest('.item-row');
                if (document.querySelectorAll('.item-row').length > 1) {
                    itemRow.remove();
                    calculateTotal();
                } else {
                    showToast('حداقل یک محصول باید انتخاب شود', 'warning');
                }
            }
        });

        // محاسبه اولیه در صورت وجود مقادیر قبلی
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('.item-row').forEach(row => {
                calculateSubtotal(row);
            });
            
            // پر کردن اطلاعات مشتری در صورت انتخاب قبلی
            const userSelect = document.getElementById('user_id');
            if (userSelect.value) {
                userSelect.dispatchEvent(new Event('change'));
            }
        });
    </script>
    @endpush
</x-admin-layout>
