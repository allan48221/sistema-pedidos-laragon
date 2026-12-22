<?php

namespace App\Http\Controllers\Lojista;

use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ActivityLogController extends Controller
{
    public function index(Request $request): View
    {
        $store = auth()->user()->store;

        $periodo = $request->query('periodo', 'hoje');
        $data = null;

        $query = $store->activityLogs()->latest();

        if ($periodo === '7dias') {
            $inicio = now()->subDays(6)->startOfDay();
            $query->where('created_at', '>=', $inicio);
            $rotulo = 'Últimos 7 dias (' . $inicio->format('d/m') . ' a ' . now()->format('d/m/Y') . ')';
        } elseif ($periodo === 'data') {
            try {
                $dia = Carbon::createFromFormat('Y-m-d', (string) $request->query('data'))->startOfDay();
                $data = $dia->toDateString();
                $query->whereBetween('created_at', [$dia, $dia->copy()->endOfDay()]);
                $rotulo = $dia->format('d/m/Y');
            } catch (\Throwable $e) {
                // Data inválida ou vazia: volta para hoje
                $periodo = 'hoje';
            }
        }

        if ($periodo === 'hoje') {
            $query->whereBetween('created_at', [now()->startOfDay(), now()->endOfDay()]);
            $rotulo = 'Hoje (' . now()->format('d/m/Y') . ')';
        }

        $logs = $query->paginate(30)->withQueryString();

        return view('lojista.logs.index', compact('store', 'logs', 'periodo', 'data', 'rotulo'));
    }
}