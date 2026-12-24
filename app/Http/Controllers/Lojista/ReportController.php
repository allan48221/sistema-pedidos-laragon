<?php

namespace App\Http\Controllers\Lojista;

use App\Http\Controllers\Controller;
use App\Models\Delivery;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        $store = auth()->user()->store;

        $period = $request->input('period', 'today');

        [$start, $end] = $this->resolvePeriod($period, $request);

        // Atendentes e caixas desta loja (para o filtro e o relatorio)
        $waiterOptions = $this->waiterOptions($store->id);
        $waiter = $this->resolveWaiter($request, $waiterOptions);

        // Todos os pedidos do periodo (sem filtro de atendente) -> usado na tabela por atendente
        $allOrdersInPeriod = $store->orders()->whereBetween('created_at', [$start, $end]);

        // Pedidos do periodo, respeitando o filtro de atendente -> usado no resto da tela
        $ordersInPeriod = $this->applyWaiterFilter(clone $allOrdersInPeriod, $waiter);

        // Pedido "finalizado": delivery/retirada entregue, ou mesa com status pronto
        // (pedidos de mesa nunca chegam a "entregue" — eles terminam em "pronto").
        $finalizedQuery = function ($query) {
            $query->where('status', 'entregue')
                ->orWhere(function ($q) {
                    $q->where('type', 'local')->where('status', 'pronto');
                });
        };

        $stats = [
            'total_orders' => (clone $ordersInPeriod)->count(),
            'delivered' => (clone $ordersInPeriod)->where($finalizedQuery)->count(),
            'cancelled' => (clone $ordersInPeriod)->where('status', 'cancelado')->count(),
            'revenue' => (clone $ordersInPeriod)->whereNotIn('status', ['cancelado'])->sum('total'),
        ];

        $stats['cancellation_rate'] = $stats['total_orders'] > 0
            ? round(($stats['cancelled'] / $stats['total_orders']) * 100, 1)
            : 0;
$validOrders = $stats['total_orders'] - $stats['cancelled'];

$stats['average_ticket'] = $validOrders > 0
    ? $stats['revenue'] / $validOrders
    : 0;

        // Separação por tipo (delivery, retirada e mesa)
        $typeSummary = fn (string $type) => [
            'orders' => (clone $ordersInPeriod)->where('type', $type)->count(),
            'revenue' => (float) (clone $ordersInPeriod)
                ->where('type', $type)
                ->whereNotIn('status', ['cancelado'])
                ->sum('total'),
        ];

        $byType = [
            'delivery' => $typeSummary('delivery'),
            'pickup' => $typeSummary('pickup'),
            'local' => $typeSummary('local'),
        ];

        // Vendas por atendente / caixa (sempre mostra todos, para comparar)
        $byWaiter = $this->buildWaiterReport($allOrdersInPeriod);

                 $byPayment = (clone $ordersInPeriod)
            ->where('status', '!=', 'cancelado')
            ->selectRaw('payment_method, COUNT(*) as orders, SUM(total) as revenue')
            ->groupBy('payment_method')
            ->orderByDesc('revenue')
            ->get();

        // Entregas por entregador (sempre mostra todos)
        $byCourier = $this->buildCourierReport($store->id, $start, $end);

        $courierTotals = [
            'deliveries' => (int) $byCourier->sum('deliveries'),
            'total' => (float) $byCourier->sum('total'),
            'fees' => (float) $byCourier->sum('fees'),
            'charged' => (int) $byCourier->sum('charged'),
        ];

        $topProducts = $store->products()
            ->withCount(['orderItems as total_sold' => function ($query) use ($start, $end, $waiter) {
                $query->select(DB::raw('coalesce(sum(order_items.quantity), 0)'))
                    ->join('orders', 'orders.id', '=', 'order_items.order_id')
                    ->whereBetween('orders.created_at', [$start, $end])
                    ->whereNotIn('orders.status', ['cancelado']);

                if ($waiter === 'none') {
                    $query->whereNull('orders.waiter_id');
                } elseif ($waiter) {
                    $query->where('orders.waiter_id', (int) $waiter);
                }
            }])
            ->orderByDesc('total_sold')
            ->limit(10)
            ->get();

        // Vendas por dia, para o gráfico
        $dailySales = (clone $ordersInPeriod)
            ->selectRaw('DATE(created_at) as date')
            ->selectRaw("SUM(CASE WHEN status != 'cancelado' THEN total ELSE 0 END) as revenue")
            ->selectRaw('COUNT(*) as orders')
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        $ordersList = (clone $ordersInPeriod)
            ->with(['items', 'table', 'waiter'])
            ->latest()
            ->paginate(20);

        return view('lojista.reports.index', compact(
            'store', 'period', 'start', 'end', 'stats', 'byType', 'byWaiter',
            'byCourier', 'byPayment', 'courierTotals',
            'waiterOptions', 'waiter', 'topProducts', 'dailySales', 'ordersList'
        ));
    }

    public function export(Request $request): \Symfony\Component\HttpFoundation\StreamedResponse
    {
        $store = auth()->user()->store;

        $period = $request->input('period', 'today');

        [$start, $end] = $this->resolvePeriod($period, $request);

        $waiter = $this->resolveWaiter($request, $this->waiterOptions($store->id));

        $orders = $this->applyWaiterFilter(
            $store->orders()->whereBetween('created_at', [$start, $end]),
            $waiter
        )
            ->with(['table', 'waiter'])
            ->latest()
            ->get();

        $filename = 'pedidos_' . $start->format('Y-m-d') . '_a_' . $end->format('Y-m-d') . '.csv';

        $callback = function () use ($orders) {
            $handle = fopen('php://output', 'w');

            // BOM para acentuação abrir certo no Excel
            fwrite($handle, "\xEF\xBB\xBF");

            fputcsv($handle, ['Pedido', 'Data', 'Tipo', 'Mesa', 'Atendente', 'Status', 'Taxa de entrega', 'Total'], ';');

            foreach ($orders as $order) {
                $tipo = match ($order->type) {
                    'delivery' => 'Delivery',
                    'pickup' => 'Retirada',
                    default => 'Mesa',
                };

                fputcsv($handle, [
                    $order->id,
                    $order->created_at->format('d/m/Y H:i'),
                    $tipo,
                    $order->table?->name ?? '-',
                    $order->waiter?->name ?? '-',
                    ucfirst(str_replace('_', ' ', $order->status)),
                    number_format((float) $order->delivery_fee, 2, ',', '.'),
                    number_format($order->total, 2, ',', '.'),
                ], ';');
            }

            fclose($handle);
        };

        return response()->stream($callback, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
        ]);
    }

    /**
     * Atendentes e caixas da loja.
     */
    private function waiterOptions(int $storeId)
    {
        return User::where('store_id', $storeId)
            ->whereIn('role', ['atendente', 'caixa'])
            ->orderBy('name')
            ->get();
    }

    /**
     * Le o filtro "waiter" da URL. Retorna null (todos), 'none' (sem atendente)
     * ou o id (string) de um atendente/caixa DESTA loja.
     */
    private function resolveWaiter(Request $request, $waiterOptions): ?string
    {
        $waiter = $request->input('waiter');

        if ($waiter === 'none') {
            return 'none';
        }

        if ($waiter !== null && $waiterOptions->contains('id', (int) $waiter)) {
            return (string) (int) $waiter;
        }

        return null;
    }

    private function applyWaiterFilter($query, ?string $waiter)
    {
        if ($waiter === 'none') {
            return $query->whereNull('waiter_id');
        }

        if ($waiter) {
            return $query->where('waiter_id', (int) $waiter);
        }

        return $query;
    }

    /**
     * Resumo por atendente/caixa no periodo.
     * Pedidos sem waiter_id (delivery, retirada e QR Code) aparecem como "Cliente (site / QR Code)".
     */
    private function buildWaiterReport($ordersQuery)
    {
        $rows = (clone $ordersQuery)
            ->selectRaw('waiter_id')
            ->selectRaw('COUNT(*) as orders')
            ->selectRaw("SUM(CASE WHEN status = 'cancelado' THEN 1 ELSE 0 END) as cancelled")
            ->selectRaw("SUM(CASE WHEN status != 'cancelado' THEN 1 ELSE 0 END) as valid_orders")
            ->selectRaw("SUM(CASE WHEN status != 'cancelado' THEN total ELSE 0 END) as revenue")
            ->groupBy('waiter_id')
            ->orderByDesc('revenue')
            ->get();

        $users = User::whereIn('id', $rows->pluck('waiter_id')->filter()->all())
            ->get()
            ->keyBy('id');

        return $rows->map(function ($row) use ($users) {
            $user = $users->get($row->waiter_id);
            $validOrders = (int) $row->valid_orders;
            $revenue = (float) $row->revenue;

            return (object) [
                'id' => $row->waiter_id,
                'name' => $user?->name ?? ($row->waiter_id ? 'Usuário removido' : 'Cliente (site / QR Code)'),
                'role' => $user?->roleLabel(),
                'orders' => (int) $row->orders,
                'cancelled' => (int) $row->cancelled,
                'revenue' => $revenue,
                'average_ticket' => $validOrders > 0 ? $revenue / $validOrders : 0,
            ];
        });
    }

    /**
     * Entregas concluídas por entregador no período (pela data da entrega).
     * Ordenado de quem fez mais entregas para quem fez menos.
     *
     *  - deliveries: quantidade de entregas concluídas
     *  - total:      valor dos pedidos entregues (já inclui a taxa)
     *  - fees:       soma das taxas de entrega cobradas
     *  - charged:    quantas entregas tiveram taxa cobrada
     *  - collected:  valor cobrado na hora da entrega (pagamento na entrega)
     */
    private function buildCourierReport(int $storeId, $start, $end)
    {
        $rows = Delivery::query()
            ->join('orders', 'orders.id', '=', 'deliveries.order_id')
            ->where('orders.store_id', $storeId)
            ->whereNull('orders.deleted_at')
            ->where('orders.status', '!=', 'cancelado')
            ->whereNotNull('deliveries.delivered_at')
            ->whereBetween('orders.created_at', [$start, $end])
            ->selectRaw('deliveries.delivery_user_id')
            ->selectRaw('COUNT(*) as deliveries')
            ->selectRaw('COALESCE(SUM(orders.total), 0) as total')
            ->selectRaw('COALESCE(SUM(orders.delivery_fee), 0) as fees')
            ->selectRaw('SUM(CASE WHEN orders.delivery_fee > 0 THEN 1 ELSE 0 END) as charged')
            ->selectRaw("COALESCE(SUM(CASE WHEN orders.payment_status = 'pagamento_na_entrega' THEN orders.total ELSE 0 END), 0) as collected")
            ->groupBy('deliveries.delivery_user_id')
            ->orderByDesc('deliveries')
            ->orderByDesc('total')
            ->get();

        $users = User::whereIn('id', $rows->pluck('delivery_user_id')->filter()->all())
            ->get()
            ->keyBy('id');

        return $rows->map(function ($row) use ($users) {
            $user = $users->get($row->delivery_user_id);

            return (object) [
                'id' => $row->delivery_user_id,
                'name' => $user?->name ?? ($row->delivery_user_id ? 'Entregador removido' : 'Sem entregador'),
                'deliveries' => (int) $row->deliveries,
                'total' => (float) $row->total,
                'fees' => (float) $row->fees,
                'charged' => (int) $row->charged,
                'collected' => (float) $row->collected,
            ];
        });
    }

    private function resolvePeriod(string $period, Request $request): array
    {
        return match ($period) {
            'today' => [today(), today()->endOfDay()],
            '7days' => [today()->subDays(6), today()->endOfDay()],
            'month' => [today()->startOfMonth(), today()->endOfDay()],
            'custom' => [
                Carbon::parse($request->input('start', today())),
                Carbon::parse($request->input('end', today()))->endOfDay(),
            ],
            default => [today(), today()->endOfDay()],
        };
    }
}