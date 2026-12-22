<?php

namespace App\Http\Controllers\Entregador;

use App\Events\OrderStatusUpdated;
use App\Http\Controllers\Controller;
use App\Models\Delivery;
use App\Services\ActivityLogger;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class DeliveryController extends Controller
{
    public function index(): View
    {
        $deliveries = Delivery::where('delivery_user_id', auth()->id())
            ->whereNull('delivered_at')
            ->with('order.items.product', 'order.items.addons.productAddon')
            ->oldest()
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

    /**
     * Exclui em massa entregas selecionadas pelo próprio entregador.
     * Exige motivo e a senha de acesso do entregador logado, e registra
     * a ação no log de atividades do sistema.
     */
    public function bulkDestroy(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'delivery_ids' => ['required', 'array', 'min:1'],
            'delivery_ids.*' => ['integer', 'exists:deliveries,id'],
            'reason' => ['required', 'string', 'max:255'],
            'password' => ['required', 'string'],
        ]);

        // Nunca guardamos a senha em "old input" por segurança
        if (!Hash::check($validated['password'], auth()->user()->password)) {
            return back()
                ->withErrors(['password' => 'Senha incorreta. Tente novamente.'])
                ->withInput($request->except('password'));
        }

        $deliveries = Delivery::whereIn('id', $validated['delivery_ids'])
            ->where('delivery_user_id', auth()->id())
            ->whereNull('delivered_at')
            ->with('order')
            ->get();

        abort_if($deliveries->isEmpty(), 404);

        $resumo = $deliveries->map(function (Delivery $delivery) {
            return "#{$delivery->order_id} ({$delivery->order->customer_name})";
        })->implode(', ');

        $quantidade = $deliveries->count();

        foreach ($deliveries as $delivery) {
            $order = $delivery->order;

            // Devolve o pedido para "pronto" para que a cozinha possa
            // reatribuir a outro entregador (ajuste aqui se preferir outro status).
            $order->update(['status' => 'pronto']);
            $delivery->delete();

            event(new OrderStatusUpdated($order->fresh()->load('items.product', 'items.addons.productAddon', 'table')));
        }

        ActivityLogger::log(
            'delivery_bulk_deleted',
            "Excluiu {$quantidade} entrega(s) da fila. Motivo: {$validated['reason']}. Pedidos: {$resumo}."
        );

        return redirect()->route('entregador.index')
            ->with('success', "{$quantidade} entrega(s) removida(s) da sua fila.");
    }
}