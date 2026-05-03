<x-app-layout>

<div class="max-w-7xl mx-auto px-4 py-8">

    <!-- Page Header -->
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-800">
            @if(isset($currentCategory))
                {{ $currentCategory->name }}
            @else
                همه محصولات
            @endif
        </h1>
        @if(isset($currentCategory) && $currentCategory->parent)
            <div class="flex items-center gap-2 text-sm text-gray-500 mt-1">
                <a href="{{ route('home') }}" class="hover:text-indigo-600">خانه</a>
                <span>/</span>
                @if($currentCategory->parent->parent)
                    <a href="{{ route('products.index', ['category' => $currentCategory->parent->parent->id]) }}"
                       class="hover:text-indigo-600">{{ $currentCategory->parent->parent->name }}</a>
                    <span>/</span>
                @endif
                <a href="{{ route('products.index', ['category' => $currentCategory->parent->id]) }}"
                   class="hover:text-indigo-600">{{ $currentCategory->parent->name }}</a>
                <span>/</span>
                <span class="text-gray-800">{{ $currentCategory->name }}</span>
            </div>
        @endif
    </div>

    <div class="flex flex-col lg:flex-row gap-6">

        <!-- ===== SIDEBAR FILTERS ===== -->
        <aside class="lg:w-72 flex-shrink-0">
            <form action="{{ route('products.index') }}" method="GET" id="filterForm">

                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5 space-y-5">

                    <h2 class="font-bold text-gray-800 text-lg pb-3 border-b border-gray-100">
                        فیلتر محصولات
                    </h2>

                    <!-- Search -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">جستجو</label>
                        <input type="text" name="search"
                               value="{{ request('search') }}"
                               placeholder="نام محصول، برند..."
                               class="w-full px-4 py-2.5 rounded-xl border border-gray-200
                                      focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500
                                      outline-none text-sm transition-colors">
                    </div>

                    <!-- Category Tree -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">دسته‌بندی</label>
                        <div class="space-y-1 max-h-64 overflow-y-auto">
                            <label class="flex items-center gap-2 px-2 py-1.5 rounded-lg hover:bg-gray-50 cursor-pointer">
                                <input type="radio" name="category" value=""
                                       {{ !request('category') ? 'checked' : '' }}
                                       class="text-indigo-600" onchange="this.form.submit()">
                                <span class="text-sm text-gray-700">همه دسته‌ها</span>
                            </label>
                            @foreach($allCategories as $cat)
                                @if(is_null($cat->parent_id))
                                <label class="flex items-center gap-2 px-2 py-1.5 rounded-lg hover:bg-gray-50 cursor-pointer">
                                    <input type="radio" name="category" value="{{ $cat->id }}"
                                           {{ request('category') == $cat->id ? 'checked' : '' }}
                                           class="text-indigo-600" onchange="this.form.submit()">
                                    <span class="text-sm font-semibold text-gray-800">{{ $cat->name }}</span>
                                </label>
                                @foreach($cat->children as $child)
                                <label class="flex items-center gap-2 pr-5 py-1.5 rounded-lg hover:bg-gray-50 cursor-pointer">
                                    <input type="radio" name="category" value="{{ $child->id }}"
                                           {{ request('category') == $child->id ? 'checked' : '' }}
                                           class="text-indigo-600" onchange="this.form.submit()">
                                    <span class="text-sm text-gray-700">{{ $child->name }}</span>
                                </label>
                                @foreach($child->children as $grandchild)
                                <label class="flex items-center gap-2 pr-10 py-1.5 rounded-lg hover:bg-gray-50 cursor-pointer">
                                    <input type="radio" name="category" value="{{ $grandchild->id }}"
                                           {{ request('category') == $grandchild->id ? 'checked' : '' }}
                                           class="text-indigo-600" onchange="this.form.submit()">
                                    <span class="text-xs text-gray-600">{{ $grandchild->name }}</span>
                                </label>
                                @endforeach
                                @endforeach
                                @endif
                            @endforeach
                        </div>
                    </div>

                    <!-- Brand Filter -->
                    @if($brands->count() > 0)
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">برند</label>
                        <select name="brand"
                                class="w-full px-3 py-2.5 rounded-xl border border-gray-200
                                       focus:border-indigo-500 outline-none text-sm"
                                onchange="this.form.submit()">
                            <option value="">همه برندها</option>
                            @foreach($brands as $brand)
                                <option value="{{ $brand }}"
                                        {{ request('brand') == $brand ? 'selected' : '' }}>
                                    {{ $brand }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    @endif

                    <!-- Price Range -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">محدوده قیمت (تومان)</label>
                        <div class="grid grid-cols-2 gap-2">
                            <input type="number" name="price_min"
                                   value="{{ request('price_min') }}"
                                   placeholder="از"
                                   class="px-3 py-2 rounded-xl border border-gray-200
                                          focus:border-indigo-500 outline-none text-sm">
                            <input type="number" name="price_max"
                                   value="{{ request('price_max') }}"
                                   placeholder="تا"
                                   class="px-3 py-2 rounded-xl border border-gray-200
                                          focus:border-indigo-500 outline-none text-sm">
                        </div>
                    </div>

                    <!-- Sort -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">مرتب‌سازی</label>
                        <select name="sort"
                                class="w-full px-3 py-2.5 rounded-xl border border-gray-200
                                       focus:border-indigo-500 outline-none text-sm"
                                onchange="this.form.submit()">
                            <option value="latest"   {{ request('sort','latest') == 'latest'    ? 'selected' : '' }}>جدیدترین</option>
                            <option value="cheapest" {{ request('sort') == 'cheapest' ? 'selected' : '' }}>ارزان‌ترین</option>
                            <option value="expensive"{{ request('sort') == 'expensive'? 'selected' : '' }}>گران‌ترین</option>
                            <option value="name"     {{ request('sort') == 'name'     ? 'selected' : '' }}>الفبایی</option>
                        </select>
                    </div>

                    <!-- Filter Buttons -->
                    <div class="flex gap-2 pt-2">
                        <button type="submit"
                                class="flex-1 bg-indigo-600 hover:bg-indigo-700 text-white
                                       py-2.5 rounded-xl text-sm font-medium transition-colors">
                            اعمال
                        </button>
                        <a href="{{ route('products.index') }}"
                           class="flex-1 text-center bg-gray-100 hover:bg-gray-200 text-gray-700
                                  py-2.5 rounded-xl text-sm font-medium transition-colors">
                            پاک کردن
                        </a>
                    </div>

                </div>
            </form>
        </aside>

        <!-- ===== PRODUCTS GRID ===== -->
        <div class="flex-1">

            <!-- Results Info + Cart Button -->
            <div class="flex items-center justify-between mb-4">
                <p class="text-sm text-gray-500">
                    <span class="font-semibold text-gray-800">{{ $products->count() }}</span> محصول یافت شد
                </p>

                <!-- دکمه مشاهده سبد -->
                <a href="{{ route('orders.create') }}"
                   class="relative flex items-center gap-2 bg-indigo-600 hover:bg-indigo-700
                          text-white text-sm px-4 py-2 rounded-xl transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                    </svg>
                    سبد سفارش
                    <span id="header-cart-count"
                          class="bg-red-500 text-white text-xs w-5 h-5 rounded-full
                                 flex items-center justify-center font-bold">
                        0
                    </span>
                </a>

                <!-- Active Filters -->
                <div class="flex flex-wrap gap-2">
                    @if(request('search'))
                        <span class="inline-flex items-center gap-1 bg-indigo-100 text-indigo-700
                                     text-xs px-3 py-1 rounded-full">
                            جستجو: {{ request('search') }}
                            <a href="{{ request()->fullUrlWithQuery(['search' => null]) }}"
                               class="hover:text-red-600">×</a>
                        </span>
                    @endif
                    @if(request('brand'))
                        <span class="inline-flex items-center gap-1 bg-purple-100 text-purple-700
                                     text-xs px-3 py-1 rounded-full">
                            برند: {{ request('brand') }}
                            <a href="{{ request()->fullUrlWithQuery(['brand' => null]) }}"
                               class="hover:text-red-600">×</a>
                        </span>
                    @endif
                </div>
            </div>

            <!-- Products -->
            @if($products->count() > 0)
            <div class="grid grid-cols-2 sm:grid-cols-2 md:grid-cols-3 xl:grid-cols-4 gap-4">
                @foreach($products as $product)
                @php
                    $img = $product->images->where('is_featured', true)->first()
                        ?? $product->images->first();
                    $imgUrl = $img ? Storage::url($img->image) : '';
                    // قیمت: اول price_single، بعد price، بعد صفر
                    $price = $product->price_single ?? $product->price ?? 0;
                @endphp
                <div class="group bg-white rounded-2xl overflow-hidden shadow-sm hover:shadow-lg
                            transition-all duration-300 hover:-translate-y-1 border border-gray-100
                            flex flex-col">

                    <!-- Product Image -->
                    <a href="{{ route('products.show', $product) }}" class="block">
                        <div class="aspect-square bg-gray-50 overflow-hidden">
                            @if($img)
                                <img src="{{ $imgUrl }}"
                                     alt="{{ $product->name }}"
                                     class="w-full h-full object-cover group-hover:scale-110
                                            transition-transform duration-500">
                            @else
                                <div class="w-full h-full flex items-center justify-center bg-gray-100">
                                    <svg class="w-14 h-14 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                              d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                                    </svg>
                                </div>
                            @endif
                        </div>
                    </a>

                    <!-- Product Info -->
                    <div class="p-4 flex flex-col flex-1">
                        <a href="{{ route('products.show', $product) }}" class="flex-1">
                            <h3 class="font-semibold text-gray-800 text-sm leading-tight
                                       group-hover:text-indigo-600 transition-colors line-clamp-2">
                                {{ $product->name }}
                            </h3>
                            <div class="flex flex-wrap gap-1 mt-1.5">
                                @if($product->brand)
                                    <span class="text-xs bg-gray-100 text-gray-600 px-2 py-0.5 rounded-full">
                                        {{ $product->brand }}
                                    </span>
                                @endif
                                @if($product->type)
                                    <span class="text-xs bg-indigo-50 text-indigo-600 px-2 py-0.5 rounded-full">
                                        {{ $product->type }}
                                    </span>
                                @endif
                            </div>
                        </a>

                        <!-- Prices -->
                        <div class="mt-3 pt-3 border-t border-gray-100">
                            @if($product->price_single)
                                <p class="text-indigo-600 font-bold text-sm">
                                    {{ number_format($product->price_single) }}
                                    <span class="text-xs font-normal">تومان</span>
                                </p>
                            @endif
                            @if($product->price_wholesale)
                                <p class="text-gray-400 text-xs mt-0.5">
                                    عمده: {{ number_format($product->price_wholesale) }} تومان
                                </p>
                            @endif
                        </div>

                        <!-- دکمه‌ها -->
                        <div class="flex gap-2 mt-3">
                            {{-- ✅ دکمه افزودن به سبد --}}
                            <button type="button"
                                    onclick="addToCart(
                                        {{ $product->id }},
                                        '{{ addslashes($product->name) }}',
                                        {{ $price }},
                                        '{{ $imgUrl }}'
                                    )"
                                    class="flex-1 bg-indigo-600 hover:bg-indigo-700 text-white
                                           text-sm py-2.5 rounded-xl font-medium transition-colors
                                           flex items-center justify-center gap-1">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M12 4v16m8-8H4"/>
                                </svg>
                                افزودن
                            </button>
                            <a href="{{ route('products.show', $product) }}"
                               class="px-3 bg-gray-100 hover:bg-gray-200 text-gray-700
                                      text-sm py-2.5 rounded-xl transition-colors text-center">
                                جزئیات
                            </a>
                        </div>
                    </div>

                </div>
                @endforeach
            </div>

            @else
            <div class="text-center py-20 text-gray-400">
                <svg class="w-20 h-20 mx-auto mb-4 text-gray-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                          d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <h3 class="text-xl font-semibold text-gray-500 mb-2">محصولی یافت نشد</h3>
                <p class="text-sm">فیلترها را تغییر دهید</p>
                <a href="{{ route('products.index') }}"
                   class="mt-4 inline-block bg-indigo-600 text-white px-6 py-2.5 rounded-xl
                          text-sm hover:bg-indigo-700 transition-colors">
                    نمایش همه محصولات
                </a>
            </div>
            @endif

        </div>
    </div>
</div>

{{-- ===== Toast اعلان ===== --}}
<div id="cart-toast"
     class="fixed bottom-6 left-6 bg-green-600 text-white px-5 py-3 rounded-xl shadow-lg
            text-sm font-medium transition-all duration-300 opacity-0 pointer-events-none z-50 flex items-center gap-2">
    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
    </svg>
    <span id="toast-msg">به سبد اضافه شد</span>
</div>

@push('scripts')
<script>
    // ✅ کلید یکسان با صفحه orders/create
    const CART_KEY = 'cart_user_{{ auth()->id() }}';

    let cart = [];
    let cartIndex = 0;

    // ===== بارگذاری سبد از localStorage =====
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
                price:     item.price,
                image:     item.image     ?? '',
                quantity:  item.quantity  ?? 1,
            }));

            // cartIndex رو از بزرگترین id تنظیم کن
            const maxId = Math.max(...cart.map(i => i.id));
            cartIndex = maxId + 1;

        } catch (e) {
            console.error('Cart load error:', e);
            localStorage.removeItem(CART_KEY);
            cart = [];
            cartIndex = 0;
        }
    }

    // ===== ذخیره سبد در localStorage =====
    function saveCart() {
        if (cart.length === 0) {
            localStorage.removeItem(CART_KEY);
        } else {
            localStorage.setItem(CART_KEY, JSON.stringify(cart));
        }
    }

    // ===== آپدیت شمارنده سبد در header =====
    function updateHeaderCount() {
        const el = document.getElementById('header-cart-count');
        if (!el) return;
        const total = cart.reduce((sum, i) => sum + i.quantity, 0);
        el.textContent = total;
        el.style.display = total === 0 ? 'none' : 'flex';
    }

    // ===== نمایش toast =====
    function showToast(msg) {
        const toast = document.getElementById('cart-toast');
        const msgEl = document.getElementById('toast-msg');
        if (!toast) return;
        msgEl.textContent = msg;
        toast.classList.remove('opacity-0', 'pointer-events-none');
        toast.classList.add('opacity-100');
        setTimeout(() => {
            toast.classList.add('opacity-0', 'pointer-events-none');
            toast.classList.remove('opacity-100');
        }, 2000);
    }

    // ===== افزودن به سبد =====
    function addToCart(productId, productName, price, image) {
        const existing = cart.find(i => i.productId === productId);

        if (existing) {
            existing.quantity++;
            showToast('تعداد ' + productName + ' افزایش یافت');
        } else {
            cart.push({
                id:        cartIndex++,
                productId: productId,
                name:      productName,
                price:     price,
                image:     image,
                quantity:  1,
            });
            showToast(productName + ' به سبد اضافه شد');
        }

        saveCart();
        updateHeaderCount();
    }

    // ===== اجرا هنگام load =====
    document.addEventListener('DOMContentLoaded', function () {
        loadCart();
        updateHeaderCount();
    });
</script>
@endpush

</x-app-layout>
