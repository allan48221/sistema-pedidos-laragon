<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;

class RedirectController extends Controller
{
    public function __invoke(): RedirectResponse
    {
        $user = Auth::user();

                return match ($user->role) {
            'admin' => redirect()->route('admin.dashboard'),
            'lojista' => redirect()->route('lojista.dashboard'),
            'cozinha' => redirect()->route('cozinha.index'),
            'entregador' => redirect()->route('entregador.index'),
            'atendente' => redirect()->route('atendente.select-table'),
            'caixa' => redirect()->route('caixa.index'),
            default => redirect('/'),
        };
    }
}