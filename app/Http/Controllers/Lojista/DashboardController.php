<?php

namespace App\Http\Controllers\Lojista;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $store = auth()->user()->store;

        $todayOrders = $store->orders()->whereDate('created_at', today());

        $stats = [
            'orders_today' => (clone $todayOrders)->count(),
            'revenue_today' => (clone $todayOrders)->whereNotIn('status', ['cancelado'])->sum('total'),
            'in_progress' => $store->orders()->whereIn('status', ['recebido', 'em_preparo', 'pronto', 'saiu_para_entrega'])->count(),
            'completed_today' => (clone $todayOrders)->where('status', 'entregue')->count(),
        ];

        $recentOrders = $store->orders()
            ->with('items')
            ->latest()
            ->limit(8)
            ->get();

        $topProducts = $store->products()
            ->withCount(['orderItems as total_sold' => function ($query) {
                $query->select(\DB::raw('coalesce(sum(quantity), 0)'));
            }])
            ->orderByDesc('total_sold')
            ->limit(5)
            ->get();

        return view('lojista.dashboard', compact('store', 'stats', 'recentOrders', 'topProducts'));
    }
}