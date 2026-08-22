<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class OrderChatMessageSent implements ShouldBroadcastNow
{
    use Dispatchable, SerializesModels;

    public function __construct(
        public int $orderId,
        public string $sender,
        public string $message,
    ) {
    }

    public function broadcastOn(): array
    {
        return [
            new Channel('order.' . $this->orderId . '.chat'),
        ];
    }

    public function broadcastAs(): string
    {
        return 'chat.message';
    }

    public function broadcastWith(): array
    {
        return [
            'sender' => $this->sender, // 'cliente', 'cozinha' ou 'entregador'
            'message' => $this->message,
            'time' => now()->format('H:i'),
        ];
    }
}