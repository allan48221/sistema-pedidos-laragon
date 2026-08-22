<?php

use App\Http\Controllers\Admin\StoreController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Auth\RedirectController;
use App\Http\Controllers\Cozinha\OrderController as CozinhaOrderController;
use App\Http\Controllers\Entregador\DeliveryController;
use App\Http\Controllers\Lojista\CategoryController;
use App\Http\Controllers\Lojista\ProductAddonController;
use App\Http\Controllers\Lojista\ProductController;
use App\Http\Controllers\Lojista\TableController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Public\MenuController;
use App\Http\Controllers\Public\OrderController;
use App\Http\Controllers\Public\TableMenuController;
use App\Http\Controllers\Public\TableOrderController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth'])->group(function () {

    Route::get('/dashboard', RedirectController::class)->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Painel Admin
    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/', function () {
            return view('admin.dashboard');
        })->name('dashboard');

        Route::resource('stores', StoreController::class)->except(['show']);
        Route::patch('stores/{store}/toggle', [StoreController::class, 'toggleActive'])->name('stores.toggle');

        Route::resource('users', UserController::class)->except(['show']);
    });

    // Painel Lojista
    Route::middleware('role:lojista')->prefix('lojista')->name('lojista.')->group(function () {
        Route::get('/', [\App\Http\Controllers\Lojista\DashboardController::class, 'index'])->name('dashboard');

        Route::resource('categories', CategoryController::class)->except(['create', 'edit', 'show']);

        Route::resource('products', ProductController::class)->except(['show']);
        Route::patch('products/{product}/toggle', [ProductController::class, 'toggleAvailable'])->name('products.toggle');

        Route::post('products/{product}/addons', [ProductAddonController::class, 'store'])->name('products.addons.store');
        Route::delete('addons/{addon}', [ProductAddonController::class, 'destroy'])->name('addons.destroy');

        Route::resource('tables', TableController::class)->except(['create', 'edit', 'show']);
        Route::get('tables/{table}/print', [TableController::class, 'print'])->name('tables.qrcode.print');
        Route::get('reports', [\App\Http\Controllers\Lojista\ReportController::class, 'index'])->name('reports.index');
        Route::get('settings', [\App\Http\Controllers\Lojista\StoreSettingsController::class, 'edit'])->name('settings.edit');
        Route::put('settings', [\App\Http\Controllers\Lojista\StoreSettingsController::class, 'update'])->name('settings.update');
        Route::resource('team', \App\Http\Controllers\Lojista\TeamController::class)->except(['show']);
        Route::patch('settings/toggle-closed', [\App\Http\Controllers\Lojista\StoreSettingsController::class, 'toggleTemporarilyClosed'])->name('settings.toggle-closed');
    });

    // Tela da Cozinha
    Route::middleware('role:cozinha')->prefix('cozinha')->name('cozinha.')->group(function () {
        Route::get('/', [CozinhaOrderController::class, 'index'])->name('index');
        Route::patch('orders/{order}/status', [CozinhaOrderController::class, 'updateStatus'])->name('orders.status');
        Route::post('orders/{order}/payment', [CozinhaOrderController::class, 'confirmPayment'])->name('orders.payment');
        Route::post('orders/{order}/assign-delivery', [CozinhaOrderController::class, 'assignDelivery'])->name('orders.assign-delivery');
        Route::post('orders/{order}/chat', [\App\Http\Controllers\ChatController::class, 'sendAsCozinha'])->name('orders.chat');
    });

    // Tela do Entregador
    Route::middleware('role:entregador')->prefix('entregador')->name('entregador.')->group(function () {
        Route::get('/', [DeliveryController::class, 'index'])->name('index');
        Route::patch('deliveries/{delivery}/start', [DeliveryController::class, 'start'])->name('deliveries.start');
        Route::post('deliveries/{delivery}/location', [DeliveryController::class, 'updateLocation'])->name('deliveries.location');
        Route::patch('deliveries/{delivery}/complete', [DeliveryController::class, 'complete'])->name('deliveries.complete');
        Route::post('orders/{order}/chat', [\App\Http\Controllers\ChatController::class, 'sendAsEntregador'])->name('orders.chat');
    });
});

require __DIR__.'/auth.php';
Route::get('/pedido/{order}/chat/history', [\App\Http\Controllers\ChatController::class, 'history'])->name('order.chat.history');

// Pedido via mesa (QR Code)
Route::get('/{slug}/mesa/{code}', [TableMenuController::class, 'show'])->name('public.table.menu');
Route::post('/{slug}/mesa/{code}/pedido', [TableOrderController::class, 'store'])->name('public.table.order.store');
Route::get('/{slug}/mesa/{code}/enviado', [TableOrderController::class, 'sent'])->name('public.table.order.sent');

// Pedido via delivery
Route::post('/{slug}/pedido', [OrderController::class, 'store'])->name('public.order.store');
Route::get('/pedido/{order}/acompanhar', [OrderController::class, 'track'])->name('public.order.track');
Route::post('/pedido/{order}/chat', [\App\Http\Controllers\ChatController::class, 'sendAsCustomer'])->name('public.order.chat');

// Cardápio público — SEMPRE por último no arquivo
Route::get('/{slug}', [MenuController::class, 'show'])->name('public.menu');