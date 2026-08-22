<?php

namespace App\Http\Controllers;

use App\Events\OrderChatMessageSent;
use App\Models\Order;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class ChatController extends Controller
{
    private function cacheKey(int $orderId): string
    {
        return "order-chat-{$orderId}";
    }

    private function getData(int $orderId): array
    {
        $data = Cache::get($this->cacheKey($orderId), ['messages' => [], 'clear_at' => null]);

        // Se já passou da hora de limpar, zera as mensagens
        if ($data['clear_at'] && now()->greaterThan($data['clear_at'])) {
            $data = ['messages' => [], 'clear_at' => null];
            Cache::forget($this->cacheKey($orderId));
        }

        return $data;
    }

    private function appendMessage(Order $order, string $sender, string $message): void
    {
        $data = $this->getData($order->id);

        $data['messages'][] = [
            'sender' => $sender,
            'message' => $message,
            'time' => now()->format('H:i'),
        ];

        Cache::put($this->cacheKey($order->id), $data, now()->addHours(6));

        event(new OrderChatMessageSent($order->id, $sender, $message));
    }

    // Marca para apagar daqui a X minutos (chamado quando o pedido é finalizado/cancelado)
    public static function scheduleClear(int $orderId, int $minutes = 5): void
    {
        $key = "order-chat-{$orderId}";
        $data = Cache::get($key, ['messages' => [], 'clear_at' => null]);
        $data['clear_at'] = now()->addMinutes($minutes);
        Cache::put($key, $data, now()->addMinutes($minutes + 60));
    }

    public function history(Order $order): JsonResponse
    {
        $data = $this->getData($order->id);

        return response()->json(['messages' => $data['messages']]);
    }

    public function sendAsCustomer(Request $request, Order $order): JsonResponse
    {
        abort_unless(in_array($order->status, ['recebido', 'em_preparo', 'pronto', 'saiu_para_entrega']), 403);

        $validated = $request->validate(['message' => ['required', 'string', 'max:500']]);

        $this->appendMessage($order, 'cliente', $validated['message']);

        return response()->json(['ok' => true]);
    }

    public function sendAsCozinha(Request $request, Order $order): JsonResponse
    {
        abort_if($order->store_id !== auth()->user()->store_id, 403);

        $validated = $request->validate(['message' => ['required', 'string', 'max:500']]);

        $this->appendMessage($order, 'cozinha', $validated['message']);

        return response()->json(['ok' => true]);
    }

    public function sendAsEntregador(Request $request, Order $order): JsonResponse
    {
        abort_unless(
            $order->delivery && $order->delivery->delivery_user_id === auth()->id(),
            403
        );

        $validated = $request->validate(['message' => ['required', 'string', 'max:500']]);

        $this->appendMessage($order, 'entregador', $validated['message']);

        return response()->json(['ok' => true]);
    }
}