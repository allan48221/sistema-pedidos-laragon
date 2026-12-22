<?php

namespace App\Http\Controllers\Cozinha;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Printer;
use App\Services\PrintDispatcher;
use App\Services\PrinterService;
use Illuminate\Http\JsonResponse;
use Throwable;

class PrintController extends Controller
{
    /** Botao "Reimprimir" da cozinha. */
    public function reprint(Order $order): JsonResponse
    {
        abort_if($order->store_id !== auth()->user()->store_id, 403);

        $count = PrintDispatcher::dispatchOrder($order);

        return response()->json([
            'ok' => $count > 0,
            'message' => $count > 0
                ? "Pedido #{$order->id} enviado para impressao."
                : 'Nenhuma impressora ativa. Configure em Impressoras.',
        ]);
    }

    /** Botao "Testar recibo" da cozinha: teste em todas as impressoras ativas. */
    public function testAll(PrinterService $service): JsonResponse
    {
        $printers = Printer::where('store_id', auth()->user()->store_id)
            ->where('active', true)
            ->get();

        if ($printers->isEmpty()) {
            return response()->json(['ok' => false, 'message' => 'Nenhuma impressora ativa. Configure em Impressoras.']);
        }

        $errors = [];

        foreach ($printers as $printer) {
            try {
                $service->printTest($printer);
            } catch (Throwable $e) {
                $errors[] = "{$printer->name}: " . $e->getMessage();
            }
        }

        return response()->json([
            'ok' => empty($errors),
            'message' => empty($errors)
                ? 'Teste enviado para ' . $printers->count() . ' impressora(s).'
                : "Falhou:\n" . implode("\n", $errors),
        ]);
    }
}
