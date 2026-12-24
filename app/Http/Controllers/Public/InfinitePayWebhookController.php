<?php

namespace App\Http\Controllers\Public;

use App\Events\OrderStatusUpdated;
use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Services\InfinitePayService;

class InfinitePayWebhookController extends Controller
{
    public function handle(Request $request): JsonResponse
    {
        $data = $request->all();

        Log::info('InfinitePay webhook recebido', $data);

        $orderId = $data['order_nsu'] ?? null;

        if (!$orderId) {
            return response()->json(['success' => false, 'message' => 'order_nsu ausente'], 400);
        }

        $order = Order::find($orderId);

        if (!$order) {
            return response()->json(['success' => false, 'message' => 'Pedido não encontrado'], 400);
        }

        // Webhook pode reenviar em caso de falha anterior - evita duplicar processamento
        if ($order->payment_status === 'confirmado') {
            return response()->json(['success' => true, 'message' => null]);
        }

              if ($order->payment_method !== 'infinitepay') {
            return response()->json(['success' => false, 'message' => 'Pedido não é InfinitePay'], 400);
        }

        $check = app(InfinitePayService::class)->checkPayment(
            $order,
            $data['transaction_nsu'] ?? null,
            $data['invoice_slug'] ?? null
        );

        // Precisa estar pago e com o valor do pedido (em centavos)
        if (!$check || (int) ($check['amount'] ?? 0) < (int) round($order->total * 100)) {
            return response()->json(['success' => false, 'message' => 'Pagamento não confirmado'], 400);
        }

        $order->update([
            'payment_status' => 'confirmado',
            'infinitepay_transaction_nsu' => $data['transaction_nsu'],
            'infinitepay_invoice_slug' => $data['invoice_slug'],
            'infinitepay_receipt_url' => $data['receipt_url'] ?? null,
        ]);

        $pagouComPix = ($check['capture_method'] ?? null) === 'pix';

        $autoAceitar =
            $order->store->auto_accept_pix
            || ($order->isDelivery() && $order->store->auto_accept_delivery)
            || ($order->isPickup() && $order->store->auto_accept_pickup);

                if ($autoAceitar && $order->status === 'recebido') {
            $order->update(['status' => 'em_preparo']);
        }

        event(new OrderStatusUpdated($order->fresh()->load('items.product', 'items.addons.productAddon', 'table', 'delivery.deliveryUser')));

        return response()->json(['success' => true, 'message' => null]);
    }
}