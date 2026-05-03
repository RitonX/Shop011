<x-admin-layout>

<x-slot name="title">ویرایش دسته</x-slot>

<div class="p-6 max-w-xl">

<form action="{{ route('admin.categories.update',$category->id) }}" method="POST" enctype="multipart/form-data" class="space-y-4">

@csrf
@method('PUT')

<div>
<label>نام</label>
<input type="text" name="name" value="{{ $category->name }}" class="w-full border rounded p-2">
</div>

<div>
<label>دسته والد</label>

<select name="parent_id" class="w-full border rounded p-2">

<option value="">دسته اصلی</option>

@foreach($categories as $cat)

<option value="{{ $cat->id }}" {{ $category->parent_id == $cat->id ? 'selected' : '' }}>
{{ $cat->name }}
</option>

@endforeach

</select>

</div>

<div>

@if($category->image)
<img src="{{ asset('storage/'.$category->image) }}" class="w-24 mb-2">
@endif

<input type="file" name="image">

</div>

<button class="bg-green-600 text-white px-4 py-2 rounded">
آپدیت
</button>

</form>

</div>

</x-admin-layout>
