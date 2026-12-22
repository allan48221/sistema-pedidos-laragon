<?php

namespace App\Services;

use App\Jobs\PrintOrderReceipt;
use App\Models\Order;
use App\Models\Printer;

class PrintDispatcher
{
    /** Enfileira a impressao do pedido em todas as impressoras ativas da loja. */
    public static function dispatchOrder(Order $order): int
    {
        $printers = Printer::where('store_id', $order->store_id)
            ->where('active', true)
            ->get();

        foreach ($printers as $printer) {
            PrintOrderReceipt::dispatch($order->id, $printer->id);
        }

        return $printers->count();
    }
}
