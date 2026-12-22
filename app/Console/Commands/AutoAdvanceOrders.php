<?php

namespace App\Console\Commands;

use App\Events\OrderStatusUpdated;
use App\Models\Store;
use App\Services\OrderAutomationService;
use Illuminate\Console\Command;

class AutoAdvanceOrders extends Command
{
    protected $signature = 'orders:auto-advance';

    protected $description = 'Avança automaticamente pedidos "em preparo" para "pronto", conforme configuração de cada loja';

    public function handle(): void
    {
        $stores = Store::where('auto_ready_enabled', true)->get();

        foreach ($stores as $store) {
            $this->processStore($store);
        }
    }

    private function processStore(Store $store): void
    {
        $orders = $store->orders()
            ->where('status', 'em_preparo')
            ->get();

        foreach ($orders as $order) {
            $minutes = $order->type === 'local'
                ? $store->auto_ready_minutes_local
                : $store->auto_ready_minutes_delivery;

            if (!$minutes) {
                continue;
            }

            if ($order->updated_at->diffInMinutes(now()) < $minutes) {
                continue;
            }

            $order->update(['status' => 'pronto']);

            OrderAutomationService::autoAssignIfEnabled($order->fresh());

            event(new OrderStatusUpdated(
                $order->fresh()->load('items.product', 'items.addons.productAddon', 'table', 'delivery.deliveryUser')
            ));
        }
    }
}