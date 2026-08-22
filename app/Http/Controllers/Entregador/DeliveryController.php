<?php

namespace App\Http\Controllers\Entregador;

use App\Events\OrderStatusUpdated;
use App\Http\Controllers\Controller;
use App\Models\Delivery;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DeliveryController extends Controller
{
    public function index(): View
    {
        $deliveries = Delivery::where('delivery_user_id', auth()->id())
            ->whereNull('delivered_at')
            ->with('order.items.product', 'order.items.addons.productAddon')
            ->latest()
            ->get();

        return view('entregador.index', compact('deliveries'));
    }

    public function start(Delivery $delivery): RedirectResponse
    {
        abort_if($delivery->delivery_user_id !== auth()->id(), 403);

        $delivery->update(['started_at' => now()]);

        return back();
    }

    public function updateLocation(Request $request, Delivery $delivery): JsonResponse
    {
        abort_if($delivery->delivery_user_id !== auth()->id(), 403);

        $validated = $request->validate([
            'latitude' => ['required', 'numeric'],
            'longitude' => ['required', 'numeric'],
        ]);

        $delivery->update($validated);

        event(new \App\Events\DeliveryLocationUpdated($delivery));

        return response()->json(['ok' => true]);
    }

    public function complete(Delivery $delivery): RedirectResponse
{
    abort_if($delivery->delivery_user_id !== auth()->id(), 403);

    $delivery->update(['delivered_at' => now()]);
    $delivery->order->update(['status' => 'entregue']);

    event(new OrderStatusUpdated($delivery->order->load('items.product', 'items.addons.productAddon', 'table')));

    \App\Http\Controllers\ChatController::scheduleClear($delivery->order_id, 5);

    return redirect()->route('entregador.index')->with('success', 'Entrega concluída!');
}
}