<?php

namespace App\Jobs;

use App\Models\Order;
use App\Models\Printer;
use App\Services\PrinterService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Throwable;

class PrintOrderReceipt implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;
    public int $timeout = 60;

    public function __construct(public int $orderId, public int $printerId)
    {
    }

    public function backoff(): array
    {
        return [5, 15];
    }

    public function handle(PrinterService $service): void
    {
        $printer = Printer::find($this->printerId);

        if (!$printer || !$printer->active) {
            return;
        }

        $order = Order::with(['store', 'table', 'waiter', 'items.product', 'items.addons.productAddon'])
            ->find($this->orderId);

        if (!$order) {
            return;
        }

        $items = $printer->itemsFor($order->items);

        if ($items->isEmpty()) {
            return; // nada desta impressora neste pedido
        }

        $service->printOrder($printer, $order, $items);
    }

    public function failed(Throwable $e): void
    {
        Log::error("Falha ao imprimir pedido #{$this->orderId} na impressora #{$this->printerId}: " . $e->getMessage());
    }
}
