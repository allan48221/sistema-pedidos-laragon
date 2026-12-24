<?php

namespace App\Listeners;

use App\Events\OrderStatusUpdated;
use App\Models\Order;
use App\Services\PrintDispatcher;
use Illuminate\Support\Facades\DB;

/**
 * Imprime automaticamente quando o pedido entra em preparo
 * (aceito pelo lojista ou pelo auto-aceitar).
 * Cada pedido e impresso automaticamente uma unica vez (coluna printed_at).
 */
class PrintOnOrderUpdated
{
    public function handle(OrderStatusUpdated $event): void
    {
        $order = $event->order;

        // Seguranca: nunca imprime automatico pedido com mais de 2 horas
        if ($order->created_at && $order->created_at->lt(now()->subHours(2))) {
            return;
        }

        if (!$this->shouldPrint($order)) {
            return;
        }

        // "Reserva" a impressao de forma atomica (evita duplicar).
        // DB::table nao mexe no updated_at (usado no alerta de pedido parado).
        $claimed = DB::table('orders')
            ->where('id', $order->id)
            ->whereNull('printed_at')
            ->update(['printed_at' => now()]);

        if (!$claimed) {
            return;
        }

        PrintDispatcher::dispatchOrder($order);
    }

    private function shouldPrint(Order $order): bool
    {
        return $order->status === 'em_preparo';
    }
}