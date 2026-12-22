<?php

namespace App\Events;

use App\Models\Order;
use Illuminate\Broadcasting\Channel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;

class OrderTrackingUpdated implements ShouldBroadcastNow
{
    use Dispatchable;

    public function __construct(public Order $order) {}

    public function broadcastOn(): Channel
    {
        return new Channel('order.' . $this->order->id . '.tracking');
    }

    public function broadcastAs(): string
    {
        return 'status.updated';
    }

    public function broadcastWith(): array
    {
        // Só o status: nenhum dado de cliente vai no aviso
        return ['status' => $this->order->status];
    }
}
