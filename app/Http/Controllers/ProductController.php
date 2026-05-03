<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;
use App\Models\ProductImage;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{

    public function index(Request $request)
    {
        $query = Product::with(['category', 'images']);

        // جستجو
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%$search%")
                  ->orWhere('brand', 'like', "%$search%")
                  ->orWhere('type', 'like', "%$search%")
                  ->orWhere('description', 'like', "%$search%");
            });
        }

        // فیلتر دسته‌بندی (شامل زیرمجموعه‌ها)
        $selectedCategory = null;
        if ($request->filled('category')) {
            $selectedCategory = Category::with('parent.parent')->find($request->category);
            if ($selectedCategory) {
                $categoryIds = $this->getAllChildIds($selectedCategory);
                $query->whereIn('category_id', $categoryIds);
            }
        }

        // فیلتر برند
        if ($request->filled('brand')) {
            $query->where('brand', $request->brand);
        }

        // فیلتر قیمت
        if ($request->filled('price_min')) {
            $query->where('price_single', '>=', $request->price_min);
        }
        if ($request->filled('price_max')) {
            $query->where('price_single', '<=', $request->price_max);
        }

        // مرتب‌سازی
        match ($request->get('sort', 'latest')) {
            'cheapest'  => $query->orderBy('price_single', 'asc'),
            'expensive' => $query->orderBy('price_single', 'desc'),
            'name'      => $query->orderBy('name', 'asc'),
            default     => $query->latest(),
        };

        $products = $query->paginate(12)->withQueryString();

        // داده‌های sidebar
        $allCategories = Category::with('children.children')
            ->whereNull('parent_id')
            ->get();

        $brands = Product::whereNotNull('brand')
            ->distinct()
            ->pluck('brand');

        return view('products.index', compact(
            'products',
            'allCategories',
            'brands',
            'selectedCategory'
        ));
    }

    // Helper - همه ID های یک دسته و زیردسته‌هایش
    private function getAllChildIds(Category $category): array
    {
        $ids = [$category->id];

        foreach ($category->children as $child) {
            $ids = array_merge($ids, $this->getAllChildIds($child));
        }

        return $ids;
    }

    public function create()
    {
        $categories = Category::all();

        return view('products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'            => 'required',
            'category_id'     => 'required',
            'price_single'    => 'nullable',
            'price_wholesale' => 'nullable',
            'images.*'        => 'nullable|image'
        ]);

        $product = Product::create($data);

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $path = $image->store('products', 'public');
                ProductImage::create([
                    'product_id' => $product->id,
                    'image'      => $path
                ]);
            }
        }

        return redirect()->route('products.index');
    }

    public function show(Product $product)
    {
        $product->load(['category', 'images']);

        $relatedProducts = Product::with('images')
            ->where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->take(4)
            ->get();

        return view('products.show', compact('product', 'relatedProducts'));
    }

    public function edit(Product $product)
    {
        $categories = Category::all();
        $product->load('images');

        return view('products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product)
    {
        $data = $request->validate([
            'name'            => 'required',
            'category_id'     => 'required',
            'price_single'    => 'nullable',
            'price_wholesale' => 'nullable',
            'images.*'        => 'nullable|image'
        ]);

        $product->update($data);

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $path = $image->store('products', 'public');
                ProductImage::create([
                    'product_id' => $product->id,
                    'image'      => $path
                ]);
            }
        }

        return redirect()->route('products.edit', $product->id);
    }

    public function destroy(Product $product)
    {
        foreach ($product->images as $img) {
            Storage::disk('public')->delete($img->image);
            $img->delete();
        }

        $product->delete();

        return redirect()->route('products.index');
    }

    public function deleteImage($id)
    {
        $image = ProductImage::findOrFail($id);
        Storage::disk('public')->delete($image->image);
        $image->delete();

        return back();
    }
}
