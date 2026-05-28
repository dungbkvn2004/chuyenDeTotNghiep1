<?php

use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\NotificationController as AdminNotificationController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\ExportController as AdminExportController;
use App\Http\Controllers\Admin\SearchController as AdminSearchController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ProductCatalogController;
use App\Http\Controllers\WishlistController;
use App\Http\Controllers\SitemapController;
use App\Http\Controllers\ProfileController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::post('/newsletter', function (Request $request) {
    $request->validate(['email' => ['required', 'email', 'max:255']]);

    return back()->with('status', 'Cảm ơn bạn đã đăng ký. Chúng tôi sẽ gửi cảm hứng đến hộp thư của bạn.');
})->name('newsletter.subscribe');

Route::get('/', [ProductCatalogController::class, 'index'])->name('home');
Route::get('/products/{product}', [ProductCatalogController::class, 'show'])->name('products.show');

Route::get('/site_map.xml', [SitemapController::class, 'xml'])->name('sitemap.xml');
Route::get('/site_map', [SitemapController::class, 'page'])->name('sitemap.page');

Route::post('/wishlist/toggle', [WishlistController::class, 'toggle'])
    ->middleware('auth')
    ->name('wishlist.toggle');

Route::get('/dashboard', function () {
    return redirect()->route('home');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/cart', [CartController::class, 'show'])->name('cart.show');
    Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
    Route::patch('/cart/update', [CartController::class, 'update'])->name('cart.update');
    Route::delete('/cart/remove', [CartController::class, 'remove'])->name('cart.remove');

    Route::get('/checkout', [CheckoutController::class, 'create'])->name('checkout.create');
    Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');

    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}/payment', [PaymentController::class, 'show'])->name('orders.payment');
    Route::post('/orders/{order}/payment', [PaymentController::class, 'confirm'])->name('orders.payment.confirm');
    Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');

    Route::prefix('admin')->name('admin.')->middleware('admin')->group(function () {
        Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');
        Route::get('dashboard/revenue', [AdminDashboardController::class, 'revenue'])->name('dashboard.revenue');
        Route::get('notifications', [AdminNotificationController::class, 'index'])->name('notifications.index');
        Route::resource('categories', AdminCategoryController::class)->except(['show']);
        Route::patch('categories/{category}/status', [AdminCategoryController::class, 'toggleStatus'])->name('categories.status');
        Route::resource('products', AdminProductController::class)->except(['show']);
        Route::get('orders', [AdminOrderController::class, 'index'])->name('orders.index');
        Route::get('orders/{order}', [AdminOrderController::class, 'show'])->name('orders.show');
        Route::patch('orders/{order}', [AdminOrderController::class, 'update'])->name('orders.update');
        Route::get('users', [AdminUserController::class, 'index'])->name('users.index');
        Route::get('users/create', [AdminUserController::class, 'create'])->name('users.create');
        Route::post('users', [AdminUserController::class, 'store'])->name('users.store');
        Route::get('users/{user}/edit', [AdminUserController::class, 'edit'])->name('users.edit');
        Route::match(['patch', 'put'], 'users/{user}', [AdminUserController::class, 'update'])->name('users.update');
        Route::delete('users/{user}', [AdminUserController::class, 'destroy'])->name('users.destroy');

        Route::get('search', AdminSearchController::class)->name('search');

        Route::get('exports/orders', [AdminExportController::class, 'orders'])->name('exports.orders');
        Route::get('exports/categories', [AdminExportController::class, 'categories'])->name('exports.categories');
        Route::get('exports/users', [AdminExportController::class, 'users'])->name('exports.users');
    });
});

require __DIR__.'/auth.php';
