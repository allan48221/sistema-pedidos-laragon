<?php

namespace App\Http\Controllers\Public;

use App\Events\OrderStatusUpdated;
use App\Http\Controllers\Controller;
use App\Models\DiningTable;
use App\Models\Product;
use App\Models\Store;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TableOrderController extends Controller
{
    public function store(Request $request, string $slug, string $code): RedirectResponse
    {
        $store = Store::where('slug', $slug)->where('active', true)->firstOrFail();
        abort_unless($store->hasQrCode(), 404);

        if (!$store->isOpenNow()) {
            return back()->withErrors(['closed' => 'Desculpe, a loja está fechada no momento e não está aceitando pedidos.']);
        }

        $table = DiningTable::where('store_id', $store->id)->where('code', $code)->firstOrFail();

        $request->merge([
            'items' => json_decode($request->input('items'), true) ?? [],
        ]);

        $validated = $request->validate([
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'exists:products,id'],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
            'items.*.notes' => ['nullable', 'string', 'max:255'],
            'items.*.addon_ids' => ['nullable', 'array'],
            'items.*.addon_ids.*' => ['exists:product_addons,id'],
        ]);

        // Define o status inicial: pula "recebido" se a loja tiver auto-aceitar ligado para pedidos locais
        $initialStatus = $store->auto_accept_local ? 'em_preparo' : 'recebido';

        $order = DB::transaction(function () use ($store, $table, $validated, $initialStatus) {
            $total = 0;

            $order = $store->orders()->create([
                'table_id' => $table->id,
                'type' => 'local',
                'status' => $initialStatus,
                'total' => 0,
            ]);

            foreach ($validated['items'] as $item) {
                $product = Product::where('store_id', $store->id)->findOrFail($item['product_id']);

                $orderItem = $order->items()->create([
                    'product_id' => $product->id,
                    'quantity' => $item['quantity'],
                    'price' => $product->price,
                    'notes' => $item['notes'] ?? null,
                ]);

                $itemTotal = $product->price * $item['quantity'];

                foreach ($item['addon_ids'] ?? [] as $addonId) {
                    $addon = $product->addons()->findOrFail($addonId);

                    $orderItem->addons()->create([
                        'product_addon_id' => $addon->id,
                        'price' => $addon->price,
                    ]);

                    $itemTotal += $addon->price * $item['quantity'];
                }

                $total += $itemTotal;
            }

            $order->update(['total' => $total]);

            return $order;
        });

        event(new OrderStatusUpdated($order->load('items.product', 'items.addons.productAddon', 'table')));

        return redirect()->route('public.table.order.sent', ['slug' => $slug, 'code' => $code]);
    }

        public function sent(string $slug, string $code)
    {
        $store = Store::where('slug', $slug)->firstOrFail();
        $table = DiningTable::where('store_id', $store->id)->where('code', $code)->firstOrFail();

        $order = $table->orders()->latest()->first();

        return view('public.table-order-sent', compact('store', 'table', 'order'));
    }
} // <-- fecha a classe TableOrderController