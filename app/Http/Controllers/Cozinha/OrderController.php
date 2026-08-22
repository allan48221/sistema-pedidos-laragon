<?php

namespace App\Http\Controllers\Cozinha;

use App\Events\OrderStatusUpdated;
use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(): View
    {
        $store = auth()->user()->store;

        $orders = $store->orders()
            ->whereIn('status', ['recebido', 'em_preparo', 'pronto'])
            ->with('items.product', 'items.addons.productAddon', 'table')
            ->orderBy('created_at')
            ->get();

        $ordersForJs = $orders->map(fn ($order) => [
            'id' => $order->id,
            'type' => $order->type,
            'status' => $order->status,
            'payment_status' => $order->payment_status,
            'table_name' => $order->table?->name,
            'customer_name' => $order->customer_name,
            'items' => $order->items->map(fn ($item) => [
                'quantity' => $item->quantity,
                'product_name' => $item->product->name,
                'notes' => $item->notes,
                'addons' => $item->addons->map(fn ($a) => $a->productAddon->name),
            ]),
        ]);

        $entregadores = User::where('store_id', $store->id)
            ->where('role', 'entregador')
            ->get(['id', 'name']);

        return view('cozinha.index', compact('orders', 'ordersForJs', 'entregadores'));
    }

public function updateStatus(Request $request, Order $order): RedirectResponse
{
    abort_if($order->store_id !== auth()->user()->store_id, 403);

    $validated = $request->validate([
        'status' => ['required', 'in:em_preparo,pronto,cancelado'],
        'cancellation_reason' => ['required_if:status,cancelado', 'nullable', 'string', 'max:255'],
    ]);

    if ($validated['status'] === 'em_preparo' && $order->needsPaymentConfirmation()) {
        abort(422, 'Confirme o pagamento antes de iniciar o preparo.');
    }

    $order->update([
        'status' => $validated['status'],
        'cancellation_reason' => $validated['status'] === 'cancelado' ? $validated['cancellation_reason'] : null,
    ]);

    if ($validated['status'] === 'cancelado') {
        \App\Http\Controllers\ChatController::scheduleClear($order->id, 5);
    }

    event(new OrderStatusUpdated($order->load('items.product', 'items.addons.productAddon', 'table', 'delivery.deliveryUser')));

    return back();
}
    public function assignDelivery(Request $request, Order $order): RedirectResponse
    {
        abort_if($order->store_id !== auth()->user()->store_id, 403);

        $validated = $request->validate([
            'delivery_user_id' => ['required', 'exists:users,id'],
        ]);

        $entregador = User::where('id', $validated['delivery_user_id'])
            ->where('store_id', $order->store_id)
            ->where('role', 'entregador')
            ->firstOrFail();

        $order->update(['status' => 'saiu_para_entrega']);

        $order->delivery()->create([
            'delivery_user_id' => $entregador->id,
        ]);

        event(new OrderStatusUpdated($order->load('items.product', 'items.addons.productAddon', 'table', 'delivery.deliveryUser')));

        return back();
    }
    public function confirmPayment(Request $request, Order $order): RedirectResponse
{
    abort_if($order->store_id !== auth()->user()->store_id, 403);
    abort_unless($order->isDelivery(), 422, 'Confirmação de pagamento é apenas para pedidos delivery.');

    $validated = $request->validate([
        'payment_status' => ['required', 'in:confirmado,pagamento_na_entrega'],
    ]);

    $order->update(['payment_status' => $validated['payment_status']]);

    event(new OrderStatusUpdated($order->load('items.product', 'items.addons.productAddon', 'table', 'delivery.deliveryUser')));

    return back();
}
}