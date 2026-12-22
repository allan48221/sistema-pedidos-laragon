<?php

namespace App\Listeners;

use App\Events\OrderStatusUpdated;
use App\Models\Order;
use App\Services\PrintDispatcher;
use Illuminate\Support\Facades\DB;

/**
 * Imprime automaticamente quando o pedido "esta pronto para a cozinha":
 *  - local (mesa/comanda/QR): na criacao
 *  - delivery dinheiro/credito/debito: na criacao
 *  - delivery Pix/InfinityPay: quando o pagamento for confirmado
 * Cada pedido e impresso automaticamente uma unica vez (coluna printed_at).
 */
class PrintOnOrderUpdated
{
    public function handle(OrderStatusUpdated $event): void
    {
        $order = $event->order;

        if ($order->status === 'cancelado') {
            return;
        }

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
    // Local (mesa/comanda/QR) imprime sempre na criação
    if (!in_array($order->type, ['delivery', 'pickup'], true)) {
        return true;
    }

    // Delivery e retirada com Pix/InfinityPay esperam o pagamento ser confirmado
    if (in_array($order->payment_method, ['pix', 'infinitepay'], true)) {
        return !empty($order->payment_status);
    }

    return true;
}
}
