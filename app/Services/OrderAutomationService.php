<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Store;
use App\Models\User;

class OrderAutomationService
{
    /**
     * Escolhe o próximo entregador da fila (round-robin) com base
     * no último entregador atribuído pela loja.
     */
    public static function nextDeliveryUser(Store $store): ?User
    {
        $entregadores = User::where('store_id', $store->id)
            ->where('role', 'entregador')
            ->orderBy('id')
            ->get();

        if ($entregadores->isEmpty()) {
            return null;
        }

        if (!$store->last_assigned_delivery_user_id) {
            return $entregadores->first();
        }

        $currentIndex = $entregadores->search(
            fn ($u) => $u->id === $store->last_assigned_delivery_user_id
        );

        if ($currentIndex === false) {
            return $entregadores->first();
        }

        $nextIndex = ($currentIndex + 1) % $entregadores->count();

        return $entregadores[$nextIndex];
    }

    /**
     * Se a loja tiver "auto atribuir entregador" ligado, atribui automaticamente
     * o próximo entregador da fila a um pedido delivery que acabou de ficar pronto.
     */
    public static function autoAssignIfEnabled(Order $order): void
    {
        if ($order->type !== 'delivery') {
            return;
        }

        if ($order->status !== 'pronto') {
            return;
        }

        if ($order->delivery()->exists()) {
            return; // já tem entregador atribuído
        }

        $store = $order->store;

        if (!$store || !$store->auto_assign_delivery_enabled) {
            return;
        }

        $entregador = self::nextDeliveryUser($store);

        if (!$entregador) {
            return; // nenhum entregador cadastrado; segue fluxo manual
        }

        $order->delivery()->create([
            'delivery_user_id' => $entregador->id,
        ]);

        $order->update(['status' => 'saiu_para_entrega']);

        $store->update(['last_assigned_delivery_user_id' => $entregador->id]);
    }
}