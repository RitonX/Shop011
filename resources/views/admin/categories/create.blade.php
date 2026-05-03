<x-admin-layout>
<x-slot name="title">افزودن دسته بندی</x-slot>

<div class="p-6 max-w-xl">

<form action="{{ route('admin.categories.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">

@csrf

<div>
<label class="block mb-1">نام دسته</label>
<input type="text" name="name" class="w-full border rounded p-2">
</div>

<div>
<label class="block mb-1">دسته والد</label>

<select name="parent_id" class="w-full border rounded p-2">

<option value="">دسته اصلی</option>

@foreach($categories as $cat)
<option value="{{ $cat->id }}">{{ $cat->name }}</option>
@endforeach

</select>

</div>

<div>
<label class="block mb-1">تصویر</label>
<input type="file" name="image">
</div>

<button class="bg-blue-600 text-white px-4 py-2 rounded">
ذخیره
</button>

</form>

</div>

</x-admin-layout>
