<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

use App\Models\Product;
use App\Models\ProductImage;
use App\Models\Category;

use Maatwebsite\Excel\Facades\Excel;
use App\Imports\ProductsImport;

class ProductController extends Controller
{

    public function index()
    {
        $products = Product::with('category','images')
            ->latest()
            ->paginate(500);

        return view('admin.products.index', compact('products'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('admin.products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|max:255',
            'category_id' => 'required|exists:categories,id',
            'price_single' => 'required|numeric',
            'price_wholesale' => 'nullable|numeric',
            'brand' => 'nullable|string|max:255',
            'weight' => 'nullable|string|max:255',
            'type' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'images.*' => 'image|mimes:jpg,jpeg,png,webp|max:2048'
        ]);

        $product = Product::create([
            'name' => $request->name,
            'slug' => Str::slug($request->name) . '-' . Str::random(4), // جلوگیری از خطای تکراری بودن اسلاگ
            'category_id' => $request->category_id,
            'price_single' => $request->price_single,
            'price_wholesale' => $request->price_wholesale,
            'brand' => $request->brand,
            'weight' => $request->weight,
            'type' => $request->type,
            'description' => $request->description
        ]);

        if ($request->hasFile('images')) {
            $first = true;
            foreach ($request->file('images') as $image) {
                $path = $image->store('products', 'public');
                ProductImage::create([
                    'product_id' => $product->id,
                    'image' => $path,
                    'is_featured' => $first
                ]);
                $first = false;
            }
        }

        return redirect()
            ->route('admin.products.index')
            ->with('success','محصول با موفقیت ثبت شد');
    }

    public function setFeatured($id)
    {
        $image = ProductImage::findOrFail($id);

        ProductImage::where('product_id', $image->product_id)
            ->update(['is_featured' => false]);

        $image->update([
            'is_featured' => true
        ]);

        return back()->with('success','تصویر اصلی تغییر کرد');
    }

    public function show(Product $product)
    {
        $product->load('images','category');
        return view('admin.products.show', compact('product'));
    }

    public function edit(Product $product)
    {
        $categories = Category::all();
        $product->load('images');
        return view('admin.products.edit', compact('product','categories'));
    }

    public function update(Request $request, Product $product)
    {
        
        $request->validate([
            'name' => 'required|max:255',
            'category_id' => 'required|exists:categories,id',
            'price_single' => 'required|numeric',
            'price_wholesale' => 'nullable|numeric',
            'brand' => 'nullable|string|max:255',
            'weight' => 'nullable|string|max:255',
            'type' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'images.*' => 'image|mimes:jpg,jpeg,png,webp|max:2048'
        ]);

        // در آپدیت، معمولا اسلاگ را تغییر نمیدهند تا سئو سایت افت نکند. 
        $product->update([
            'name' => $request->name,
            'category_id' => $request->category_id,
            'price_single' => $request->price_single,
            'price_wholesale' => $request->price_wholesale,
            'brand' => $request->brand,
            'weight' => $request->weight,
            'type' => $request->type,
            'description' => $request->description
        ]);

        // اگر عکس جدیدی در حالت ویرایش آپلود شد
        if ($request->hasFile('images')) {
            
            // بررسی میکنیم آیا محصول از قبل عکس اصلی دارد یا خیر
            $hasFeatured = ProductImage::where('product_id', $product->id)->where('is_featured', true)->exists();

            foreach ($request->file('images') as $image) {
                $path = $image->store('products', 'public');
                
                ProductImage::create([
                    'product_id' => $product->id,
                    'image' => $path,
                    'is_featured' => !$hasFeatured // اگر عکس اصلی نداشت، اولین عکسی که الان آپلود میشه اصلی بشه
                ]);
                $hasFeatured = true; 
            }
        }

        return redirect()
            ->route('admin.products.index')
            ->with('success','محصول بروزرسانی شد');
    }

    public function destroy(Product $product)
    {
        foreach ($product->images as $image) {
            Storage::disk('public')->delete($image->image);
            $image->delete();
        }

        $product->delete();

        return redirect()
            ->route('admin.products.index')
            ->with('success','محصول حذف شد');
    }

    public function deleteImage($id)
    {
        $image = ProductImage::findOrFail($id);
        $productId = $image->product_id;
        $wasFeatured = $image->is_featured;

        // حذف فیزیکی و ردیف دیتابیس
        if(Storage::disk('public')->exists($image->image)){
            Storage::disk('public')->delete($image->image);
        }
        $image->delete();

        // اگر عکسی که پاک شد عکس اصلی بود، یک عکس دیگر از همین محصول را به عنوان اصلی تنظیم کن
        if ($wasFeatured) {
            $anotherImage = ProductImage::where('product_id', $productId)->first();
            if ($anotherImage) {
                $anotherImage->update(['is_featured' => true]);
            }
        }

        return back()->with('success','تصویر با موفقیت حذف شد');
    }

    public function importForm()
    {
        return view('admin.products.import');
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,csv'
        ]);

        $import = new ProductsImport();
        Excel::import($import, $request->file('file'));

        if ($request->ajax() || $request->wantsJson()) {
            if (count($import->errors)) {
                return response()->json([
                    'status' => 'error',
                    'errors' => $import->errors
                ], 422);
            }

            return response()->json([
                'status' => 'success',
                'message' => 'محصولات و قیمت‌ها با موفقیت بروزرسانی شدند'
            ], 200);
        }

        if (count($import->errors)) {
            return back()->with('errors_import', $import->errors);
        }
        return back()->with('success', 'محصولات با موفقیت بروزرسانی شدند');
    }

    public function downloadTemplate()
    {
        $headers = [
            'نام محصول', 'دسته بندی', 'قیمت تک', 'قیمت عمده',
            'برند', 'وزن', 'نوع محصول', 'توضیحات', 'لینک تصویر'
        ];
        
        $callback = function() use ($headers) {
            $file = fopen('php://output','w');
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF)); // BOM
            fputcsv($file,$headers);
            fclose($file);
        };
    
        return response()->stream($callback, 200, [
            "Content-Type" => "text/csv; charset=UTF-8",
            "Content-Disposition" => "attachment; filename=products-template.csv"
        ]);
    }
}
