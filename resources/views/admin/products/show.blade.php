<x-admin-layout>
<x-slot name="title">جزئیات محصول</x-slot>

<div class="max-w-3xl mx-auto py-8">

    {{-- کارت محصول --}}
    <div class="bg-white rounded-lg shadow-lg p-6 flex flex-col md:flex-row gap-6">
        
        {{-- تصویر شاخص --}}
        <div class="md:w-1/3 w-full flex items-center justify-center">
            @if($product->images->count())
                <img src="{{ asset('storage/'.$product->images->first()->image) }}"
                     class="w-48 h-48 rounded-lg shadow border object-cover" alt="{{ $product->name }}">
            @else
                <div class="w-48 h-48 rounded-lg bg-gray-100 flex items-center justify-center text-gray-500">
                    بدون تصویر
                </div>
            @endif
        </div>
        
        {{-- اطلاعات محصول --}}
        <div class="md:w-2/3 w-full space-y-2">
            <h2 class="text-2xl font-bold mb-2">{{ $product->name }}</h2>
            
            <div class="flex gap-2 mb-1">
                <span class="bg-blue-100 text-blue-700 px-2 py-0.5 rounded text-xs">
                    دسته:
                    {{ $product->category->name ?? '---' }}
                </span>
                <span class="bg-yellow-100 text-yellow-700 px-2 py-0.5 rounded text-xs">
                    برند:
                    {{ $product->brand ?? '---' }}
                </span>
            </div>

            <div class="flex gap-2 flex-wrap mb-1">
                <span class="bg-green-100 text-green-700 px-2 rounded text-sm">
                    قیمت تک: {{ number_format($product->price_single) }} تومان
                </span>
                <span class="bg-green-50 text-green-700 px-2 rounded text-sm">
                    قیمت عمده: {{ number_format($product->price_wholesale) }} تومان
                </span>
            </div>
            <div>
                <span class="bg-gray-50 text-gray-700 px-2 rounded text-sm">وزن: {{ $product->weight }}</span>
                <span class="bg-gray-50 text-gray-700 px-2 rounded text-sm">نوع: {{ $product->type }}</span>
            </div>

            {{-- توضیحات --}}
            <div class="mt-3 text-gray-700 leading-7 border p-4 rounded bg-gray-50">
                {{ $product->description }}
            </div>
        </div>
    </div>

    {{-- گالری تصاویر --}}
    <div class="mt-8">
        <h3 class="font-bold mb-4 text-lg">تصاویر محصول</h3>
        <div class="flex gap-3 flex-wrap">
            @foreach($product->images as $img)
                <img src="{{ asset('storage/'.$img->image) }}"
                     class="w-28 h-28 rounded-lg border object-cover" alt="{{ $product->name }}">
            @endforeach
            @if($product->images->count() == 0)
                <div class="text-gray-400">تصویری ثبت نشده است.</div>
            @endif
        </div>
    </div>

</div>
</x-admin-layout>
