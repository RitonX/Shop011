<x-app-layout>

<div class="max-w-7xl mx-auto px-4 py-8">

    <!-- Breadcrumb -->
    <div class="flex items-center gap-2 text-sm text-gray-500 mb-6">
        <a href="{{ route('home') }}" class="hover:text-indigo-600">خانه</a>
        <span>/</span>
        <a href="{{ route('products.index') }}" class="hover:text-indigo-600">محصولات</a>
        @if($product->category)
            <span>/</span>
            <a href="{{ route('products.index', ['category' => $product->category->id]) }}"
               class="hover:text-indigo-600">{{ $product->category->name }}</a>
        @endif
        <span>/</span>
        <span class="text-gray-800">{{ $product->name }}</span>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-12">

        <!-- ===== تصاویر محصول ===== -->
        <div>
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                @if($product->images->count() > 0)
                    @php
                        $featured = $product->images->where('is_featured', true)->first() 
                                 ?? $product->images->first();
                    @endphp
                    
                    <!-- تصویر اصلی -->
                    <div id="mainImage" class="aspect-square bg-gray-50">
                        <img src="{{ Storage::url($featured->image) }}"
                             alt="{{ $product->name }}"
                             class="w-full h-full object-contain">
                    </div>

                    <!-- تصاویر کوچک -->
                    @if($product->images->count() > 1)
                    <div class="p-4 flex gap-2 overflow-x-auto">
                        @foreach($product->images as $image)
                        <button type="button"
                                onclick="changeMainImage('{{ Storage::url($image->image) }}')"
                                class="flex-shrink-0 w-20 h-20 rounded-lg overflow-hidden border-2
                                       {{ $image->id === $featured->id ? 'border-indigo-600' : 'border-gray-200' }}
                                       hover:border-indigo-400 transition-colors">
                            <img src="{{ Storage::url($image->image) }}"
                                 alt="{{ $product->name }}"
                                 class="w-full h-full object-cover">
                        </button>
                        @endforeach
                    </div>
                    @endif
                @else
                    <div class="aspect-square bg-gray-100 flex items-center justify-center">
                        <svg class="w-24 h-24 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                  d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                        </svg>
                    </div>
                @endif
            </div>
        </div>

        <!-- ===== اطلاعات محصول ===== -->
        <div>
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">

                <h1 class="text-2xl md:text-3xl font-bold text-gray-800 mb-3">
                    {{ $product->name }}
                </h1>

                <!-- برند و نوع -->
                <div class="flex flex-wrap gap-2 mb-4">
                    @if($product->brand)
                        <span class="bg-purple-100 text-purple-700 text-sm px-3 py-1 rounded-full">
                            برند: {{ $product->brand }}
                        </span>
                    @endif
                    @if($product->type)
                        <span class="bg-indigo-100 text-indigo-700 text-sm px-3 py-1 rounded-full">
                            نوع: {{ $product->type }}
                        </span>
                    @endif
                    @if($product->category)
                        <span class="bg-gray-100 text-gray-700 text-sm px-3 py-1 rounded-full">
                            {{ $product->category->name }}
                        </span>
                    @endif
                </div>

                <!-- قیمت‌ها -->
                <div class="bg-gradient-to-l from-indigo-50 to-purple-50 rounded-xl p-5 mb-6">
                    @if($product->price_single)
                        <div class="flex items-baseline justify-between mb-2">
                            <span class="text-gray-600 text-sm">قیمت تک فروشی:</span>
                            <span class="text-2xl font-bold text-indigo-600">
                                {{ number_format($product->price_single) }}
                                <span class="text-sm font-normal text-gray-500">تومان</span>
                            </span>
                        </div>
                    @endif
                    @if($product->price_wholesale)
                        <div class="flex items-baseline justify-between">
                            <span class="text-gray-600 text-sm">قیمت عمده فروشی:</span>
                            <span class="text-2xl font-bold text-green-600">
                                {{ number_format($product->price_wholesale) }}
                                <span class="text-sm font-normal text-gray-500">تومان</span>
                            </span>
                        </div>
                    @endif
                </div>

                <!-- توضیحات -->
                @if($product->description)
                <div class="mb-6">
                    <h3 class="font-semibold text-gray-800 mb-2">توضیحات:</h3>
                    <p class="text-gray-600 text-sm leading-relaxed">
                        {{ $product->description }}
                    </p>
                </div>
                @endif

                <!-- دکمه ثبت سفارش -->
                <a href="{{ route('orders.create', ['product_id' => $product->id]) }}"
                   class="block w-full text-center bg-gradient-to-l from-indigo-600 to-purple-600
                          hover:from-indigo-700 hover:to-purple-700
                          text-white font-bold py-4 rounded-xl transition-all
                          shadow-lg hover:shadow-xl transform hover:-translate-y-0.5">
                    <svg class="w-5 h-5 inline-block ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                    </svg>
                    ثبت سفارش این محصول
                </a>

                <p class="text-xs text-gray-400 text-center mt-3">
                    برای ثبت سفارش، فرم را تکمیل کنید و منتظر تماس ما باشید
                </p>

            </div>
        </div>

    </div>

    <!-- ===== محصولات مرتبط ===== -->
    @if($relatedProducts->count() > 0)
    <section class="mt-12">
        <h2 class="text-xl font-bold text-gray-800 mb-6">محصولات مرتبط</h2>
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-4">
            @foreach($relatedProducts as $related)
            <a href="{{ route('products.show', $related) }}"
               class="group bg-white rounded-2xl overflow-hidden shadow-sm hover:shadow-lg
                      transition-all duration-300 hover:-translate-y-1 border border-gray-100">

                <div class="aspect-square bg-gray-50 overflow-hidden">
                    @php $img = $related->images->where('is_featured', true)->first() ?? $related->images->first(); @endphp
                    @if($img)
                        <img src="{{ Storage::url($img->image) }}"
                             alt="{{ $related->name }}"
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
                    <h3 class="font-semibold text-gray-800 text-sm truncate group-hover:text-indigo-600 transition-colors">
                        {{ $related->name }}
                    </h3>
                    @if($related->price_single)
                        <p class="text-indigo-600 font-bold text-sm mt-1">
                            {{ number_format($related->price_single) }} تومان
                        </p>
                    @endif
                </div>
            </a>
            @endforeach
        </div>
    </section>
    @endif

</div>

<script>
function changeMainImage(src) {
    document.querySelector('#mainImage img').src = src;
}
</script>

</x-app-layout>
