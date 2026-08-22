<?php

namespace App\Http\Controllers\Lojista;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        $store = auth()->user()->store;

        $period = $request->input('period', 'today');

        [$start, $end] = match ($period) {
            'today' => [today(), today()->endOfDay()],
            '7days' => [today()->subDays(6), today()->endOfDay()],
            'month' => [today()->startOfMonth(), today()->endOfDay()],
            'custom' => [
                Carbon::parse($request->input('start', today())),
                Carbon::parse($request->input('end', today()))->endOfDay(),
            ],
            default => [today(), today()->endOfDay()],
        };

        $ordersInPeriod = $store->orders()->whereBetween('created_at', [$start, $end]);

        $stats = [
            'total_orders' => (clone $ordersInPeriod)->count(),
            'delivered' => (clone $ordersInPeriod)->where('status', 'entregue')->count(),
            'cancelled' => (clone $ordersInPeriod)->where('status', 'cancelado')->count(),
            'revenue' => (clone $ordersInPeriod)->whereNotIn('status', ['cancelado'])->sum('total'),
        ];

        $topProducts = $store->products()
            ->withCount(['orderItems as total_sold' => function ($query) use ($start, $end) {
                $query->select(\DB::raw('coalesce(sum(order_items.quantity), 0)'))
                    ->join('orders', 'orders.id', '=', 'order_items.order_id')
                    ->whereBetween('orders.created_at', [$start, $end])
                    ->whereNotIn('orders.status', ['cancelado']);
            }])
            ->orderByDesc('total_sold')
            ->limit(10)
            ->get();

        $ordersList = (clone $ordersInPeriod)
            ->with('items')
            ->latest()
            ->paginate(20);

        return view('lojista.reports.index', compact(
            'store', 'period', 'start', 'end', 'stats', 'topProducts', 'ordersList'
        ));
    }
}