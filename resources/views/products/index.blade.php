<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{-- ✅ اصلاح: currentCategory → selectedCategory --}}
                @if($selectedCategory)
                    محصولات {{ $selectedCategory->name }}
                @else
                    همه محصولات
                @endif
            </h2>

            <!-- آیکن سبد خرید در هدر -->
            <a href="{{ route('orders.create') }}"
               class="relative inline-flex items-center px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl transition-colors">
                <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                </svg>
                مشاهده سبد خرید
                <span id="header-cart-badge"
                      class="hidden absolute -top-2 -right-2 bg-red-500 text-white text-xs font-bold rounded-full h-6 w-6 items-center justify-center">
                    0
                </span>
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="grid grid-cols-1 lg:grid-cols-4 gap-6">

                <!-- ========== Sidebar فیلترها ========== -->
                <div class="lg:col-span-1">
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 lg:sticky lg:top-24">
                        <h3 class="font-bold text-lg mb-4 text-gray-800 border-b pb-2">فیلترها</h3>

                        <form action="{{ route('products.index') }}" method="GET" id="filterForm">

                            <!-- دسته‌بندی -->
                            <div class="mb-6">
                                <label class="block text-sm font-medium text-gray-700 mb-2">دسته‌بندی</label>
                                <div class="sm:hidden flex flex-wrap gap-2">
                                    <a href="{{ route('products.index', request()->except('page', 'category')) }}"
                                       class="px-4 py-2 rounded-full border font-bold text-sm bg-gray-50 text-gray-700 border-gray-200">
                                        همه
                                    </a>
                                    @php
                                        $chipStyles = [
                                            'bg-rose-50 text-rose-700 border-rose-200',
                                            'bg-amber-50 text-amber-700 border-amber-200',
                                            'bg-emerald-50 text-emerald-700 border-emerald-200',
                                            'bg-sky-50 text-sky-700 border-sky-200',
                                            'bg-indigo-50 text-indigo-700 border-indigo-200',
                                            'bg-fuchsia-50 text-fuchsia-700 border-fuchsia-200',
                                        ];
                                    @endphp
                                    @foreach($allCategories as $category)
                                        @php $style = $chipStyles[$loop->index % count($chipStyles)]; @endphp
                                        <a href="{{ route('products.index', array_merge(request()->except('page', 'category'), ['category' => $category->id])) }}"
                                           class="px-4 py-2 rounded-full border font-bold text-sm {{ $style }}">
                                            {{ $category->name }}
                                        </a>
                                    @endforeach
                                </div>
                                <select name="category"
                                        class="hidden sm:block w-full rounded-xl border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm"
                                        onchange="this.form.submit()">
                                    <option value="">همه دسته‌بندی‌ها</option>
                                    {{-- ✅ اصلاح: categories → allCategories --}}
                                    @foreach($allCategories as $category)
                                        <optgroup label="{{ $category->name }}">
                                            @foreach($category->children as $child)
                                                <option value="{{ $child->id }}"
                                                        {{ request('category') == $child->id ? 'selected' : '' }}>
                                                    {{ $child->name }}
                                                </option>
                                                @foreach($child->children as $grandchild)
                                                    <option value="{{ $grandchild->id }}"
                                                            {{ request('category') == $grandchild->id ? 'selected' : '' }}>
                                                        &nbsp;&nbsp;&nbsp;{{ $grandchild->name }}
                                                    </option>
                                                @endforeach
                                            @endforeach
                                        </optgroup>
                                    @endforeach
                                </select>
                            </div>

                            <!-- برند -->
                            @if($brands->isNotEmpty())
                            <div class="mb-6">
                                <label class="block text-sm font-medium text-gray-700 mb-2">برند</label>
                                <select name="brand"
                                        class="w-full rounded-xl border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm"
                                        onchange="this.form.submit()">
                                    <option value="">همه برندها</option>
                                    {{-- ✅ اصلاح: $brand->id و $brand->name → $brand (چون pluck رشته برمی‌گردونه) --}}
                                    @foreach($brands as $brand)
                                        <option value="{{ $brand }}"
                                                {{ request('brand') == $brand ? 'selected' : '' }}>
                                            {{ $brand }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            @endif

                            <!-- محدوده قیمت -->
                            <div class="mb-6">
                                <label class="block text-sm font-medium text-gray-700 mb-2">محدوده قیمت (تومان)</label>
                                <div class="grid grid-cols-2 gap-2">
                                    {{-- ✅ اصلاح: min_price → price_min (هماهنگ با controller) --}}
                                    <input type="number"
                                           name="price_min"
                                           value="{{ request('price_min') }}"
                                           placeholder="از"
                                           class="rounded-xl border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                                    {{-- ✅ اصلاح: max_price → price_max (هماهنگ با controller) --}}
                                    <input type="number"
                                           name="price_max"
                                           value="{{ request('price_max') }}"
                                           placeholder="تا"
                                           class="rounded-xl border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                                </div>
                                <button type="submit"
                                        class="w-full mt-2 bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm py-2 rounded-xl transition-colors">
                                    اعمال
                                </button>
                            </div>

                            <!-- مرتب‌سازی -->
                            <div class="mb-6">
                                <label class="block text-sm font-medium text-gray-700 mb-2">مرتب‌سازی</label>
                                <select name="sort"
                                        class="w-full rounded-xl border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm"
                                        onchange="this.form.submit()">
                                    <option value="latest"   {{ request('sort') == 'latest'   ? 'selected' : '' }}>جدیدترین</option>
                                    <option value="cheapest" {{ request('sort') == 'cheapest' ? 'selected' : '' }}>ارزان‌ترین</option>
                                    <option value="expensive"{{ request('sort') == 'expensive'? 'selected' : '' }}>گران‌ترین</option>
                                    <option value="name"     {{ request('sort') == 'name'     ? 'selected' : '' }}>الفبایی</option>
                                </select>
                            </div>

                            {{-- ✅ اصلاح: min_price/max_price → price_min/price_max --}}
                            @if(request()->hasAny(['category', 'brand', 'price_min', 'price_max', 'sort', 'search']))
                            <a href="{{ route('products.index') }}"
                               class="block w-full text-center bg-red-50 hover:bg-red-100 text-red-600 text-sm py-2 rounded-xl transition-colors">
                                پاک کردن فیلترها
                            </a>
                            @endif

                        </form>
                    </div>
                </div>

                <!-- ========== محصولات ========== -->
                <div class="lg:col-span-3">

                    @if($products->isEmpty())
                        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-12 text-center">
                            <svg class="w-20 h-20 mx-auto mb-4 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/>
                            </svg>
                            <p class="text-gray-500 text-lg">محصولی یافت نشد</p>
                            <a href="{{ route('products.index') }}" class="mt-4 inline-block text-indigo-600 hover:underline text-sm">
                                نمایش همه محصولات
                            </a>
                        </div>
                    @else

                        <!-- تعداد نتایج -->
                        <div class="flex items-center justify-between mb-4">
                            <p class="text-sm text-gray-500">
                                {{ $products->total() }} محصول یافت شد
                            </p>
                        </div>

                        <!-- Grid محصولات -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 mb-6">
                            @foreach($products as $product)
                                @php
                                    $img = $product->images->where('is_featured', true)->first()
                                        ?? $product->images->first();
                                @endphp
                                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-lg transition-shadow">

                                    <!-- تصویر محصول -->
                                    <div class="relative aspect-square bg-gray-50">
                                        @if($img)
                                            <img src="{{ Storage::url($img->image) }}"
                                                 alt="{{ $product->name }}"
                                                 class="w-full h-full object-cover">
                                        @else
                                            <div class="w-full h-full flex items-center justify-center">
                                                <svg class="w-20 h-20 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                          d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                                                </svg>
                                            </div>
                                        @endif
                                    </div>

                                    <!-- اطلاعات محصول -->
                                    <div class="p-4">
                                        <h3 class="font-semibold text-gray-800 mb-1 line-clamp-2 min-h-[3rem]">
                                            {{ $product->name }}
                                        </h3>

                                        {{-- برند --}}
                                        @if($product->brand)
                                            <p class="text-sm text-gray-400 mb-2">{{ $product->brand }}</p>
                                        @endif

                                        <div class="flex items-center justify-between mb-4">
                                            <div>
                                                <p class="text-xl font-bold text-indigo-600">
                                                    {{ number_format($product->price_single ?? 0) }}
                                                </p>
                                                <p class="text-xs text-gray-400">تومان</p>
                                            </div>
                                            @if(($product->stock ?? 1) > 0)
                                                <span class="text-xs text-green-600 bg-green-50 px-2 py-1 rounded-lg">موجود</span>
                                            @else
                                                <span class="text-xs text-red-600 bg-red-50 px-2 py-1 rounded-lg">ناموجود</span>
                                            @endif
                                        </div>

                                        <!-- دکمه‌ها -->
                                        <div class="grid grid-cols-2 gap-2">
                                            <a href="{{ route('products.show', $product) }}"
                                               class="flex items-center justify-center gap-1 bg-gray-100 hover:bg-gray-200 text-gray-700 py-2.5 rounded-xl transition-colors text-sm font-medium">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                          d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                          d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                                </svg>
                                                مشاهده
                                            </a>
                                            <button type="button"
                                                    onclick="addToCart(
                                                        {{ $product->id }},
                                                        '{{ addslashes($product->name) }}',
                                                        {{ $product->price_single ?? 0 }},
                                                        '{{ $img ? Storage::url($img->image) : '' }}'
                                                    )"
                                                    class="flex items-center justify-center gap-1 bg-indigo-600 hover:bg-indigo-700 text-white py-2.5 rounded-xl transition-colors text-sm font-medium">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                          d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                                                </svg>
                                                افزودن
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <!-- Pagination -->
                        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-4">
                            {{ $products->links() }}
                        </div>

                    @endif
                </div>

            </div>
        </div>
    </div>

    @push('scripts')
<script>
    // ✅ استفاده از کلید ثابت برای سبد خرید
    const CART_KEY = 'global_shopping_cart';

    function getCart() {
        const saved = localStorage.getItem(CART_KEY);
        return saved ? JSON.parse(saved) : [];
    }

    function saveCart(cart) {
        if (cart.length === 0) {
            localStorage.removeItem(CART_KEY);
        } else {
            localStorage.setItem(CART_KEY, JSON.stringify(cart));
        }
        // آپدیت بادی هدر و فوتر
        if (typeof updateBadge === 'function') {
            updateBadge();
        }
    }

    function addToCart(productId, productName, price, image) {
        let cart = getCart();

        const existingItem = cart.find(item => item.productId === productId);

        if (existingItem) {
            existingItem.quantity++;
        } else {
            cart.push({
                id:        Date.now(),
                productId: productId,
                name:      productName,
                price:     price,
                image:     image,
                quantity:  1
            });
        }

        saveCart(cart);
        if (typeof showToast === 'function') {
            showToast('محصول به سبد خرید اضافه شد ✓', 'success');
        }
    }
</script>
@endpush


</x-app-layout>
