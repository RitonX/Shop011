<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            ثبت سفارش جدید
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

                <!-- بخش راست: سبد سفارش -->
                <div class="lg:col-span-1 lg:col-start-3 lg:row-start-1">
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 lg:sticky lg:top-6">
                        <h3 class="text-lg font-semibold mb-4 flex items-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293
                                         2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0
                                         000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                            </svg>
                            سبد سفارش
                            <span id="cart-count"
                                  class="bg-indigo-600 text-white text-xs px-2 py-0.5 rounded-full">
                                0
                            </span>
                        </h3>

                        <form action="{{ route('orders.store') }}" method="POST" id="orderForm">
                            @csrf

                            <div id="cart-items"
                                 class="space-y-3 mb-4 max-h-96 overflow-y-auto">
                                <p class="text-center text-gray-400 text-sm py-8">
                                    سبد خرید خالی است
                                </p>
                            </div>

                            <div class="border-t pt-4 mb-4">
                                <div class="flex justify-between items-center">
                                    <span class="text-gray-600">جمع کل:</span>
                                    <span id="total-amount"
                                          class="text-xl font-bold text-indigo-600">
                                        0 تومان
                                    </span>
                                </div>
                            </div>

                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    توضیحات (اختیاری)
                                </label>
                                <textarea name="notes" rows="3"
                                          class="w-full rounded-xl border-gray-300 shadow-sm
                                                 focus:border-indigo-500 focus:ring-indigo-500 text-sm"
                                          placeholder="توضیحات خود را وارد کنید...">{{ old('notes') }}</textarea>
                            </div>

                            @auth
                                <button type="submit"
                                        id="submit-btn"
                                        disabled
                                        class="w-full bg-indigo-600 hover:bg-indigo-700
                                               disabled:bg-gray-300 disabled:cursor-not-allowed
                                               text-white font-semibold py-3 rounded-xl transition-colors">
                                    ثبت سفارش
                                </button>
                            @else
                                <a href="{{ route('login') }}"
                                   id="submit-btn-guest"
                                   class="w-full bg-indigo-600 hover:bg-indigo-700
                                          text-white font-semibold py-3 rounded-xl transition-colors
                                          flex items-center justify-center">
                                    ورود و ثبت سفارش
                                </a>
                                <p class="text-xs text-center text-gray-500 mt-2">
                                    برای ثبت نهایی سفارش باید وارد حساب خود شوید
                                </p>
                            @endauth
                        </form>
                    </div>
                </div>

                <!-- بخش چپ: دسته‌بندی + محصولات -->
                <div class="lg:col-span-2 lg:col-start-1 lg:row-start-1 space-y-6">

                    <!-- انتخاب دسته‌بندی -->
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                        <h3 class="text-lg font-semibold mb-4 flex items-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M4 6h16M4 12h16M4 18h16"/>
                            </svg>
                            انتخاب دسته‌بندی
                        </h3>

                        {{-- ✅ فرم جداگانه برای فیلتر دسته‌بندی --}}
                        <form action="{{ route('orders.create') }}" method="GET" id="categoryForm">
                            <select name="category"
                                    class="w-full rounded-xl border-gray-300 shadow-sm
                                        focus:border-indigo-500 focus:ring-indigo-500"
                                    onchange="this.form.submit()">
                                
                                <option value="">همه محصولات</option>
                                
                                @foreach($categories as $category)
                                    {{-- ✅ دسته اصلی هم قابل انتخاب --}}
                                    <option value="{{ $category->id }}"
                                        {{ request('category') == $category->id ? 'selected' : '' }}
                                        class="font-bold">
                                        {{ $category->name }}
                                    </option>
                                    
                                    @foreach($category->children as $child)
                                        <option value="{{ $child->id }}"
                                            {{ request('category') == $child->id ? 'selected' : '' }}>
                                            &nbsp;&nbsp;└ {{ $child->name }}
                                        </option>
                                        
                                        @foreach($child->children as $grandchild)
                                            <option value="{{ $grandchild->id }}"
                                                {{ request('category') == $grandchild->id ? 'selected' : '' }}>
                                                &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;└ {{ $grandchild->name }}
                                            </option>
                                        @endforeach
                                    @endforeach
                                @endforeach
                                
                            </select>
                        </form>


                        {{-- ✅ نمایش دسته‌بندی انتخابی --}}
                        @if($selectedCategory)
                            <div class="mt-3 flex items-center gap-2 text-sm text-indigo-600">
                                <span>فیلتر: <strong>{{ $selectedCategory->name }}</strong></span>
                                <a href="{{ route('orders.create') }}"
                                   class="text-red-500 hover:text-red-700 text-xs underline">
                                    حذف فیلتر
                                </a>
                            </div>
                        @endif
                    </div>

                    <!-- لیست محصولات -->
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                        <h3 class="text-lg font-semibold mb-4">
                            محصولات
                            @if($products->isNotEmpty())
                                <span class="text-sm font-normal text-gray-400">
                                    ({{ $products->count() }} محصول)
                                </span>
                            @endif
                        </h3>

                        @if($products->isEmpty())
                            <div class="text-center py-12 text-gray-400">
                                <svg class="w-16 h-16 mx-auto mb-3 text-gray-300" fill="none"
                                     stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2
                                             2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414
                                             2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414
                                             -2.414A1 1 0 006.586 13H4"/>
                                </svg>
                                <p class="text-sm">محصولی یافت نشد</p>
                            </div>
                        @else
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                @foreach($products as $product)
                                    @php
                                        $img    = $product->images->where('is_featured', true)->first()
                                               ?? $product->images->first();
                                        $imgUrl = $img ? Storage::url($img->image) : '';
                                        $price  = $product->price_single ?? $product->price ?? 0;
                                    @endphp
                                    <div class="border border-gray-200 rounded-xl p-4
                                                hover:border-indigo-300 transition-colors">
                                        <div class="flex gap-3">
                                            <!-- تصویر -->
                                            <div class="w-20 h-20 flex-shrink-0 bg-gray-100
                                                        rounded-lg overflow-hidden">
                                                @if($img)
                                                    <img src="{{ $imgUrl }}"
                                                         alt="{{ $product->name }}"
                                                         class="w-full h-full object-cover">
                                                @else
                                                    <div class="w-full h-full flex items-center justify-center">
                                                        <svg class="w-8 h-8 text-gray-300" fill="none"
                                                             stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                  stroke-width="2"
                                                                  d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8
                                                                     4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                                                        </svg>
                                                    </div>
                                                @endif
                                            </div>

                                            <!-- اطلاعات -->
                                            <div class="flex-1 min-w-0">
                                                <h4 class="font-semibold text-gray-800 text-sm truncate">
                                                    {{ $product->name }}
                                                </h4>
                                                @if($product->brand)
                                                    <p class="text-xs text-gray-500 mt-0.5">
                                                        {{ $product->brand }}
                                                    </p>
                                                @endif
                                                <p class="text-indigo-600 font-bold text-sm mt-1">
                                                    {{ number_format($price) }} تومان
                                                </p>

                                                <div class="flex gap-2 mt-2">
                                                    <button type="button"
                                                            onclick="addToCart(
                                                                {{ $product->id }},
                                                                '{{ addslashes($product->name) }}',
                                                                {{ $price }},
                                                                '{{ $imgUrl }}'
                                                            )"
                                                            class="flex-1 bg-indigo-600 hover:bg-indigo-700
                                                                   text-white text-xs py-1.5 rounded-lg
                                                                   transition-colors">
                                                        افزودن
                                                    </button>
                                                    <a href="{{ route('products.show', $product) }}"
                                                       target="_blank"
                                                       class="flex-1 bg-gray-100 hover:bg-gray-200
                                                              text-gray-700 text-xs py-1.5 rounded-lg
                                                              text-center transition-colors">
                                                        مشاهده
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>

            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        const CART_KEY = 'global_shopping_cart';
        let cart       = [];
        let cartIndex  = 0;

        // ===== بارگذاری سبد =====
        function loadCart() {
            try {
                const saved = localStorage.getItem(CART_KEY);
                if (!saved) return;

                const items = JSON.parse(saved);
                if (!Array.isArray(items) || items.length === 0) return;

                cart = items.map(item => ({
                    id:        item.id        ?? cartIndex,
                    productId: item.productId,
                    name:      item.name,
                    price:     Number(item.price)    || 0,
                    image:     item.image     ?? '',
                    quantity:  Number(item.quantity) || 1,
                }));

                const maxId = Math.max(...cart.map(i => i.id));
                cartIndex   = isFinite(maxId) ? maxId + 1 : 0;

            } catch (e) {
                console.error('Cart load error:', e);
                localStorage.removeItem(CART_KEY);
                cart      = [];
                cartIndex = 0;
            }
        }

        // ===== ذخیره سبد =====
        function saveCart() {
            if (cart.length === 0) {
                localStorage.removeItem(CART_KEY);
            } else {
                localStorage.setItem(CART_KEY, JSON.stringify(cart));
            }
            // ✅ آپدیت badge هدر
            updateHeaderBadge();
        }

        // ✅ تابع آپدیت badge هدر
        function updateHeaderBadge() {
            const badge = document.getElementById('cart-badge');
            if (!badge) return;

            const total = cart.reduce((sum, i) => sum + i.quantity, 0);

            if (total > 0) {
                badge.textContent = total;
                badge.classList.remove('hidden');
            } else {
                badge.classList.add('hidden');
            }
        }

        // ===== افزودن به سبد =====
        function addToCart(productId, productName, price, image) {
            const existing = cart.find(i => i.productId === productId);

            if (existing) {
                existing.quantity++;
            } else {
                cart.push({
                    id:        cartIndex++,
                    productId: productId,
                    name:      productName,
                    price:     price,
                    image:     image,
                    quantity:  1,
                });
            }

            saveCart();
            updateCartDisplay();
            showToast('محصول به سبد اضافه شد ✓');
        }

        // ===== حذف از سبد =====
        function removeFromCart(id) {
            cart = cart.filter(i => i.id !== id);
            saveCart();
            updateCartDisplay();
        }

        // ===== تغییر تعداد =====
        function updateQuantity(id, change) {
            const item = cart.find(i => i.id === id);
            if (!item) return;

            item.quantity += change;

            if (item.quantity < 1) {
                removeFromCart(id);
            } else {
                saveCart();
                updateCartDisplay();
            }
        }

        // ===== نمایش سبد =====
        function updateCartDisplay() {
            const cartItemsEl   = document.getElementById('cart-items');
            const cartCountEl   = document.getElementById('cart-count');
            const totalAmountEl = document.getElementById('total-amount');
            const submitBtn      = document.getElementById('submit-btn');
            const submitBtnGuest = document.getElementById('submit-btn-guest');

            if (!cartItemsEl || !cartCountEl || !totalAmountEl) return;

            if (cart.length === 0) {
                cartItemsEl.innerHTML     =
                    '<p class="text-center text-gray-400 text-sm py-8">سبد خرید خالی است</p>';
                cartCountEl.textContent   = '0';
                totalAmountEl.textContent = '0 تومان';
                if (submitBtn) submitBtn.disabled = true;
                if (submitBtnGuest) submitBtnGuest.classList.add('hidden');
                return;
            }

            const total = cart.reduce((sum, i) => sum + i.price * i.quantity, 0);

            if (submitBtn) submitBtn.disabled = false;
            if (submitBtnGuest) submitBtnGuest.classList.remove('hidden');

            cartItemsEl.innerHTML = cart.map(item => `
                <div class="flex gap-2 items-start border border-gray-200 rounded-lg p-2">
                    ${item.image
                        ? `<img src="${item.image}" alt="${item.name}"
                                class="w-12 h-12 object-cover rounded flex-shrink-0">`
                        : `<div class="w-12 h-12 bg-gray-100 rounded flex-shrink-0
                                       flex items-center justify-center">
                               <svg class="w-6 h-6 text-gray-300" fill="none"
                                    stroke="currentColor" viewBox="0 0 24 24">
                                   <path stroke-linecap="round" stroke-linejoin="round"
                                         stroke-width="2"
                                         d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4
                                            7m8 4v10M4 7v10l8 4"/>
                               </svg>
                           </div>`
                    }
                    <div class="flex-1 min-w-0">
                        <h4 class="text-xs font-semibold text-gray-800 truncate">
                            ${item.name}
                        </h4>
                        <p class="text-xs text-indigo-600 font-bold">
                            ${Number(item.price).toLocaleString('fa-IR')} تومان
                        </p>
                        <div class="flex items-center gap-2 mt-1">
                            <button type="button" onclick="updateQuantity(${item.id}, -1)"
                                    class="w-6 h-6 bg-gray-100 hover:bg-gray-200 rounded
                                           text-gray-600 text-sm leading-none">−</button>
                            <span class="text-sm font-medium">${item.quantity}</span>
                            <button type="button" onclick="updateQuantity(${item.id}, 1)"
                                    class="w-6 h-6 bg-gray-100 hover:bg-gray-200 rounded
                                           text-gray-600 text-sm leading-none">+</button>
                            <button type="button" onclick="removeFromCart(${item.id})"
                                    class="mr-auto text-red-500 hover:text-red-700 text-xs">
                                حذف
                            </button>
                        </div>
                    </div>
                    <input type="hidden"
                           name="items[${item.id}][product_id]"
                           value="${item.productId}">
                    <input type="hidden"
                           name="items[${item.id}][quantity]"
                           value="${item.quantity}">
                </div>
            `).join('');

            cartCountEl.textContent   = cart.reduce((s, i) => s + i.quantity, 0);
            totalAmountEl.textContent = total.toLocaleString('fa-IR') + ' تومان';
            submitBtn.disabled        = false;
            updateHeaderBadge();
        }

        // ===== اجرا =====
        document.addEventListener('DOMContentLoaded', function () {
            loadCart();
            updateCartDisplay();

            const orderForm = document.getElementById('orderForm');
            if (orderForm) {
                orderForm.addEventListener('submit', function () {
                    localStorage.removeItem(CART_KEY);
                });
            }
        });
    </script>
    @endpush

</x-app-layout>
