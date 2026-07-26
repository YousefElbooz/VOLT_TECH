<?php

use App\Http\Controllers\LandingPageController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ShopController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\TrackOrderController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\Staff\ModeratorController;
use App\Http\Controllers\Staff\StockController;
use App\Http\Controllers\Staff\BoxingController;
use App\Http\Controllers\Staff\DeliveryController;
use App\Http\Controllers\CancellationController;
use App\Http\Controllers\ComplaintController;
use App\Http\Controllers\NotificationController;
use App\Http\Middleware\StaffMiddleware;
use Illuminate\Support\Facades\Route;

Route::get('/', [LandingPageController::class, 'index']);

// Auth Routes
Route::get('/login', function () { return view('login'); })->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/register', [AuthController::class, 'register'])->name('register');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::post('/forgot-password', [AuthController::class, 'forgotPassword'])->name('password.email');

// Auth Protected User Profile & Review Routes
Route::middleware(['auth'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile');
    Route::post('/profile/update', [ProfileController::class, 'updateInfo'])->name('profile.update');
    Route::post('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');

    // Product Reviews
    Route::post('/products/{productId}/reviews', [ReviewController::class, 'store'])->name('reviews.store');
    Route::post('/reviews/{id}/update', [ReviewController::class, 'update'])->name('reviews.update');
    Route::post('/reviews/{id}/delete', [ReviewController::class, 'destroy'])->name('reviews.delete');

    // Notifications
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/{id}/read', [NotificationController::class, 'markAsRead'])->name('notifications.read');
    Route::post('/notifications/read-all', [NotificationController::class, 'markAllRead'])->name('notifications.read-all');

    // Customer Cancellations
    Route::post('/orders/{id}/cancel', [CancellationController::class, 'requestCancellation'])->name('cancellations.request');
    Route::get('/cancellations/{id}/negotiation', [CancellationController::class, 'viewNegotiation'])->name('cancellations.negotiation');
    Route::post('/cancellations/{id}/accept-refund', [CancellationController::class, 'acceptRefund'])->name('cancellations.accept-refund');

    // Customer Complaints
    Route::get('/complaints', [ComplaintController::class, 'customerIndex'])->name('complaints.index');
    Route::post('/complaints', [ComplaintController::class, 'store'])->name('complaints.store');
});

// Shop Routes
Route::get('/shop', [ShopController::class, 'index'])->name('shop');
Route::get('/product/{slug}', [ShopController::class, 'show'])->name('product.show');

// Cart Routes
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/add/{id}', [CartController::class, 'add'])->name('cart.add');
Route::post('/cart/update/{id}', [CartController::class, 'update'])->name('cart.update');
Route::post('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');

// Checkout Routes
Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
Route::get('/checkout/payment', [CheckoutController::class, 'payment'])->name('checkout.payment');
Route::post('/checkout/process', [CheckoutController::class, 'process'])->name('checkout.process');

// Track Order Routes
Route::get('/track-order', [TrackOrderController::class, 'index'])->name('track.order');

// Staff & Admin Routes
Route::middleware(['staff'])->group(function () {
    // Super Admin Routes (Customers, Activity Log, System Overview)
    Route::middleware(['role:super_admin'])->group(function () {
        Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
        Route::get('/admin/customers', [AdminController::class, 'customers'])->name('admin.customers');
        Route::get('/admin/activity-log', [AdminController::class, 'activityLog'])->name('admin.activity');
        Route::get('/admin/activity-log/export', [AdminController::class, 'exportActivityCsv'])->name('admin.activity.export');
        
        // General orders view for Super Admin
        Route::get('/admin/orders', [AdminController::class, 'orders'])->name('admin.orders');

        // Super Admin Cancellation/Complaint Management
        Route::get('/admin/cancellations', [CancellationController::class, 'adminIndex'])->name('admin.cancellations');
        Route::post('/admin/cancellations/{id}/approve', [CancellationController::class, 'adminApprove'])->name('admin.cancellations.approve');
        Route::post('/admin/cancellations/{id}/reject', [CancellationController::class, 'adminReject'])->name('admin.cancellations.reject');
        Route::post('/admin/orders/{id}/initiate-cancel', [CancellationController::class, 'adminInitiateCancel'])->name('admin.orders.initiate-cancel');

        Route::get('/admin/complaints', [ComplaintController::class, 'adminIndex'])->name('admin.complaints');
        Route::post('/admin/complaints/{id}/resolve', [ComplaintController::class, 'resolve'])->name('admin.complaints.resolve');
    });

    // Moderator / Head Moderator Routes
    Route::middleware(['role:super_admin|moderator|head_moderator'])->group(function () {
        Route::get('/staff/moderator', [ModeratorController::class, 'dashboard'])->name('staff.moderator.dashboard');
        Route::get('/staff/moderator/products', [ModeratorController::class, 'products'])->name('staff.moderator.products');
        Route::post('/staff/moderator/products/store', [ModeratorController::class, 'storeProduct'])->name('staff.moderator.products.store');
        Route::post('/staff/moderator/products/update/{id}', [ModeratorController::class, 'updateProduct'])->name('staff.moderator.products.update');
        Route::post('/staff/moderator/products/delete/{id}', [ModeratorController::class, 'deleteProduct'])->name('staff.moderator.products.delete');
        Route::post('/staff/moderator/products/toggle-status/{id}', [ModeratorController::class, 'toggleProductStatus'])->name('staff.moderator.products.toggle-status');
        
        Route::get('/staff/moderator/reviews', [ModeratorController::class, 'reviews'])->name('staff.moderator.reviews');
        Route::get('/staff/moderator/vault', [ModeratorController::class, 'vault'])->name('staff.moderator.vault');
        Route::post('/staff/moderator/vault/replace-asset/{id}', [ModeratorController::class, 'replaceAsset'])->name('staff.moderator.vault.replace-asset');
    });

    // Stock Manager Routes
    Route::middleware(['role:super_admin|stock_manager'])->group(function () {
        Route::get('/staff/stock', [StockController::class, 'dashboard'])->name('staff.stock.dashboard');
        Route::post('/staff/stock/update/{id}', [StockController::class, 'updateStock'])->name('staff.stock.update');
    });

    // Boxing Routes
    Route::middleware(['role:super_admin|boxing'])->group(function () {
        Route::get('/staff/boxing', [BoxingController::class, 'dashboard'])->name('staff.boxing.dashboard');
        Route::post('/staff/boxing/package/{id}', [BoxingController::class, 'packageOrder'])->name('staff.boxing.package');
        Route::post('/staff/boxing/transit/{id}', [BoxingController::class, 'transitOrder'])->name('staff.boxing.transit');
    });

    // Delivery / Head Delivery Routes
    Route::middleware(['role:super_admin|delivery|head_delivery'])->group(function () {
        Route::get('/staff/delivery', [DeliveryController::class, 'dashboard'])->name('staff.delivery.dashboard');
        Route::post('/staff/delivery/mark-delivered/{id}', [DeliveryController::class, 'markDelivered'])->name('staff.delivery.mark-delivered');
    });
});