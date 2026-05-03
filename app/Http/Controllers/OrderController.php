<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{

    public function index()
    {
        $orders = Order::where('user_id', Auth::id())
            ->with(['items.product'])
            ->latest()
            ->get();

        return view('orders.index', compact('orders'));
    }

    public function create(Request $request)
    {
        $user = Auth::user();

        // بررسی آدرس قبل از نمایش فرم (فقط برای کاربران لاگین شده)
        if ($user && (!$user->address || !$user->city)) {
            return redirect()->route('profile.edit')
                ->with('warning', 'برای ثبت سفارش ابتدا آدرس خود را تکمیل کنید.');
        }

        // دریافت دسته‌بندی‌ها
        $categories = Category::with('children.children')
            ->whereNull('parent_id')
            ->get();
    
        $selectedCategory = null;
    
        // ✅ همیشه query آماده باشه
        $query = Product::with('images')->where('is_active', true);
    
        if ($request->filled('category')) {
            $selectedCategory = Category::find($request->category);
    
            if ($selectedCategory) {
                $categoryIds = $this->getAllChildIds($selectedCategory->id);
    
                \Log::debug('Selected Category: ' . $selectedCategory->name . ' (ID: ' . $selectedCategory->id . ')');
                \Log::debug('Category IDs (with children): ' . implode(', ', $categoryIds));
                \Log::debug('Products count in these categories: ' . Product::whereIn('category_id', $categoryIds)->count());
    
                $query->whereIn('category_id', $categoryIds);
            }
        }
    
        $products = $query->orderBy('name')->get();
    
        \Log::debug('Final products count: ' . $products->count());
    
        return view('orders.create', compact('categories', 'products', 'selectedCategory'));
    }
    

    private function getAllChildIds(int $categoryId): array
    {
        $ids = [$categoryId];

        $children = Category::where('parent_id', $categoryId)->pluck('id')->toArray();

        foreach ($children as $childId) {
            $ids = array_merge($ids, $this->getAllChildIds($childId));
        }

        return $ids;
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'items'                  => 'required|array|min:1',
            'items.*.product_id'     => 'required|exists:products,id',
            'items.*.quantity'       => 'required|integer|min:1',
            'notes'                  => 'nullable|string|max:1000',
        ], [
            'items.required'                  => 'لطفاً حداقل یک محصول انتخاب کنید',
            'items.*.product_id.required'     => 'محصول انتخاب نشده است',
            'items.*.product_id.exists'       => 'محصول انتخابی معتبر نیست',
            'items.*.quantity.required'       => 'تعداد محصول الزامی است',
            'items.*.quantity.min'            => 'تعداد باید حداقل ۱ باشد',
        ]);

        $user = Auth::user();

        // بررسی اطلاعات آدرس کاربر
        // بررسی اطلاعات آدرس کاربر (لایه امنیتی)
        if (!$user->address || !$user->city) {
            return redirect()->route('profile.edit')
                ->with('warning', 'برای ثبت سفارش ابتدا آدرس خود را تکمیل کنید.');
        }

        DB::beginTransaction();
        try {
            // جمع‌آوری همه product_id ها یکجا برای کاهش query
            $productIds = collect($validated['items'])->pluck('product_id')->unique();
            $productMap = Product::whereIn('id', $productIds)->get()->keyBy('id');

            // بررسی وجود همه محصولات
            foreach ($validated['items'] as $item) {
                if (!$productMap->has($item['product_id'])) {
                    throw new \Exception('محصول با ID ' . $item['product_id'] . ' یافت نشد.');
                }
            }

            // محاسبه مبلغ کل
            $totalAmount = 0;
            foreach ($validated['items'] as $item) {
                $product = $productMap->get($item['product_id']);
                $totalAmount += $product->price_single * $item['quantity'];
            }

            // ایجاد سفارش
            $order = Order::create([
                'user_id'               => $user->id,
                'order_number'          => $this->generateOrderNumber(),
                'customer_name'         => $user->name,
                'customer_phone'        => $user->mobile,
                'delivery_address'      => $user->address,
                'delivery_city'         => $user->city,
                'delivery_postal_code'  => $user->postal_code,
                'delivery_latitude'     => $user->latitude,
                'delivery_longitude'    => $user->longitude,
                'total_amount'          => $totalAmount,
                'status'                => 'pending',
                'notes'                 => $validated['notes'] ?? null,
            ]);

            // ایجاد آیتم‌های سفارش
            $orderItems = [];
            foreach ($validated['items'] as $item) {
                $product = $productMap->get($item['product_id']);

                $orderItems[] = [
                    'order_id'     => $order->id,
                    'product_id'   => $product->id,
                    'product_name' => $product->name,
                    'quantity'     => $item['quantity'],
                    'unit_price'   => $product->price_single,
                    'subtotal'     => $product->price_single * $item['quantity'],
                    'created_at'   => now(),
                    'updated_at'   => now(),
                ];
            }

            // یک insert برای همه آیتم‌ها (بهتر از loop findOrFail)
            OrderItem::insert($orderItems);

            DB::commit();

            return redirect()->route('orders.show', $order)
                ->with('success', 'سفارش شما با موفقیت ثبت شد زمان ارسال به زودی برای شما پیامک می شود.');

        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Order store error: ' . $e->getMessage());
            return back()->withErrors(['error' => 'خطا در ثبت سفارش: ' . $e->getMessage()])->withInput();
        }
    }

    private function generateOrderNumber(): string
    {
        // اطمینان از یکتا بودن شماره سفارش
        do {
            $number = 'ORD-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -6));
        } while (Order::where('order_number', $number)->exists());

        return $number;
    }

    public function show(Order $order)
    {
        // بررسی دسترسی: admin همه رو می‌بینه، کاربر فقط سفارش خودش
        if ($order->user_id !== Auth::id() && !Auth::user()->isAdmin()) {
            abort(403, 'دسترسی غیرمجاز');
        }

        $order->load(['items.product.images', 'user']);
        return view('orders.show', compact('order'));
    }
}
