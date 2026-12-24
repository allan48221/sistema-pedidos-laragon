<?php

use App\Http\Controllers\Admin\StoreController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Auth\RedirectController;
use App\Http\Controllers\Cozinha\OrderController as CozinhaOrderController;
use App\Http\Controllers\Cozinha\PrintController;
use App\Http\Controllers\Entregador\DeliveryController;
use App\Http\Controllers\ImpressoraController;
use App\Http\Controllers\Lojista\CategoryController;
use App\Http\Controllers\Lojista\ProductAddonController;
use App\Http\Controllers\Lojista\ProductController;
use App\Http\Controllers\Lojista\TableController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Public\MenuController;
use App\Http\Controllers\Public\OrderController;
use App\Http\Controllers\Public\TableMenuController;
use App\Http\Controllers\Public\TableOrderController;
use Illuminate\Auth\Events\Login;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('landing');
});

Route::middleware(['auth', \App\Http\Middleware\EnsureStoreIsActive::class])->group(function () {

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
                Route::get('backups', [\App\Http\Controllers\Admin\BackupController::class, 'index'])->name('backups.index');
        Route::post('backups', [\App\Http\Controllers\Admin\BackupController::class, 'store'])->name('backups.store');
        Route::put('backups/config', [\App\Http\Controllers\Admin\BackupController::class, 'updateConfig'])->name('backups.config');
        Route::get('backups/{arquivo}/download', [\App\Http\Controllers\Admin\BackupController::class, 'download'])->where('arquivo', '[A-Za-z0-9._-]+')->name('backups.download');
        Route::post('backups/{arquivo}/restore', [\App\Http\Controllers\Admin\BackupController::class, 'restore'])->where('arquivo', '[A-Za-z0-9._-]+')->name('backups.restore');
        Route::delete('backups/{arquivo}', [\App\Http\Controllers\Admin\BackupController::class, 'destroy'])->where('arquivo', '[A-Za-z0-9._-]+')->name('backups.destroy');
        Route::post('backups/upload', [\App\Http\Controllers\Admin\BackupController::class, 'uploadParte'])->name('backups.upload');
        Route::patch('lojas/{store}/aviso', function (\App\Models\Store $store) {
        $store->forceFill([
        'payment_warning_started_at' => $store->diasAvisoPagamento() ? null : now(),
        ])->save();

         return back();
         })->name('stores.warning');
         });

    // Painel de impressoras (só o lojista)
    Route::middleware('role:lojista')->group(function () {
        Route::get('/impressoras', [ImpressoraController::class, 'index'])->name('impressoras.index');
        Route::post('/impressoras', [ImpressoraController::class, 'store'])->name('impressoras.store');
        Route::post('/impressoras-simples', [ImpressoraController::class, 'simple'])->name('impressoras.simples');
        Route::put('/impressoras/{printer}', [ImpressoraController::class, 'update'])->name('impressoras.update');
        Route::post('/impressoras/{printer}/toggle', [ImpressoraController::class, 'toggle'])->name('impressoras.toggle');
        Route::post('/impressoras/{printer}/testar', [ImpressoraController::class, 'test'])->name('impressoras.test');
        Route::delete('/impressoras/{printer}', [ImpressoraController::class, 'destroy'])->name('impressoras.destroy');
    });

    // Painel Lojista
    Route::middleware('role:lojista')->prefix('lojista')->name('lojista.')->group(function () {
        Route::get('logs', [\App\Http\Controllers\Lojista\ActivityLogController::class, 'index'])->name('logs.index');
        Route::get('/', [\App\Http\Controllers\Lojista\DashboardController::class, 'index'])->name('dashboard');

        Route::resource('categories', CategoryController::class)->except(['create', 'edit', 'show']);

        Route::resource('products', ProductController::class)->except(['show']);
        Route::patch('products/{product}/toggle', [ProductController::class, 'toggleAvailable'])->name('products.toggle');

        Route::post('products/{product}/addons', [ProductAddonController::class, 'store'])->name('products.addons.store');
        Route::delete('addons/{addon}', [ProductAddonController::class, 'destroy'])->name('addons.destroy');

        Route::resource('tables', TableController::class)->except(['create', 'edit', 'show']);
        Route::get('tables/{table}/print', [TableController::class, 'print'])->name('tables.qrcode.print');
        Route::get('reports', [\App\Http\Controllers\Lojista\ReportController::class, 'index'])->name('reports.index');
        Route::get('reports/export', [\App\Http\Controllers\Lojista\ReportController::class, 'export'])->name('reports.export');
        Route::get('settings', [\App\Http\Controllers\Lojista\StoreSettingsController::class, 'edit'])->name('settings.edit');
        Route::put('settings', [\App\Http\Controllers\Lojista\StoreSettingsController::class, 'update'])->name('settings.update');
        Route::resource('team', \App\Http\Controllers\Lojista\TeamController::class)
            ->except(['show'])
            ->parameters(['team' => 'user']);
        Route::patch('settings/toggle-closed', [\App\Http\Controllers\Lojista\StoreSettingsController::class, 'toggleTemporarilyClosed'])->name('settings.toggle-closed');
        Route::get('delivery-fee', [\App\Http\Controllers\Lojista\DeliveryFeeController::class, 'edit'])->name('delivery-fee.edit');
        Route::put('delivery-fee', [\App\Http\Controllers\Lojista\DeliveryFeeController::class, 'update'])->name('delivery-fee.update');
        Route::patch('settings/toggle-auto-print', [\App\Http\Controllers\Lojista\StoreSettingsController::class, 'toggleAutoPrintAll'])->name('settings.toggle-auto-print');
        Route::get('automation', [\App\Http\Controllers\Lojista\AutomationSettingsController::class, 'edit'])->name('automation.edit');
        Route::put('automation', [\App\Http\Controllers\Lojista\AutomationSettingsController::class, 'update'])->name('automation.update');
    });

    // Tela da Cozinha
    Route::middleware('role:cozinha,lojista')->prefix('cozinha')->name('cozinha.')->group(function () {
        Route::get('/', [CozinhaOrderController::class, 'index'])->name('index');
        Route::patch('orders/{order}/status', [CozinhaOrderController::class, 'updateStatus'])->name('orders.status');
        Route::post('orders/{order}/payment', [CozinhaOrderController::class, 'confirmPayment'])->name('orders.payment');
        Route::post('orders/{order}/assign-delivery', [CozinhaOrderController::class, 'assignDelivery'])->name('orders.assign-delivery');
        Route::post('orders/{order}/chat', [\App\Http\Controllers\ChatController::class, 'sendAsCozinha'])->name('orders.chat');
        Route::post('orders/bulk-delete', [CozinhaOrderController::class, 'bulkDestroy'])->name('orders.bulk-delete');

        // Impressão (Reimprimir / Testar recibo)
        Route::post('orders/{order}/print', [PrintController::class, 'reprint'])->name('orders.print');
        Route::post('impressoras/testar', [PrintController::class, 'testAll'])->name('impressoras.testar');
    });

    // Tela do Entregador
    Route::middleware('role:entregador')->prefix('entregador')->name('entregador.')->group(function () {
        Route::get('/', [DeliveryController::class, 'index'])->name('index');
        Route::patch('deliveries/{delivery}/start', [DeliveryController::class, 'start'])->name('deliveries.start');
        Route::post('deliveries/{delivery}/location', [DeliveryController::class, 'updateLocation'])->name('deliveries.location');
        Route::patch('deliveries/{delivery}/complete', [DeliveryController::class, 'complete'])->name('deliveries.complete');
        Route::post('orders/{order}/chat', [\App\Http\Controllers\ChatController::class, 'sendAsEntregador'])->name('orders.chat');
        Route::post('deliveries/bulk-delete', [DeliveryController::class, 'bulkDestroy'])->name('deliveries.bulk-delete');
    });

    // Tela do Atendente (atendente e caixa)
    Route::middleware('role:atendente,caixa')->prefix('atendente')->name('atendente.')->group(function () {
        Route::get('/', [\App\Http\Controllers\Atendente\WaiterOrderController::class, 'selectTable'])->name('select-table');

        // Mesas cadastradas
        Route::get('mesa/{table}', [\App\Http\Controllers\Atendente\WaiterOrderController::class, 'menu'])->name('menu');
        Route::post('mesa/{table}/pedido', [\App\Http\Controllers\Atendente\WaiterOrderController::class, 'store'])->name('order.store');
        Route::get('mesa/{table}/comanda', [\App\Http\Controllers\Atendente\WaiterOrderController::class, 'tab'])->name('tab');

        // Comandas livres (modo comanda)
        Route::get('comanda/{number}', [\App\Http\Controllers\Atendente\WaiterOrderController::class, 'comandaMenu'])
            ->where('number', '[A-Za-z0-9_-]{1,20}')->name('comanda.menu');
        Route::post('comanda/{number}/pedido', [\App\Http\Controllers\Atendente\WaiterOrderController::class, 'comandaStore'])
            ->where('number', '[A-Za-z0-9_-]{1,20}')->name('comanda.order.store');
        Route::get('comanda/{number}/comanda', [\App\Http\Controllers\Atendente\WaiterOrderController::class, 'comandaTab'])
            ->where('number', '[A-Za-z0-9_-]{1,20}')->name('comanda.tab');
    });

    // Ações só do caixa
    Route::middleware('role:caixa')->prefix('atendente')->name('atendente.')->group(function () {
        Route::post('mesa/{table}/pagar', [\App\Http\Controllers\Atendente\WaiterOrderController::class, 'pay'])->name('tab.pay');
        Route::post('comanda/{number}/pagar', [\App\Http\Controllers\Atendente\WaiterOrderController::class, 'comandaPay'])
            ->where('number', '[A-Za-z0-9_-]{1,20}')->name('comanda.pay');
        Route::delete('itens/{item}', [\App\Http\Controllers\Atendente\WaiterOrderController::class, 'removeItem'])->name('items.destroy');
    });

    // Abertura e fechamento de caixa
    Route::middleware('role:caixa')->prefix('caixa')->name('caixa.')->group(function () {
        Route::get('/', [\App\Http\Controllers\Caixa\CashRegisterController::class, 'index'])->name('index');
        Route::post('abrir', [\App\Http\Controllers\Caixa\CashRegisterController::class, 'open'])->name('open');
        Route::post('fechar', [\App\Http\Controllers\Caixa\CashRegisterController::class, 'close'])->name('close');
        Route::get('relatorio/{register}', [\App\Http\Controllers\Caixa\CashRegisterController::class, 'report'])->name('report');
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

Route::get('/geocode/autocomplete', [\App\Http\Controllers\Public\GeocodeController::class, 'autocomplete'])->name('public.geocode.autocomplete');
Route::get('/geocode/reverse', [\App\Http\Controllers\Public\GeocodeController::class, 'reverse'])->name('public.geocode.reverse');
Route::post('/webhook/infinitepay', [\App\Http\Controllers\Public\InfinitePayWebhookController::class, 'handle'])->name('public.infinitepay.webhook');
// Cardápio público — SEMPRE por último no arquivo
Route::get('/{slug}', [MenuController::class, 'show'])->name('public.menu');
Route::get('/pedido/{order}/situacao', function (\App\Models\Order $order) {
    return response()->json([
        'status' => $order->status,
        'aguardando' => $order->payment_method === 'infinitepay' && !$order->payment_status,
    ]);
});