<?php

namespace App\Http\Controllers\Caixa;

use App\Http\Controllers\Controller;
use App\Models\CashRegister;
use App\Models\Order;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CashRegisterController extends Controller
{
    public function index(): View
    {
        $store = auth()->user()->store;
        $register = $store->currentCashRegister();

        $summary = null;
        $openTabs = 0;

        if ($register) {
            $byMethod = $register->payments()
                ->selectRaw('method, SUM(amount) as total')
                ->groupBy('method')
                ->pluck('total', 'method');

            $cash = (float) ($byMethod['dinheiro'] ?? 0);

            $summary = [
                'by_method' => $byMethod,
                'cash' => $cash,
                'expected' => (float) $register->opening_amount + $cash,
                'total' => (float) $byMethod->sum(),
            ];

            $openTabs = $store->orders()
                ->where('type', 'local')
                ->whereNull('closed_at')
                ->where('status', '!=', 'cancelado')
                ->distinct('table_id')
                ->count('table_id');
        }

        $history = $store->cashRegisters()
            ->whereNotNull('closed_at')
            ->with('opener', 'closer')
            ->latest('closed_at')
            ->limit(10)
            ->get();

        return view('caixa.index', compact('store', 'register', 'summary', 'openTabs', 'history'));
    }

    public function open(Request $request): RedirectResponse
    {
        $user = auth()->user();
        $store = $user->store;

        if ($store->currentCashRegister()) {
            return back()->with('error', 'Já existe um caixa aberto.');
        }

        $validated = $request->validate([
            'opening_amount' => ['required', 'numeric', 'min:0'],
        ]);

        $store->cashRegisters()->create([
            'opened_by' => $user->id,
            'opening_amount' => $validated['opening_amount'],
            'opened_at' => now(),
        ]);

        $valor = number_format($validated['opening_amount'], 2, ',', '.');
        ActivityLogger::log('cash_opened', "Abriu o caixa com R$ {$valor}.");

        // Depois de abrir o caixa, vai direto para as mesas
        return redirect()->route('atendente.select-table')
            ->with('success', 'Caixa aberto! Escolha uma mesa.');
    }

    public function close(Request $request): RedirectResponse
    {
        $user = auth()->user();
        $store = $user->store;

        $register = $store->currentCashRegister();

        if (! $register) {
            return back()->with('error', 'Não há caixa aberto.');
        }

        $validated = $request->validate([
            'closing_amount' => ['required', 'numeric', 'min:0'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $expected = (float) $register->opening_amount + $register->cashReceived();
        $counted = (float) $validated['closing_amount'];
        $difference = $counted - $expected;

        $register->update([
            'closed_by' => $user->id,
            'expected_amount' => $expected,
            'closing_amount' => $counted,
            'difference' => $difference,
            'notes' => $validated['notes'] ?? null,
            'closed_at' => now(),
        ]);

        ActivityLogger::log(
            'cash_closed',
            sprintf(
                'Fechou o caixa. Esperado R$ %s, contado R$ %s, diferença R$ %s.',
                number_format($expected, 2, ',', '.'),
                number_format($counted, 2, ',', '.'),
                number_format($difference, 2, ',', '.')
            )
        );

        // Abre o relatório já com a janela de impressão
        return redirect()->route('caixa.report', ['register' => $register->id, 'print' => 1])
            ->with('success', 'Caixa fechado!');
    }

    // Relatório do turno (serve para caixa fechado e para resumo parcial)
    public function report(CashRegister $register): View
    {
        $store = auth()->user()->store;

        abort_if($register->store_id !== $store->id, 403);

        $register->load('opener', 'closer');

        $payments = $register->payments()
            ->with(['table', 'user'])
            ->orderBy('created_at')
            ->get();

        $byMethod = $payments->groupBy('method')->map(fn ($group) => [
            'count' => $group->count(),
            'total' => (float) $group->sum('amount'),
        ]);

        $totalSold = (float) $payments->sum('amount');
        $cashReceived = (float) ($byMethod['dinheiro']['total'] ?? 0);

        $expected = $register->closed_at
            ? (float) $register->expected_amount
            : (float) $register->opening_amount + $cashReceived;

        // Produtos vendidos nas comandas recebidas neste turno (já com adicionais)
        $orders = Order::whereIn('payment_id', $payments->pluck('id'))
            ->with('items.product', 'items.addons')
            ->get();

        $products = [];

        foreach ($orders as $order) {
            foreach ($order->items as $item) {
                $name = $item->product?->name ?? 'Produto removido';
                $line = ($item->price + $item->addons->sum('price')) * $item->quantity;

                $products[$name]['qty'] = ($products[$name]['qty'] ?? 0) + $item->quantity;
                $products[$name]['total'] = ($products[$name]['total'] ?? 0) + $line;
            }
        }

        uasort($products, fn ($a, $b) => $b['qty'] <=> $a['qty']);

        return view('caixa.report', compact(
            'store', 'register', 'payments', 'byMethod', 'totalSold',
            'cashReceived', 'expected', 'products'
        ));
    }
}