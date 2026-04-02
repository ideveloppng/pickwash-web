<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\VendorController;
use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Models\Vendor;

/* --- PUBLIC --- */
Route::get('/', function () { return view('splash'); });
Route::get('/onboarding', function () { return view('onboarding'); })->name('onboarding');

/* --- AUTHENTICATED SYSTEM --- */
Route::middleware(['auth', 'verified'])->group(function () {

    Route::get('/dashboard', function () {
        if (Auth::user()->is_admin) return redirect()->route('admin.dashboard');
        if (Auth::user()->vendor) return redirect()->route('vendor.dashboard');
        return app(VendorController::class)->customerDashboard(request());
    })->name('dashboard');

    Route::get('/receipt/{order}', [OrderController::class, 'viewReceipt'])->name('receipt.view');
    Route::get('/notifications', [OrderController::class, 'notifications'])->name('notifications');

    /* --- CUSTOMER FLOW --- */
    Route::get('/explore', [VendorController::class, 'explore'])->name('vendor.explore');
    Route::get('/support', [OrderController::class, 'support'])->name('support');
    Route::post('/support/store', [OrderController::class, 'storeSupport'])->name('support.store');
    Route::get('/support/ticket/{ticket}', [OrderController::class, 'viewTicket'])->name('support.view');
    Route::post('/support/ticket/{ticket}/reply', [OrderController::class, 'sendReply'])->name('support.reply');
    Route::post('/support/{ticket}/resolve', [OrderController::class, 'userResolveSupport'])->name('support.resolve');
    Route::get('/my-orders', [OrderController::class, 'myOrders'])->name('customer.orders');
    Route::get('/payment/callback', [OrderController::class, 'handleGatewayCallback'])->name('payment.callback');
    Route::get('/store/{id}', [VendorController::class, 'showStore'])->name('store.details');
    Route::get('/schedule', [OrderController::class, 'showSchedule'])->name('schedule');
    Route::post('/process-order', [OrderController::class, 'processOrder'])->name('order.process');
    Route::get('/payment/{order}', [OrderController::class, 'showPayment'])->name('payment');
    Route::post('/payment/{order}/complete', [OrderController::class, 'completePayment'])->name('payment.complete');
    Route::get('/order-success/{order}', [OrderController::class, 'showSuccess'])->name('order-success');
    Route::get('/orders/{order}/track', [OrderController::class, 'trackOrder'])->name('orders.track');
    Route::get('/orders/{order}/rate', [OrderController::class, 'rateOrder'])->name('orders.rate');
    Route::post('/orders/{order}/rate', [OrderController::class, 'storeReview'])->name('orders.rate.store');

    /* --- VENDOR PORTAL --- */
    Route::prefix('vendor')->name('vendor.')->group(function () {
        Route::get('/dashboard', [VendorController::class, 'dashboard'])->name('dashboard');
        Route::get('/orders', [VendorController::class, 'orders'])->name('orders');
        Route::get('/settings', [VendorController::class, 'settings'])->name('settings');
        Route::get('/financials', [VendorController::class, 'financials'])->name('financials');
        Route::post('/orders/{order}/status', [VendorController::class, 'updateStatus'])->name('order.status');
        Route::post('/settings/update', [VendorController::class, 'updateSettings'])->name('settings.update');
        Route::post('/service/store', [VendorController::class, 'storeService'])->name('service.store');
        Route::delete('/service/{service}', [VendorController::class, 'deleteService'])->name('service.delete');
        
        // NEW: KYC Upload Route
        Route::post('/kyc/upload', [VendorController::class, 'uploadKyc'])->name('kyc.upload');
    });

    /* --- ADMIN PORTAL --- */
    Route::prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
        Route::get('/vendors', [AdminController::class, 'vendors'])->name('vendors');
        Route::get('/users', [AdminController::class, 'users'])->name('users');
        Route::get('/users/{user}', [AdminController::class, 'viewUser'])->name('users.show');
        Route::get('/promos', [AdminController::class, 'promos'])->name('promos');
        Route::get('/transactions', [AdminController::class, 'transactions'])->name('transactions');
        Route::get('/support', [AdminController::class, 'support'])->name('support');
        Route::get('/support/ticket/{ticket}', [AdminController::class, 'viewTicket'])->name('support.view');
        Route::post('/support/ticket/{ticket}/reply', [AdminController::class, 'sendReply'])->name('support.reply');
        Route::post('/support/{ticket}/handled', [AdminController::class, 'resolveSupport'])->name('support.handled');
        Route::post('/vendors/store', [AdminController::class, 'storeVendor'])->name('vendors.store');
        Route::patch('/vendors/{vendor}', [AdminController::class, 'updateVendor'])->name('vendors.update');
        Route::delete('/vendors/{vendor}', [AdminController::class, 'destroyVendor'])->name('vendors.destroy');
        Route::post('/vendors/{vendor}/status', [AdminController::class, 'toggleStatus'])->name('vendors.status');
        Route::post('/vendors/{vendor}/kyc', [AdminController::class, 'kycAction'])->name('vendors.kyc');
        Route::post('/vendors/{vendor}/commission', [AdminController::class, 'updateCommission'])->name('vendors.commission');
        Route::post('/users/{user}/status', [AdminController::class, 'toggleUserStatus'])->name('users.status');
        Route::delete('/users/{user}', [AdminController::class, 'destroyUser'])->name('users.destroy');
        Route::post('/promos', [AdminController::class, 'storePromo'])->name('promos.store');
        Route::post('/promos/{promo}/toggle', [AdminController::class, 'togglePromo'])->name('promos.toggle');
        Route::delete('/promos/{promo}', [AdminController::class, 'destroyPromo'])->name('promos.destroy');
        Route::post('/transactions/{order}/update', [AdminController::class, 'updateTransaction'])->name('transactions.update');
    });

    /* --- ACCOUNT --- */
    Route::get('/account', [ProfileController::class, 'edit'])->name('account.edit');
    Route::patch('/account', [ProfileController::class, 'update'])->name('account.update');
    Route::delete('/account', [ProfileController::class, 'destroy'])->name('account.destroy');
    Route::post('/account/addresses', [ProfileController::class, 'storeAddress'])->name('addresses.store');
    Route::delete('/account/addresses/{address}', [ProfileController::class, 'destroyAddress'])->name('addresses.destroy');
    Route::post('/account/payment', [ProfileController::class, 'storePaymentMethod'])->name('account.payment.store');
    Route::delete('/account/payment/{paymentMethod}', [ProfileController::class, 'destroyPaymentMethod'])->name('account.payment.destroy');
});

require __DIR__.'/auth.php';