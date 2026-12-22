<?php

namespace App\Events;

use App\Models\Order;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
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
                'cancellation_reason' => $this->order->cancellation_reason,
                'payment_method' => $this->order->payment_method,
                'payment_status' => $this->order->payment_status,
                'payment_proof_url' => $this->order->payment_proof_url,
                'infinitepay_receipt_url' => $this->order->infinitepay_receipt_url,
                'table_name' => $this->order->table?->name,
                'comanda_number' => $this->order->comanda_number,
                'table_number' => $this->order->table_number,
                'customer_name' => $this->order->customer_name,
                'customer_whatsapp' => $this->order->customer_whatsapp,
                'address' => $this->order->address,
                'address_number' => $this->order->address_number,
                'neighborhood' => $this->order->neighborhood,
                'complement' => $this->order->complement,
                'change_for' => $this->order->change_for,
                'delivery_fee' => $this->order->delivery_fee,
                'pickup_time_min' => $this->order->pickup_time_min,
                'pickup_time_max' => $this->order->pickup_time_max,
                'total' => $this->order->total,
                'created_at' => $this->order->created_at?->format('d/m/Y H:i'),
                'created_at_iso' => $this->order->created_at?->toIso8601String(),
                'updated_at' => $this->order->updated_at?->toIso8601String(),

                'items' => $this->order->items->map(fn ($item) => [
                    'quantity' => $item->quantity,
                    'product_name' => $item->product->name,
                    'notes' => $item->notes,

                    'addons' => $item->addons
                        ->map(fn ($a) => $a->productAddon->name)
                        ->toArray(),
                ]),
            ],
        ];
    }
}