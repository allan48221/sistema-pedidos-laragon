<?php

namespace App\Services;

use App\Models\Order;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class InfinitePayService
{
    protected string $baseUrl = 'https://api.checkout.infinitepay.io';

    public function createPaymentLink(Order $order): ?string
    {
        $store = $order->store;

        if (empty($store->infinitepay_handle)) {
            Log::error('InfinitePay: handle não configurado para a loja', [
                'store_id' => $store->id
            ]);
            return null;
        }

        $items = [
            [
                'quantity' => 1,
                'price' => (int) round(($order->total - $order->delivery_fee) * 100),
                'description' => 'Pedido #' . $order->id . ' - ' . $store->name,
            ],
        ];

        if ($order->delivery_fee > 0) {
            $items[] = [
                'quantity' => 1,
                'price' => (int) round($order->delivery_fee * 100),
                'description' => 'Taxa de entrega',
            ];
        }

        $payload = [
            'handle' => $store->infinitepay_handle,
            'redirect_url' => route('public.order.track', $order->id),
            'webhook_url' => route('public.infinitepay.webhook'),
            'order_nsu' => (string) $order->id,
            'items' => $items,
        ];

        // Cliente
        $payload['customer'] = array_filter([
    'name' => $order->customer_name,
    'phone_number' => $this->formatPhoneNumber($order->customer_whatsapp),
    'email' => $this->syntheticEmail($order),
]);

$payload['address'] = array_filter([
    'cep' => $this->formatPostalCode($order->postal_code),
    'street' => $order->address,
    'neighborhood' => $order->neighborhood,
    'number' => $order->address_number,
    'complement' => $order->complement,
]);
        // Log para conferir o payload enviado
        Log::info('InfinitePay Payload', $payload);

        try {
            $response = Http::timeout(10)
                ->post($this->baseUrl . '/links', $payload);

            if ($response->successful() && isset($response->json()['url'])) {
                return $response->json()['url'];
            }

            Log::error('InfinitePay: resposta inesperada', [
                'status' => $response->status(),
                'body' => $response->body(),
            ]);

        } catch (\Throwable $e) {
            Log::error('InfinitePay: erro ao criar link', [
                'error' => $e->getMessage(),
            ]);
        }

        return null;
    }

        /** Pergunta à InfinitePay se o pagamento foi mesmo aprovado. */
    public function checkPayment(Order $order, ?string $transactionNsu, ?string $slug): ?array
    {
        $handle = $order->store->infinitepay_handle;

        if (!$handle || !$transactionNsu || !$slug) {
            return null;
        }

        try {
            $response = Http::timeout(10)->post($this->baseUrl . '/payment_check', [
                'handle' => $handle,
                'order_nsu' => (string) $order->id,
                'transaction_nsu' => $transactionNsu,
                'slug' => $slug,
            ]);

            if ($response->successful() && $response->json('paid') === true) {
                return $response->json();
            }

            Log::warning('InfinitePay: pagamento não confirmado', [
                'order_id' => $order->id,
                'status' => $response->status(),
                'body' => $response->body(),
            ]);
        } catch (\Throwable $e) {
            Log::error('InfinitePay: erro ao verificar pagamento', ['error' => $e->getMessage()]);
        }

        return null;
    }

    private function formatPhoneNumber(?string $phone): ?string
    {
        if (!$phone) return null;

        $digits = preg_replace('/\D/', '', $phone);

        if (str_starts_with($digits, '55') && strlen($digits) > 11) {
            $digits = substr($digits, 2);
        }

        if (!in_array(strlen($digits), [10, 11])) {
            return null;
        }

        return '+55' . $digits;
    }

    private function formatPostalCode(?string $postalCode): ?string
    {
        if (!$postalCode) return null;

        return preg_replace('/\D/', '', $postalCode);
    }

    private function syntheticEmail(Order $order): string
    {
        return "pedido{$order->id}@sem-email.sistemapedidos.shop";
    }
}