<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use Illuminate\Support\Str;

class CategoryController extends Controller
{

    public function index()
    {
        $categories = Category::latest()->get();

        return view('admin.categories.index', compact('categories'));
    }


    public function create()
    {
        $categories = Category::all();
    
        return view('admin.categories.create', compact('categories'));
    }


    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'image' => 'nullable|image',
            'parent_id' => 'nullable|exists:categories,id'
        ]);

        $data['slug'] = Str::slug($request->name);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('categories', 'public');
        }

        Category::create($data);
        return redirect()->route('admin.categories.index')->with('success', 'دسته بندی با موفقیت ایجاد شد.');
    }


    public function show(Category $category)
    {
        return redirect()->route('products.index', ['category' => $category->id]);
    }


    public function edit(Category $category)
    {
        $categories = Category::where('id','!=',$category->id)->get();

        return view('admin.categories.edit', compact('category','categories'));
    }


    public function update(Request $request, Category $category)
    {
        $data = $request->validate([
            'name' => 'required',
            'image' => 'nullable|image'
        ]);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('categories','public');
        }

        $category->update($data);

        return redirect()->route('admin.categories.index');
    }


    public function destroy(Category $category)
    {
        $category->delete();

        return redirect()->route('admin.categories.index');
    }

}
