<x-app-layout>

    <div class="container mx-auto px-4 py-8">

        <h1 class="text-lg md:text-2xl font-bold mb-6">
            نتایج جستجو برای: "{{ $q }}"
        </h1>

        @if($products->count())
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 md:gap-6">

                @foreach($products as $product)
                    <div class="bg-white shadow-sm rounded-lg p-3 md:p-4">

                        {{-- تصویر محصول --}}
                        @if(!empty($product->image))
                            <img src="{{ asset('storage/'.$product->image) }}"
                                 class="w-full h-32 md:h-40 object-cover rounded-md mb-2">
                        @endif

                        {{-- نام --}}
                        <h2 class="font-semibold text-sm md:text-base">
                            {{ $product->name }}
                        </h2>

                        {{-- قیمت --}}
                        @if(!empty($product->price))
                            <div class="mt-2 text-red-500 text-sm md:text-base">
                                {{ number_format($product->price) }} تومان
                            </div>
                        @endif

                        {{-- لینک --}}
                        <a href="{{ route('products.show', $product) }}"
                           class="mt-3 inline-block text-xs md:text-sm text-blue-600">
                            مشاهده محصول
                        </a>

                    </div>
                @endforeach

            </div>
        @else
            <div class="text-gray-500">
                محصولی با این مشخصات یافت نشد.
            </div>
        @endif

    </div>

</x-app-layout>
