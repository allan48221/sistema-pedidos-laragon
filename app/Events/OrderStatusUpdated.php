<?php

namespace App\Events;

use App\Models\Order;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class OrderStatusUpdated implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(public Order $order)
    {
    }

    public function broadcastOn(): array
    {
        return [
            new Channel('store.' . $this->order->store_id . '.orders'),
        ];
    }

    public function broadcastAs(): string
    {
        return 'order.updated';
    }

    public function broadcastWith(): array
    {
        return [
            'order' => [
                'id' => $this->order->id,
                'type' => $this->order->type,
                'status' => $this->order->status,
                'payment_status' => $this->order->payment_status,
                 'cancellation_reason' => $this->order->cancellation_reason,
                'table_name' => $this->order->table?->name,
                'customer_name' => $this->order->customer_name,
                'total' => $this->order->total,
                'items' => $this->order->items->map(fn ($item) => [
                    'quantity' => $item->quantity,
                    'product_name' => $item->product->name,
                    'notes' => $item->notes,
                    'addons' => $item->addons->map(fn ($a) => $a->productAddon->name)->toArray(),
                ]),
            ],
        ];
    }
}