<?php

namespace App\Http\Controllers\Cozinha;

use App\Events\OrderStatusUpdated;
use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\User;
use App\Services\ActivityLogger;
use App\Services\OrderAutomationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(): View
    {
        $store = auth()->user()->store;

        $orders = $store->orders()
            ->whereIn('status', ['recebido', 'em_preparo', 'pronto'])
            ->with('items.product', 'items.addons.productAddon', 'table', 'waiter')
            ->orderBy('created_at')
            ->get();

        $ordersForJs = $orders->map(fn ($order) => [
            'id' => $order->id,
            'type' => $order->type,
            'status' => $order->status,
            'payment_status' => $order->payment_status,
            'payment_method' => $order->payment_method,
            'infinitepay_receipt_url' => $order->infinitepay_receipt_url,
            'payment_proof_url' => $order->payment_proof_url,
            'table_name' => $order->table?->name,
            'comanda_number' => $order->comanda_number,
            'table_number' => $order->table_number,
            'waiter_name' => $order->waiter?->name,
            'customer_name' => $order->customer_name,
            'customer_whatsapp' => $order->customer_whatsapp,
            'address' => $order->address,
            'address_number' => $order->address_number,
            'neighborhood' => $order->neighborhood,
            'complement' => $order->complement,
            'change_for' => $order->change_for,
            'delivery_fee' => $order->delivery_fee,
            'pickup_time_min' => $order->pickup_time_min,
            'pickup_time_max' => $order->pickup_time_max,
            'total' => $order->total,
            'created_at' => $order->created_at?->format('d/m/Y H:i'),
            'created_at_iso' => $order->created_at?->toIso8601String(),
            'updated_at' => $order->updated_at?->toIso8601String(),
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

        return view('cozinha.index', compact('orders', 'ordersForJs', 'entregadores', 'store'));
    }

    public function updateStatus(Request $request, Order $order): RedirectResponse
    {
        abort_if($order->store_id !== auth()->user()->store_id, 403);

        $validated = $request->validate([
            'status' => ['required', 'in:em_preparo,pronto,entregue,cancelado'],
            'cancellation_reason' => ['required_if:status,cancelado', 'nullable', 'string', 'max:255'],
        ]);

        // "entregue" pela cozinha só vale para retirada na loja
        if ($validated['status'] === 'entregue') {
            abort_unless($order->isPickup(), 422, 'Somente pedidos de retirada podem ser finalizados pela cozinha.');
            abort_unless($order->status === 'pronto', 422, 'O pedido precisa estar pronto antes de ser entregue ao cliente.');
        }

        if ($validated['status'] === 'em_preparo' && $order->needsPaymentConfirmation()) {
            abort(422, 'Confirme o pagamento antes de iniciar o preparo.');
        }

        $order->update([
            'status' => $validated['status'],
            'cancellation_reason' => $validated['status'] === 'cancelado' ? $validated['cancellation_reason'] : null,
        ]);

        if ($validated['status'] === 'cancelado') {
            \App\Http\Controllers\ChatController::scheduleClear($order->id, 5);

            if ($order->type === 'delivery') {
                $identificacao = $order->customer_name ?? 'Cliente delivery';
            } elseif ($order->type === 'pickup') {
                $identificacao = 'Retirada - ' . ($order->customer_name ?? 'Cliente');
            } elseif ($order->comanda_number) {
                $identificacao = 'Comanda ' . $order->comanda_number;
            } else {
                $identificacao = $order->table?->name ?? 'Mesa';
            }

            ActivityLogger::log(
                'order_cancelled',
                "Cancelou o pedido #{$order->id} ({$identificacao}). Motivo: {$validated['cancellation_reason']}"
            );
        }

        if ($validated['status'] === 'entregue') {
            \App\Http\Controllers\ChatController::scheduleClear($order->id, 5);
        }

        // Atribuição automática de entregador: só faz sentido para delivery
        if ($validated['status'] === 'pronto' && $order->isDelivery()) {
            OrderAutomationService::autoAssignIfEnabled($order->fresh());
        }

        event(new OrderStatusUpdated($order->fresh()->load('items.product', 'items.addons.productAddon', 'table', 'delivery.deliveryUser')));

        return back();
    }

    public function assignDelivery(Request $request, Order $order): RedirectResponse
    {
        abort_if($order->store_id !== auth()->user()->store_id, 403);
        abort_unless($order->isDelivery(), 422, 'Só pedidos delivery podem ter entregador.');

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

        $order->store->update(['last_assigned_delivery_user_id' => $entregador->id]);

        event(new OrderStatusUpdated($order->load('items.product', 'items.addons.productAddon', 'table', 'delivery.deliveryUser')));

        return back();
    }

    public function confirmPayment(Request $request, Order $order): RedirectResponse
    {
        abort_if($order->store_id !== auth()->user()->store_id, 403);
        abort_unless(
            $order->isDelivery() || $order->isPickup(),
            422,
            'Confirmação de pagamento é apenas para pedidos delivery ou retirada.'
        );

        $validated = $request->validate([
            'payment_status' => ['required', 'in:confirmado,pagamento_na_entrega'],
        ]);

        $order->update(['payment_status' => $validated['payment_status']]);

        event(new OrderStatusUpdated($order->load('items.product', 'items.addons.productAddon', 'table', 'delivery.deliveryUser')));

        return back();
    }

    /**
     * Exclusão em massa de pedidos da tela da cozinha.
     * Exige a senha de um usuário "lojista" da loja.
     * A exclusão é "suave": o pedido some da cozinha e dos relatórios,
     * mas fica guardado para consulta em Relatórios > Pedidos excluídos.
     */
    public function bulkDestroy(Request $request): JsonResponse
    {
        $user = auth()->user();

        $validated = $request->validate([
            'password' => ['required', 'string'],
            'order_ids' => ['required', 'array', 'min:1', 'max:200'],
            'order_ids.*' => ['integer'],
        ], [
            'password.required' => 'Digite a senha do lojista.',
            'order_ids.required' => 'Selecione ao menos um pedido.',
        ]);

        // Limite de tentativas: 5 por minuto por usuário
        $key = 'bulk-delete:' . $user->id;

        if (RateLimiter::tooManyAttempts($key, 5)) {
            return response()->json(['message' => 'Muitas tentativas. Aguarde um minuto e tente de novo.'], 429);
        }

        $lojistas = User::where('store_id', $user->store_id)->where('role', 'lojista')->get();

        $senhaOk = $lojistas->contains(
            fn ($u) => Hash::check($validated['password'], $u->password)
        );

        if (!$senhaOk) {
            RateLimiter::hit($key, 60);

            return response()->json(['message' => 'Senha do lojista incorreta.'], 422);
        }

        RateLimiter::clear($key);

        // Só pedidos desta loja, ainda abertos na cozinha e sem pagamento fechado no caixa
        $orders = Order::where('store_id', $user->store_id)
            ->whereIn('id', $validated['order_ids'])
            ->whereIn('status', ['recebido', 'em_preparo', 'pronto'])
            ->whereNull('payment_id')
            ->whereNull('closed_at')
            ->get();

        $deletedIds = [];

        try {
            DB::transaction(function () use ($orders, $user, &$deletedIds) {
                foreach ($orders as $order) {
                    $order->forceFill(['deleted_by' => $user->id])->save();
                    $order->delete();

                    $deletedIds[] = $order->id;
                }
            });
        } catch (\Throwable $e) {
            Log::error('Falha na exclusao em massa de pedidos: ' . $e->getMessage());

            return response()->json([
                'message' => 'Não foi possível excluir os pedidos. Tente novamente.',
            ], 500);
        }

        if (!empty($deletedIds)) {
            ActivityLogger::log(
                'orders_bulk_deleted',
                'Excluiu ' . count($deletedIds) . ' pedido(s) em massa: #' . implode(', #', $deletedIds)
            );
        }

        $skipped = count($validated['order_ids']) - count($deletedIds);

        return response()->json([
            'deleted' => $deletedIds,
            'skipped' => $skipped,
            'message' => $skipped > 0
                ? "{$skipped} pedido(s) não puderam ser excluídos (já pagos no caixa ou fora da cozinha)."
                : 'Pedidos excluídos.',
        ]);
    }
}