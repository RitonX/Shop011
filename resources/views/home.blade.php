<x-app-layout>

<!-- Hero Banner -->
<!-- <section class="bg-gradient-to-l from-indigo-700 to-purple-700 text-white">
    <div class="max-w-7xl mx-auto px-4 py-16 md:py-24 flex flex-col md:flex-row items-center gap-8">
        <div class="flex-1 text-center md:text-right">
            <h1 class="text-3xl md:text-5xl font-extrabold mb-4 leading-tight">
                فروشگاه عمده فروشی
            </h1>
            <p class="text-indigo-100 text-lg mb-8">
                بهترین محصولات با قیمت‌های رقابتی برای عمده فروشان
            </p>
            <a href="{{ route('products.index') }}"
               class="inline-flex items-center gap-2 bg-white text-indigo-700 font-bold
                      px-8 py-4 rounded-2xl hover:bg-indigo-50 transition-all shadow-lg
                      hover:shadow-xl hover:-translate-y-0.5 transform">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                </svg>
                مشاهده همه محصولات
            </a>
        </div>
        <div class="flex-1 flex justify-center">
            <div class="w-64 h-64 bg-white/10 rounded-3xl flex items-center justify-center backdrop-blur">
                <svg class="w-32 h-32 text-white/60" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1"
                          d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                </svg>
            </div>
        </div>
    </div>
</section> -->

<!-- Stats Bar -->
<!-- <section class="bg-white border-b border-gray-100 shadow-sm">
    <div class="max-w-7xl mx-auto px-4 py-6">
        <div class="grid grid-cols-3 gap-4 text-center">
            <div>
                <p class="text-2xl font-bold text-indigo-600">{{ $totalProducts }}</p>
                <p class="text-sm text-gray-500 mt-1">محصول</p>
            </div>
            <div>
                <p class="text-2xl font-bold text-purple-600">{{ $totalCategories }}</p>
                <p class="text-sm text-gray-500 mt-1">دسته‌بندی</p>
            </div>
            <div>
                <p class="text-2xl font-bold text-green-600">۲۴/۷</p>
                <p class="text-sm text-gray-500 mt-1">پشتیبانی</p>
            </div>
        </div>
    </div>
</section> -->

<!-- Categories Section -->
<section class="max-w-7xl mx-auto px-4 py-12">

    <div class="flex items-center justify-between mb-8">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">دسته‌بندی‌ها</h2>
            <p class="text-gray-500 text-sm mt-1">انتخاب کنید و محصولات مرتبط را ببینید</p>
        </div>
        <a href="{{ route('products.index') }}"
           class="text-sm text-indigo-600 hover:text-indigo-800 font-medium flex items-center gap-1">
            همه محصولات
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
        </a>
    </div>

    <!-- Root Categories Grid -->
    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-4">
        @forelse($rootCategories as $category)
        <a href="{{ route('products.index', ['category' => $category->id]) }}"
           class="group bg-white rounded-2xl overflow-hidden shadow-sm hover:shadow-lg
                  transition-all duration-300 hover:-translate-y-1 border border-gray-100">

            <!-- Category Image -->
            <div class="aspect-square bg-gradient-to-br from-indigo-50 to-purple-50 relative overflow-hidden">
                @if($category->image)
                    <img src="{{ Storage::url($category->image) }}"
                         alt="{{ $category->name }}"
                         class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                @else
                    <div class="w-full h-full flex items-center justify-center">
                        <svg class="w-16 h-16 text-indigo-300 group-hover:text-indigo-500 transition-colors"
                             fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                  d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                        </svg>
                    </div>
                @endif

                <!-- Sub-category count badge -->
                @if($category->children->count() > 0)
                <div class="absolute top-2 left-2 bg-indigo-600 text-white text-xs
                             px-2 py-0.5 rounded-full">
                    {{ $category->children->count() }} زیرگروه
                </div>
                @endif
            </div>

            <!-- Category Info -->
            <div class="p-3 text-center">
                <h3 class="font-semibold text-gray-800 text-sm group-hover:text-indigo-600 transition-colors">
                    {{ $category->name }}
                </h3>
                <p class="text-xs text-gray-400 mt-1">
                    {{ $category->products_count }} محصول
                </p>
            </div>
        </a>
        @empty
        <div class="col-span-5 text-center py-16 text-gray-400">
            <svg class="w-16 h-16 mx-auto mb-4 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                      d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
            </svg>
            <p>دسته‌بندی‌ای یافت نشد</p>
        </div>
        @endforelse
    </div>

</section>

<!-- Sub-categories (if any category selected) -->

<!-- Latest Products Preview -->
<section class="bg-gray-100 py-12">
    <div class="max-w-7xl mx-auto px-4">

        <div class="flex items-center justify-between mb-8">
            <h2 class="text-2xl font-bold text-gray-800">جدیدترین محصولات</h2>
            <a href="{{ route('products.index') }}"
               class="text-sm text-indigo-600 hover:underline">مشاهده همه</a>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-4">
            @foreach($latestProducts as $product)
            <a href="{{ route('products.show', $product) }}"
               class="group bg-white rounded-2xl overflow-hidden shadow-sm hover:shadow-lg
                      transition-all duration-300 hover:-translate-y-1 border border-gray-100">

                <!-- Product Image -->
                <div class="aspect-square bg-gray-50 overflow-hidden">
                    @php $featured = $product->images->where('is_featured', true)->first() ?? $product->images->first(); @endphp
                    @if($featured)
                        <img src="{{ Storage::url($featured->image) }}"
                             alt="{{ $product->name }}"
                             class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                    @else
                        <div class="w-full h-full flex items-center justify-center">
                            <svg class="w-12 h-12 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                      d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                            </svg>
                        </div>
                    @endif
                </div>

                <div class="p-3">
                    <h3 class="font-semibold text-gray-800 text-sm truncate
                               group-hover:text-indigo-600 transition-colors">
                        {{ $product->name }}
                    </h3>
                    @if($product->brand)
                        <p class="text-xs text-gray-400 mt-0.5">{{ $product->brand }}</p>
                    @endif
                    <div class="mt-2 space-y-0.5">
                        @if($product->price_single)
                            <p class="text-indigo-600 font-bold text-sm">
                                {{ number_format($product->price_single) }} تومان
                            </p>
                        @endif
                        @if($product->price_wholesale)
                            <p class="text-gray-400 text-xs">
                                عمده: {{ number_format($product->price_wholesale) }} تومان
                            </p>
                        @endif
                    </div>
                </div>
            </a>
            @endforeach
        </div>
    </div>
</section>

</x-app-layout>
