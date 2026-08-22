<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\Store;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function store(Request $request, string $slug): RedirectResponse
    {
        $store = Store::where('slug', $slug)->where('active', true)->firstOrFail();

        abort_unless($store->hasDelivery(), 404);

if (!$store->isOpenNow()) {
    return back()->withErrors(['closed' => 'Desculpe, a loja está fechada no momento e não está aceitando pedidos.']);
}

    // Decodifica o campo "items" (enviado como JSON string pelo formulário) em array de verdade
    $request->merge([
        'items' => json_decode($request->input('items'), true) ?? [],
    ]);
        $validated = $request->validate([
            'customer_name' => ['required', 'string', 'max:255'],
            'customer_whatsapp' => ['required', 'string', 'max:20'],
            'address' => ['required', 'string', 'max:255'],
            'address_number' => ['required', 'string', 'max:20'],
            'neighborhood' => ['required', 'string', 'max:255'],
            'complement' => ['nullable', 'string', 'max:255'],
            'payment_method' => ['required', 'in:pix,dinheiro,credito,debito'],
            'change_for' => ['nullable', 'numeric', 'min:0'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'exists:products,id'],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
            'items.*.notes' => ['nullable', 'string', 'max:255'],
            'items.*.addon_ids' => ['nullable', 'array'],
            'items.*.addon_ids.*' => ['exists:product_addons,id'],
        ]);

        $order = DB::transaction(function () use ($store, $validated) {
            $total = 0;

            $order = $store->orders()->create([
                'type' => 'delivery',
                'status' => 'recebido',
                'customer_name' => $validated['customer_name'],
                'customer_whatsapp' => $validated['customer_whatsapp'],
                'address' => $validated['address'],
                'address_number' => $validated['address_number'],
                'neighborhood' => $validated['neighborhood'],
                'complement' => $validated['complement'] ?? null,
                'payment_method' => $validated['payment_method'],
                'change_for' => $validated['change_for'] ?? null,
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
event(new \App\Events\OrderStatusUpdated($order->load('items.product', 'items.addons.productAddon', 'table')));
        return redirect()->route('public.order.track', $order->id);
    }

    public function track(Order $order): View
    {
        $order->load('items.product', 'items.addons.productAddon', 'store');

        return view('public.track', compact('order'));
    }
}