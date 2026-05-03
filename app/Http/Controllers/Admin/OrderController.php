<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use App\Services\SmsIrService;
use App\Services\DeliveryScheduleService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class OrderController extends Controller
{
    protected SmsIrService $smsService;
    protected DeliveryScheduleService $deliveryService;

    public function __construct(SmsIrService $smsService, DeliveryScheduleService $deliveryService)
    {
        $this->smsService = $smsService;
        $this->deliveryService = $deliveryService;
    }

    public function index(Request $request)
    {
        $query = Order::with(['items.product', 'user'])->latest();

        if ($request->status && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('order_number', 'like', "%{$search}%")
                  ->orWhereHas('user', function($q) use ($search) {
                      $q->where('name', 'like', "%{$search}%")
                        ->orWhere('mobile', 'like', "%{$search}%");
                  });
            });
        }

        $orders = $query->paginate(20);

        return view('admin.orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        $order->load(['items.product.images', 'user']);

        // محاسبه نزدیک‌ترین روز ارسال
        $city = $this->deliveryService->getCityFromOrder($order);
        $nextDelivery = $city ? $this->deliveryService->getNextDeliveryDate($city) : null;

        return view('admin.orders.show', compact('order', 'nextDelivery', 'city'));
    }

    public function create(Request $request)
    {
        $users = User::where('role', '!=', 'admin')->get();
        $products = Product::with(['images', 'category'])->get();

        $selectedUser = null;
        if ($request->has('user_id')) {
            $selectedUser = User::findOrFail($request->user_id);
        }

        return view('admin.orders.create', compact('users', 'products', 'selectedUser'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'delivery_address' => 'required|string|max:1000',
            'delivery_city' => 'required|string|max:100',
            'delivery_postal_code' => 'nullable|string|max:20',
            'delivery_latitude' => 'nullable|numeric|between:-90,90',
            'delivery_longitude' => 'nullable|numeric|between:-180,180',
            'notes' => 'nullable|string|max:2000',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1|max:1000',
            'items.*.unit_price' => 'required|numeric|min:0',
            'items.*.notes' => 'nullable|string|max:500',
        ], [
            'user_id.required' => 'انتخاب مشتری الزامی است',
            'delivery_address.required' => 'آدرس تحویل الزامی است',
            'delivery_city.required' => 'شهر الزامی است',
            'items.required' => 'حداقل یک کالا باید انتخاب شود',
            'items.*.product_id.required' => 'محصول انتخاب نشده است',
            'items.*.quantity.required' => 'تعداد الزامی است',
            'items.*.unit_price.required' => 'قیمت واحد الزامی است',
        ]);

        DB::beginTransaction();
        try {
            $orderNumber = $this->generateOrderNumber();

            $order = Order::create([
                'user_id' => $validated['user_id'],
                'order_number' => $orderNumber,
                'delivery_address' => $validated['delivery_address'],
                'delivery_city' => $validated['delivery_city'],
                'delivery_postal_code' => $validated['delivery_postal_code'] ?? null,
                'delivery_latitude' => $validated['delivery_latitude'] ?? null,
                'delivery_longitude' => $validated['delivery_longitude'] ?? null,
                'notes' => $validated['notes'] ?? null,
                'status' => 'pending',
                'total_amount' => 0,
            ]);

            $totalAmount = 0;

            foreach ($validated['items'] as $item) {
                $product = Product::findOrFail($item['product_id']);
                $subtotal = $item['quantity'] * $item['unit_price'];

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'product_brand' => $product->brand ?? null,
                    'product_type' => $product->type ?? null,
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['unit_price'],
                    'subtotal' => $subtotal,
                    'notes' => $item['notes'] ?? null,
                ]);

                $totalAmount += $subtotal;
            }

            $order->update(['total_amount' => $totalAmount]);

            DB::commit();

            return redirect()
                ->route('admin.orders.index')
                ->with('success', 'سفارش با موفقیت ثبت شد! شماره سفارش: ' . $order->order_number);

        } catch (\Exception $e) {
            DB::rollBack();

            return back()
                ->withInput()
                ->withErrors(['error' => 'خطا در ثبت سفارش: ' . $e->getMessage()]);
        }
    }

    /**
     * تغییر وضعیت سفارش + ارسال پیامک خودکار
     */
    public function updateStatus(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required|in:pending,confirmed,processing,completed,cancelled',
        ]);

        $oldStatus = $order->status;
        $newStatus = $request->status;

        $order->update(['status' => $newStatus]);

        // ===== ارسال پیامک هنگام تایید سفارش (confirmed) =====
        if ($newStatus === 'confirmed' && $oldStatus !== 'confirmed') {
            $this->sendDeliveryNotification($order);
        }

        if (session()->has('sms_error')) {
            return back()->with('success', 'وضعیت سفارش تغییر کرد اما پیامک ارسال نشد: ' . session('sms_error'));
        }

        if (session()->has('sms_info')) {
            return back()->with('success', 'وضعیت سفارش تغییر کرد. ' . session('sms_info'));
        }

        return back()->with('success', 'وضعیت سفارش با موفقیت تغییر کرد.');
    }

    /**
     * ارسال پیامک اطلاع‌رسانی زمان ارسال
     */
    protected function sendDeliveryNotification(Order $order): void
    {
        try {
            $order->load('user');

            // شماره موبایل
            $mobile = $order->user->mobile ?? null;
            if (!$mobile) {
                Log::channel('sms')->warning('No mobile for order', ['order_id' => $order->id]);
                return;
            }

            // نام مشتری
            $customerName = $order->user->name ?? 'مشتری';

            // شماره سفارش
            $orderNumber = $order->order_number;

            // پیدا کردن نزدیک‌ترین روز ارسال
            $city = $this->deliveryService->getCityFromOrder($order);
            $nextDelivery = $city ? $this->deliveryService->getNextDeliveryDate($city) : null;

            if ($nextDelivery) {
                $jalaliDate = $nextDelivery['jalali_date'] ?? null;
                if ($jalaliDate) {
                    $jalaliDate = str_replace('/', '.', $jalaliDate);
                    $deliveryDay = $nextDelivery['day_name'] . ' مورخه ' . $jalaliDate;
                } else {
                    $deliveryDay = $nextDelivery['day_name'];
                }
            } else {
                // اگر شهر در زمان‌بندی نبود، پیامک عمومی
                $deliveryDay = 'به‌زودی';
                Log::channel('sms')->info('No delivery schedule for city', [
                    'city' => $city,
                    'order_id' => $order->id,
                ]);
            }

            // ارسال پیامک
            $result = $this->smsService->sendOrderShippingNotification(
                $mobile,
                $customerName,
                $orderNumber,
                $deliveryDay
            );

            if ($result['success']) {
                session()->flash('sms_sent', true);
                session()->flash('sms_info', "پیامک به {$mobile} ارسال شد — ارسال: {$deliveryDay}");
            } else {
                session()->flash('sms_failed', true);
                session()->flash('sms_error', $result['error'] ?? 'خطای نامشخص');
            }

        } catch (\Exception $e) {
            Log::channel('sms')->error('SMS notification failed', [
                'order_id' => $order->id,
                'error' => $e->getMessage(),
            ]);
            session()->flash('sms_failed', true);
            session()->flash('sms_error', $e->getMessage());
        }
    }

    private function generateOrderNumber(): string
    {
        do {
            $orderNumber = 'ORD-' . date('Ymd') . '-' . strtoupper(Str::random(6));
        } while (Order::where('order_number', $orderNumber)->exists());

        return $orderNumber;
    }
}
