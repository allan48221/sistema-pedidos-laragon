<?php

namespace App\Http\Controllers\Atendente;

use App\Events\OrderStatusUpdated;
use App\Http\Controllers\Controller;
use App\Models\DiningTable;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\Product;
use App\Models\Store;
use App\Services\ActivityLogger;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class WaiterOrderController extends Controller
{
    /* =====================================================================
     |  Helpers
     ===================================================================== */

    private function isComandaMode(Store $store): bool
    {
        return ($store->service_mode ?? 'mesa') === 'comanda';
    }

    // As rotas de comanda só existem quando a loja está no modo comanda
    private function ensureComandaMode(Store $store): void
    {
        abort_unless($this->isComandaMode($store), 404);
    }

    // Pedidos do salão ainda em aberto (não pagos e não cancelados)
    private function openLocalOrders(Store $store)
    {
        return $store->orders()
            ->where('type', 'local')
            ->whereNull('closed_at')
            ->where('status', '!=', 'cancelado');
    }

    private function renderMenu(Store $store, array $context): View
    {
        $categories = $store->categories()
            ->with(['products' => function ($query) {
                $query->where('available', true)->with('addons');
            }])
            ->orderBy('order')
            ->get()
            ->filter(fn ($category) => $category->products->isNotEmpty());

        $cashRegister = $store->currentCashRegister();

        return view('atendente.menu', array_merge(
            compact('store', 'categories', 'cashRegister'),
            ['backLabel' => '← Voltar'],
            $context
        ));
    }

    private function validateOrder(Request $request, bool $withMesa = false): array
    {
        $request->merge([
            'items' => json_decode($request->input('items'), true) ?? [],
        ]);

        $rules = [
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'exists:products,id'],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
            'items.*.notes' => ['nullable', 'string', 'max:255'],
            'items.*.addon_ids' => ['nullable', 'array'],
            'items.*.addon_ids.*' => ['exists:product_addons,id'],
        ];

        if ($withMesa) {
            $rules['table_number'] = ['nullable', 'string', 'max:20'];
        }

        return $request->validate($rules);
    }

    private function createOrder(Store $store, $waiter, array $validated, array $attributes): Order
    {
        $initialStatus = $store->auto_accept_local ? 'em_preparo' : 'recebido';

        $order = DB::transaction(function () use ($store, $waiter, $validated, $attributes, $initialStatus) {
            $total = 0;

            $order = $store->orders()->create(array_merge($attributes, [
                'waiter_id' => $waiter->id,
                'type' => 'local',
                'status' => $initialStatus,
                'total' => 0,
            ]));

            foreach ($validated['items'] as $item) {
                $product = Product::where('store_id', $store->id)->findOrFail($item['product_id']);

                $orderItem = $order->items()->create([
                    'product_id' => $product->id,
                    'quantity' => $item['quantity'],
                    'price' => $product->price,
                    'notes' => $item['notes'] ?? null,
                ]);

                $itemTotal = $product->price * $item['quantity'];

                foreach ($item['addon_ids'] ?? [] as $addonId) {
                    $addon = $product->addons()->findOrFail($addonId);

                    $orderItem->addons()->create([
                        'product_addon_id' => $addon->id,
                        'price' => $addon->price,
                    ]);

                    $itemTotal += $addon->price * $item['quantity'];
                }

                $total += $itemTotal;
            }

            $order->update(['total' => $total]);

            return $order;
        });

        event(new OrderStatusUpdated($order->load('items.product', 'items.addons.productAddon', 'table', 'waiter')));

        return $order;
    }

    private function tabResponse($ordersQuery): JsonResponse
    {
        $orders = $ordersQuery
            ->with(['items.product', 'items.addons.productAddon', 'waiter'])
            ->orderBy('created_at')
            ->get();

        $data = $orders->map(fn ($order) => [
            'id' => $order->id,
            'status' => $order->status,
            'date' => $order->created_at->format('d/m/Y'),
            'time' => $order->created_at->format('H:i'),
            'table_number' => $order->table_number,
            'waiter' => $order->waiter
                ? $order->waiter->name . ' (' . $order->waiter->roleLabel() . ')'
                : 'Cliente (QR Code)',
            'total' => (float) $order->total,
            'items' => $order->items->map(fn ($item) => [
                'id' => $item->id,
                'quantity' => $item->quantity,
                'name' => $item->product?->name ?? 'Produto removido',
                'notes' => $item->notes,
                'addons' => $item->addons->map(fn ($a) => $a->productAddon?->name)->filter()->values(),
                'total' => (float) (($item->price + $item->addons->sum('price')) * $item->quantity),
            ])->values(),
        ])->values();

        return response()->json([
            'orders' => $data,
            'total' => (float) $orders->sum('total'),
        ]);
    }

    // Fecha os pedidos em aberto e registra o pagamento
    private function settle(Store $store, $user, $register, $ordersQuery, string $method, array $extra): ?Payment
    {
        return DB::transaction(function () use ($store, $user, $register, $ordersQuery, $method, $extra) {
            $orders = $ordersQuery->lockForUpdate()->get();

            if ($orders->isEmpty()) {
                return null;
            }

            $payment = Payment::create(array_merge([
                'store_id' => $store->id,
                'cash_register_id' => $register->id,
                'user_id' => $user->id,
                'method' => $method,
                'amount' => $orders->sum('total'),
            ], $extra));

            Order::whereIn('id', $orders->pluck('id'))->update([
                'closed_at' => now(),
                'payment_id' => $payment->id,
            ]);

            return $payment;
        });
    }

    /* =====================================================================
     |  Tela inicial (lista de mesas / comandas)
     ===================================================================== */

    public function selectTable(): View
    {
        $store = auth()->user()->store;
        $isComanda = $this->isComandaMode($store);

        $tables = $store->tables()
            ->withSum(['orders as open_total' => fn ($q) => $q
                ->where('type', 'local')
                ->whereNull('closed_at')
                ->where('status', '!=', 'cancelado')], 'total')
            ->orderBy('name')
            ->get();

        $comandas = collect();

        if ($isComanda) {
            // Mesas cadastradas somem; só aparecem as que têm pedido aberto (cliente via QR Code)
            $tables = $tables->filter(fn ($t) => (float) $t->open_total > 0)->values();

            $comandas = $this->openLocalOrders($store)
                ->whereNotNull('comanda_number')
                ->selectRaw('comanda_number, SUM(total) as open_total')
                ->groupBy('comanda_number')
                ->get()
                ->sortBy('comanda_number', SORT_NATURAL)
                ->values();
        }

        // Lista única de cards para a tela
        $cards = collect();

        foreach ($comandas as $c) {
            $cards->push([
                'key' => 'c' . $c->comanda_number,
                'kind' => 'comanda',
                'label' => 'Comanda',
                'name' => 'Comanda ' . $c->comanda_number,
                'sub' => null,
                'open_total' => (float) $c->open_total,
                'tabUrl' => route('atendente.comanda.tab', $c->comanda_number),
                'menuUrl' => route('atendente.comanda.menu', $c->comanda_number),
                'payUrl' => route('atendente.comanda.pay', $c->comanda_number),
            ]);
        }

        foreach ($tables as $t) {
            $cards->push([
                'key' => 'm' . $t->id,
                'kind' => 'mesa',
                'label' => 'Mesa',
                'name' => $t->name,
                'sub' => $isComanda ? 'QR Code' : null,
                'open_total' => (float) $t->open_total,
                'tabUrl' => route('atendente.tab', $t),
                'menuUrl' => route('atendente.menu', $t),
                'payUrl' => route('atendente.tab.pay', $t),
            ]);
        }

        $cashRegister = $store->currentCashRegister();

        // Caixa vê a tela dividida; os outros perfis veem a tela de sempre
        $view = auth()->user()->isCaixa()
            ? 'atendente.select-table-caixa'
            : 'atendente.select-table';

        return view($view, compact('store', 'tables', 'comandas', 'cards', 'cashRegister', 'isComanda'));
    }

    /* =====================================================================
     |  Cardápio / lançamento
     ===================================================================== */

    // Mesa cadastrada
    public function menu(DiningTable $table): View
    {
        $store = auth()->user()->store;

        abort_if($table->store_id !== $store->id, 403);

        return $this->renderMenu($store, [
            'title' => $table->name,
            'isComandaCtx' => false,
            'orderUrl' => route('atendente.order.store', $table),
            'tabUrl' => route('atendente.tab', $table),
            'payUrl' => route('atendente.tab.pay', $table),
        ]);
    }

    // Comanda livre (só no modo comanda)
    public function comandaMenu(string $number): View
    {
        $store = auth()->user()->store;

        $this->ensureComandaMode($store);

        return $this->renderMenu($store, [
            'title' => 'Comanda ' . $number,
            'isComandaCtx' => true,
            'orderUrl' => route('atendente.comanda.order.store', $number),
            'tabUrl' => route('atendente.comanda.tab', $number),
            'payUrl' => route('atendente.comanda.pay', $number),
        ]);
    }

    public function store(Request $request, DiningTable $table): RedirectResponse
    {
        $store = auth()->user()->store;

        abort_if($table->store_id !== $store->id, 403);

        if (auth()->user()->isCaixa() && ! $store->currentCashRegister()) {
            return redirect()->route('caixa.index')
                ->with('error', 'Abra o caixa antes de lançar pedidos.');
        }

        $validated = $this->validateOrder($request);

        $order = $this->createOrder($store, auth()->user(), $validated, [
            'table_id' => $table->id,
        ]);

        return redirect()->route('atendente.menu', $table)
            ->with('success', "Pedido #{$order->id} enviado para a cozinha!");
    }

    public function comandaStore(Request $request, string $number): RedirectResponse
    {
        $store = auth()->user()->store;

        $this->ensureComandaMode($store);

        if (auth()->user()->isCaixa() && ! $store->currentCashRegister()) {
            return redirect()->route('caixa.index')
                ->with('error', 'Abra o caixa antes de lançar pedidos.');
        }

        $validated = $this->validateOrder($request, true);

        $mesa = isset($validated['table_number']) ? trim($validated['table_number']) : null;

        $order = $this->createOrder($store, auth()->user(), $validated, [
            'table_id' => null,
            'comanda_number' => $number,
            'table_number' => $mesa !== '' ? $mesa : null,
        ]);

        return redirect()->route('atendente.comanda.menu', $number)
            ->with('success', "Pedido #{$order->id} enviado para a cozinha!");
    }

    /* =====================================================================
     |  Consumo (JSON)
     ===================================================================== */

    public function tab(DiningTable $table): JsonResponse
    {
        abort_if($table->store_id !== auth()->user()->store_id, 403);

        return $this->tabResponse($table->openOrders());
    }

    public function comandaTab(string $number): JsonResponse
    {
        $store = auth()->user()->store;

        $this->ensureComandaMode($store);

        return $this->tabResponse(
            $this->openLocalOrders($store)->where('comanda_number', $number)
        );
    }

    /* =====================================================================
     |  Só o caixa (garantido pelas rotas)
     ===================================================================== */

    public function removeItem(OrderItem $item): RedirectResponse
    {
        $order = $item->order;

        abort_if($order->store_id !== auth()->user()->store_id, 403);
        abort_if(
            $order->type !== 'local' || $order->closed_at || $order->status === 'cancelado',
            422,
            'Este pedido não pode mais ser alterado.'
        );

        $productName = $item->product?->name ?? 'Produto';
        $quantity = $item->quantity;
        $tableName = $order->comanda_number
            ? 'Comanda ' . $order->comanda_number
            : ($order->table?->name ?? 'Mesa');

        DB::transaction(function () use ($item, $order) {
            $item->addons()->delete();
            $item->delete();

            $order->load('items.addons');

            if ($order->items->isEmpty()) {
                $order->update([
                    'total' => 0,
                    'status' => 'cancelado',
                    'cancellation_reason' => 'Todos os itens foram removidos pelo caixa',
                ]);
            } else {
                $total = $order->items->sum(
                    fn ($i) => ($i->price + $i->addons->sum('price')) * $i->quantity
                );
                $order->update(['total' => $total]);
            }
        });

        ActivityLogger::log(
            'order_item_removed',
            "Removeu {$quantity}x {$productName} do pedido #{$order->id} ({$tableName})."
        );

        event(new OrderStatusUpdated($order->fresh()->load('items.product', 'items.addons.productAddon', 'table', 'waiter')));

        return back()->with('success', 'Item removido da comanda.');
    }

    // Pagamento de mesa cadastrada
    public function pay(Request $request, DiningTable $table): RedirectResponse
    {
        $user = auth()->user();
        $store = $user->store;

        abort_if($table->store_id !== $store->id, 403);

        $validated = $request->validate([
            'method' => ['required', 'in:dinheiro,pix,debito,credito'],
        ]);

        $register = $store->currentCashRegister();

        if (! $register) {
            return redirect()->route('caixa.index')
                ->with('error', 'Abra o caixa antes de receber.');
        }

        $payment = $this->settle($store, $user, $register, $table->openOrders(), $validated['method'], [
            'table_id' => $table->id,
        ]);

        if (! $payment) {
            return back()->with('error', 'Esta mesa não tem comanda aberta.');
        }

        $label = mb_strtolower(Payment::label($validated['method']));
        $valor = number_format($payment->amount, 2, ',', '.');

        ActivityLogger::log(
            'table_paid',
            "Recebeu R$ {$valor} da {$table->name} ({$label}) e fechou a comanda."
        );

        return redirect()->route('atendente.select-table')
            ->with('success', "{$table->name} fechada: R$ {$valor} ({$label}).");
    }

    // Pagamento de comanda livre
    public function comandaPay(Request $request, string $number): RedirectResponse
    {
        $user = auth()->user();
        $store = $user->store;

        $this->ensureComandaMode($store);

        $validated = $request->validate([
            'method' => ['required', 'in:dinheiro,pix,debito,credito'],
        ]);

        $register = $store->currentCashRegister();

        if (! $register) {
            return redirect()->route('caixa.index')
                ->with('error', 'Abra o caixa antes de receber.');
        }

        $payment = $this->settle(
            $store,
            $user,
            $register,
            $this->openLocalOrders($store)->where('comanda_number', $number),
            $validated['method'],
            ['table_id' => null, 'comanda_number' => $number]
        );

        if (! $payment) {
            return back()->with('error', 'Esta comanda não tem consumo em aberto.');
        }

        $label = mb_strtolower(Payment::label($validated['method']));
        $valor = number_format($payment->amount, 2, ',', '.');

        ActivityLogger::log(
            'table_paid',
            "Recebeu R$ {$valor} da Comanda {$number} ({$label}) e fechou a comanda."
        );

        return redirect()->route('atendente.select-table')
            ->with('success', "Comanda {$number} fechada: R$ {$valor} ({$label}).");
    }
}