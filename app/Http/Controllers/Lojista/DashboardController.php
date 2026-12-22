<?php

namespace App\Http\Controllers\Lojista;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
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

            // Pronto + local já está finalizado (aguardando só o atendente levar à mesa),
            // por isso não entra mais como "em andamento".
            'in_progress' => $store->orders()
                ->where(function ($query) {
                    $query->whereIn('status', ['recebido', 'em_preparo', 'saiu_para_entrega'])
                        ->orWhere(function ($query) {
                            $query->where('status', 'pronto')->where('type', 'delivery');
                        });
                })
                ->count(),

            // Conta "entregue" (delivery) OU "pronto" + local (mesa concluída).
            'completed_today' => (clone $todayOrders)
                ->where(function ($query) {
                    $query->where('status', 'entregue')
                        ->orWhere(function ($query) {
                            $query->where('type', 'local')->where('status', 'pronto');
                        });
                })
                ->count(),
        ];

        $recentOrders = $store->orders()
            ->with('items')
            ->latest()
            ->limit(8)
            ->get();

        $topProducts = $store->products()
            ->withCount(['orderItems as total_sold' => function ($query) {
                $query->select(DB::raw('coalesce(sum(quantity), 0)'));
            }])
            ->orderByDesc('total_sold')
            ->limit(5)
            ->get();

        return view('lojista.dashboard', compact('store', 'stats', 'recentOrders', 'topProducts'));
    }
}