<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\StockMovementController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\AuditLogController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CorbeilleController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\LoginHistoryController;
use App\Http\Controllers\MessageController;

Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::middleware(['auth'])->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Messagerie
    Route::get('messages/unread/count',              [MessageController::class, 'unreadCount'])->name('messages.unread');
    Route::delete('messages/message/{message}',      [MessageController::class, 'destroyMessage'])->name('messages.destroyMessage');
    Route::put('messages/message/{message}',         [MessageController::class, 'updateMessage'])->name('messages.updateMessage');
    Route::get('messages',                           [MessageController::class, 'index'])->name('messages.index');
    Route::get('messages/create',                    [MessageController::class, 'create'])->name('messages.create');
    Route::post('messages',                          [MessageController::class, 'store'])->name('messages.store');
    Route::get('messages/{conversation}',            [MessageController::class, 'show'])->name('messages.show');
    Route::post('messages/{conversation}/reply',     [MessageController::class, 'reply'])->name('messages.reply');
    Route::delete('messages/{conversation}',         [MessageController::class, 'destroy'])->name('messages.destroy');

    // Profile
    Route::get('profile',           [ProfileController::class, 'edit'])->name('profile.edit');
    Route::post('profile/update',   [ProfileController::class, 'update'])->name('profile.update');
    Route::post('profile/avatar',   [ProfileController::class, 'updateAvatar'])->name('profile.avatar');
    Route::post('profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');

    // Commercial
    Route::middleware(['role:admin|commercial|personnel'])->group(function () {
        Route::resource('clients', ClientController::class);
        Route::resource('orders', OrderController::class);
        Route::patch('orders/{order}/status', [OrderController::class, 'updateStatus'])->name('orders.status');
        Route::resource('invoices', InvoiceController::class);
        Route::patch('invoices/{invoice}/status', [InvoiceController::class, 'updateStatus'])->name('invoices.status');
        Route::get('invoices/{invoice}/download', [InvoiceController::class, 'download'])->name('invoices.download');
    });

    // Stock + Commercial
    Route::middleware(['role:admin|stock|commercial|personnel'])->group(function () {
        Route::resource('products', ProductController::class);
        Route::resource('categories', CategoryController::class);
        Route::resource('stock', StockMovementController::class);
    });

    // Reports
    Route::middleware(['role:admin|commercial'])->group(function () {
        Route::get('reports',                        [ReportController::class, 'index'])->name('reports.index');
        Route::get('reports/export/orders',          [ReportController::class, 'exportOrders'])->name('reports.orders');
        Route::get('reports/export/stock',           [ReportController::class, 'exportStock'])->name('reports.stock');
        Route::get('reports/export/orders-excel',    [ReportController::class, 'exportOrdersExcel'])->name('reports.orders.excel');
        Route::get('reports/export/products-excel',  [ReportController::class, 'exportProductsExcel'])->name('reports.products.excel');
        Route::get('reports/export/clients-excel',   [ReportController::class, 'exportClientsExcel'])->name('reports.clients.excel');
    });

    // Admin uniquement
    Route::middleware(['role:admin'])->group(function () {
        Route::resource('users', UserController::class);
        Route::post('users/{user}/approve', [UserController::class, 'approve'])->name('users.approve');
        Route::post('users/{user}/reject',  [UserController::class, 'reject'])->name('users.reject');

        Route::get('audit',         [AuditLogController::class, 'index'])->name('audit.index');
        Route::get('login-history', [LoginHistoryController::class, 'index'])->name('login-history.index');

        // Corbeille
        Route::get('corbeille',                        [CorbeilleController::class, 'index'])->name('corbeille.index');
        Route::post('corbeille/products/{id}/restore', [CorbeilleController::class, 'restoreProduct'])->name('corbeille.products.restore');
        Route::delete('corbeille/products/{id}/force', [CorbeilleController::class, 'forceDeleteProduct'])->name('corbeille.products.force');
        Route::post('corbeille/clients/{id}/restore',  [CorbeilleController::class, 'restoreClient'])->name('corbeille.clients.restore');
        Route::delete('corbeille/clients/{id}/force',  [CorbeilleController::class, 'forceDeleteClient'])->name('corbeille.clients.force');

        // Settings
        Route::get('settings', [SettingController::class, 'index'])->name('settings.index');
        Route::put('settings',  [SettingController::class, 'update'])->name('settings.update');
    });

});

require __DIR__.'/auth.php';