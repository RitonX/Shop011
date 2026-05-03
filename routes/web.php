<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

use App\Http\Controllers\Auth\OtpController;
use App\Http\Controllers\Auth\OtpLoginController;

use App\Http\Controllers\ProductController;

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Admin\SettingController as AdminSettingController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\OrderController;

use Illuminate\Http\Request;
use App\Models\Product;


// routes/web.php — موقت برای تست

Route::get('/test-api-key', function () {
    dd(config('services.smsir.api_key'));
});





/*
|--------------------------------------------------------------------------
| Public Routes (No Auth Required)
|--------------------------------------------------------------------------
*/

// نمایش صفحه Home
Route::get('/', [\App\Http\Controllers\HomeController::class, 'index'])
    ->name('home');

// Products (Public)
Route::get('/products', [ProductController::class, 'index'])
    ->name('products.index');

Route::get('/products/{product}', [ProductController::class, 'show'])
    ->name('products.show');

// Categories (Public)
Route::get('/categories/{category:slug}', [App\Http\Controllers\CategoryController::class, 'show'])->name('category.show');

// Cart (Placeholder - Public)
Route::get('/cart', function () {
    return "سبد خرید در حال پیاده‌سازی است";
})->name('cart.index');

// Orders Create (Cart page - allow guest to view cart)
Route::get('/orders/create', [OrderController::class, 'create'])->name('orders.create');

/*
|--------------------------------------------------------------------------
| Search (Public)
|--------------------------------------------------------------------------
*/

Route::get('/search', function (Request $request) {
    $q = trim($request->get('q', ''));

    // اگر کوئری خالی بود، برگرد به صفحه قبل یا خانه
    if ($q === '') {
        return redirect()->back();
    }

    $products = Product::query()
        ->where('name', 'LIKE', "%{$q}%")
        ->orWhere('description', 'LIKE', "%{$q}%")
        ->get();

    return view('search-results', compact('products', 'q'));
})->name('search');



/*
|--------------------------------------------------------------------------
| Guest Routes
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {

    Route::get('/login', function () {
        return view('auth.login');
    })->name('login');

    Route::post('/send-otp', [OtpController::class, 'send'])
        ->name('send.otp');

    Route::post('/login', [OtpLoginController::class, 'login'])
        ->name('otp.login');
});


/*
|--------------------------------------------------------------------------
| Authenticated Routes (User)
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {
    // Dashboard
    Route::get('/dashboard', [App\Http\Controllers\DashboardController::class, 'index'])->name('dashboard');

    // Profile
    Route::get('/profile', [App\Http\Controllers\ProfileController::class, 'edit'])->name('profile.edit');
    Route::get('/profile/show', [App\Http\Controllers\ProfileController::class, 'edit']); // URI alias, name removed to avoid collision with Jetstream
    Route::patch('/profile', [App\Http\Controllers\ProfileController::class, 'update'])->name('profile.update');

    // Jetstream Placeholders
    Route::get('/user/api-tokens', function () {
        return "API Tokens functionality is disabled";
    })->name('api-tokens.index');
    Route::get('/teams/create', function () {
        return "Teams functionality is disabled";
    })->name('teams.create');
    Route::get('/teams/{team}', function () {
        return "Teams functionality is disabled";
    })->name('teams.show');

    // Orders (Only store and index need auth)
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::post('/orders', [OrderController::class, 'store'])->name('orders.store');
    Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');

    Route::post('/logout', function () {

        Auth::logout();

        request()->session()->invalidate();
        request()->session()->regenerateToken();

        return redirect('/login');
    })->name('logout');
});


/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        /*
        |--------------------------------------------------------------------------
        | Dashboard
        |--------------------------------------------------------------------------
        */

        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard')
            ->middleware('admin');


        /*
        |--------------------------------------------------------------------------
        | Dashboard
        |--------------------------------------------------------------------------
        */
        Route::resource('delivery-schedules', \App\Http\Controllers\Admin\DeliveryScheduleController::class)
            ->only(['index', 'store', 'update', 'destroy']);

        Route::patch(
            'delivery-schedules/{deliverySchedule}/toggle',
            [\App\Http\Controllers\Admin\DeliveryScheduleController::class, 'toggleActive']
        )
            ->name('delivery-schedules.toggle');


        /*
        |--------------------------------------------------------------------------
        | Product Import (قبل از resource)
        |--------------------------------------------------------------------------
        */

        Route::get(
            '/products/import',
            [AdminProductController::class, 'importForm']
        )
            ->name('products.import.form')
            ->middleware('admin');

        Route::post(
            '/products/import',
            [AdminProductController::class, 'import']
        )
            ->name('products.import')
            ->middleware('admin');

        Route::get(
            '/products/template',
            [AdminProductController::class, 'downloadTemplate']
        )
            ->name('products.template')
            ->middleware('admin');



        /*
        |--------------------------------------------------------------------------
        | Products
        |--------------------------------------------------------------------------
        */

        Route::resource('products', AdminProductController::class)
            ->middleware('admin');


        /*
        |--------------------------------------------------------------------------
        | Product Images
        |--------------------------------------------------------------------------
        */

        Route::delete(
            '/products/image/{id}',
            [AdminProductController::class, 'deleteImage']
        )
            ->name('products.deleteImage')
            ->middleware('admin');

        Route::post(
            '/products/image/{id}/featured',
            [AdminProductController::class, 'setFeatured']
        )
            ->name('products.image.featured')
            ->middleware('admin');


        /*
        |--------------------------------------------------------------------------
        | Categories
        |--------------------------------------------------------------------------
        */

        Route::resource('categories', CategoryController::class)
            ->middleware('admin');

        /*
        |--------------------------------------------------------------------------
        | Users
        |--------------------------------------------------------------------------
        */
        Route::resource('users', AdminUserController::class)
            ->only(['index', 'edit', 'update', 'destroy'])
            ->middleware('admin');

        /*
        |--------------------------------------------------------------------------
        | Settings
        |--------------------------------------------------------------------------
        */
        Route::get('/settings', [AdminSettingController::class, 'index'])->name('settings.index')->middleware('admin');
        Route::patch('/settings', [AdminSettingController::class, 'update'])->name('settings.update')->middleware('admin');

        // پنل مدیر سفارشات
        Route::get('/orders',                            [App\Http\Controllers\Admin\OrderController::class, 'index'])->name('orders.index');
        Route::get('/orders/{order}',                    [App\Http\Controllers\Admin\OrderController::class, 'show'])->name('orders.show');
        Route::patch('/orders/{order}/status',           [App\Http\Controllers\Admin\OrderController::class, 'updateStatus'])->name('orders.updateStatus');
    });
