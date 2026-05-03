<?php

namespace App\Imports;

use App\Models\Product;
use App\Models\Category;
use App\Models\ProductImage;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithStartRow;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;

class ProductsImport implements ToCollection, WithStartRow
{
    public $errors = [];

    public function startRow(): int
    {
        return 2;
    }

    public function collection(Collection $rows)
    {
        $rowNumber = 2;

        foreach ($rows as $row) {
            try {
                $name           = trim($row[0]);
                $categoryName   = trim($row[1]);
                $priceSingle    = $row[2] ?: 0;
                $priceWholesale = $row[3];
                $brand          = $row[4];
                $weight         = $row[5];
                $type           = $row[6];
                $description    = $row[7];
                $imageUrl       = trim($row[8]);

                if (empty($name)) {
                    throw new \Exception("نام محصول خالی است.");
                }

                if (empty($categoryName)) {
                    throw new \Exception("نام دسته‌بندی خالی است.");
                }

                // ─────────────────────────────────────────
                // ساخت یا پیدا کردن دسته‌بندی با slug
                // ─────────────────────────────────────────
                $category = $this->findOrCreateCategory($categoryName);

                // ─────────────────────────────────────────
                // ذخیره یا آپدیت محصول
                // ─────────────────────────────────────────
                $product = Product::where('name', $name)->first();

                $newData = [
                    'category_id'     => $category->id,
                    'price_single'    => $priceSingle,
                    'price_wholesale' => $priceWholesale,
                    'brand'           => $brand,
                    'weight'          => $weight,
                    'type'            => $type,
                    'description'     => $description,
                ];

                $isNewProduct = false;

                if ($product) {
                    $changes = false;
                    foreach ($newData as $key => $value) {
                        if ($product->{$key} != $value) {
                            $product->{$key} = $value;
                            $changes = true;
                        }
                    }
                    if ($changes) {
                        $product->save();
                    }
                } else {
                    $newData['name'] = $name;
                    $newData['slug'] = $this->generateUniqueSlug($name, 'products');

                    $product      = Product::create($newData);
                    $isNewProduct = true;
                }

                // ─────────────────────────────────────────
                // پردازش تصویر
                // ─────────────────────────────────────────
                if (!empty($imageUrl) && strlen($imageUrl) > 5) {

                    if (!filter_var($imageUrl, FILTER_VALIDATE_URL)) {
                        throw new \Exception("لینک تصویر نامعتبر است: " . $imageUrl);
                    }

                    $hasImage = ProductImage::where('product_id', $product->id)->exists();

                    if ($isNewProduct || !$hasImage) {
                        $this->handleImage($product->id, $imageUrl);
                    }
                }

            } catch (\Exception $e) {
                $this->errors[] = [
                    'row'   => $rowNumber,
                    'error' => $e->getMessage()
                ];
            }

            $rowNumber++;
        }
    }

    // ─────────────────────────────────────────────────────
    // پیدا کردن یا ساختن دسته‌بندی (با پشتیبانی از والد)
    // ─────────────────────────────────────────────────────
    /**
     * فرمت قبول‌شده در اکسل:
     *   - "روغن و کره"          → دسته‌بندی اصلی
     *   - "روغن و کره > روغن"  → دسته‌بندی فرعی
     */
    private function findOrCreateCategory(string $categoryName): Category
    {
        // بررسی آیا دسته‌بندی والد دارد (با جداکننده >)
        $parts = array_map('trim', explode('>', $categoryName));

        $parent = null;

        foreach ($parts as $part) {
            if (empty($part)) continue;

            $slug = $this->generateUniqueSlug($part, 'categories', $parent?->id);

            // جستجو بر اساس name و parent_id
            $category = Category::where('name', $part)
                ->where('parent_id', $parent?->id)
                ->first();

            if (!$category) {
                $category = Category::create([
                    'name'      => $part,
                    'slug'      => $slug,
                    'parent_id' => $parent?->id,
                ]);
            }

            $parent = $category;
        }

        return $parent;
    }

    // ─────────────────────────────────────────────────────
    // ساخت slug یکتا
    // ─────────────────────────────────────────────────────
    private function generateUniqueSlug(string $name, string $table, ?int $parentId = null): string
    {
        $baseSlug = Str::slug($name);

        // اگه slug فارسی خالی شد (چون Str::slug با فارسی کار نمی‌کنه)
        if (empty($baseSlug)) {
            $baseSlug = 'item-' . Str::random(6);
        }

        $slug  = $baseSlug;
        $count = 1;

        // بررسی یکتا بودن در جدول
        while (\DB::table($table)->where('slug', $slug)->exists()) {
            $slug = $baseSlug . '-' . $count;
            $count++;
        }

        return $slug;
    }

    // ─────────────────────────────────────────────────────
    // پردازش و ذخیره تصویر
    // ─────────────────────────────────────────────────────
    private function handleImage(int $productId, string $imageUrl): void
    {
        $isLocalUrl = Str::contains($imageUrl, ['127.0.0.1', 'localhost', config('app.url')]);

        if ($isLocalUrl) {
            $parsedUrl = parse_url($imageUrl, PHP_URL_PATH);
            $localPath = ltrim(str_replace('/storage/', '', $parsedUrl), '/');

            if (!Storage::disk('public')->exists($localPath)) {
                throw new \Exception("فایل در سرور یافت نشد: " . $localPath);
            }

            ProductImage::create([
                'product_id' => $productId,
                'image'      => $localPath,
                'is_featured' => 1,
            ]);

        } else {
            $response = Http::timeout(10)->get($imageUrl);

            if (!$response->successful()) {
                throw new \Exception("دانلود تصویر ناموفق بود (کد: " . $response->status() . ")");
            }

            $filename = time() . '_' . Str::random(5) . '.jpg';
            $path     = 'products/' . $filename;

            Storage::disk('public')->put($path, $response->body());

            ProductImage::create([
                'product_id'  => $productId,
                'image'       => $path,
                'is_featured' => 1,
            ]);
        }
    }
}
