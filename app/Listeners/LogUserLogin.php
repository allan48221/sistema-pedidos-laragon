<?php

namespace App\Listeners;

use App\Models\ActivityLog;
use Illuminate\Auth\Events\Login;
use Illuminate\Support\Facades\Cache;

class LogUserLogin
{
    public function handle(Login $event): void
    {
        if ($event->guard !== 'web') {
            return;
        }

        $user = $event->user;

        // Admin (você) e usuários sem loja não geram registro
        if ($user->role === 'admin' || ! $user->store_id) {
            return;
        }

        $papeis = [
            'lojista'    => 'Lojista',
            'cozinha'    => 'Cozinha',
            'entregador' => 'Entregador',
            'atendente'  => 'Atendente',
            'caixa'      => 'Caixa',
        ];

        $papel = $papeis[$user->role] ?? ucfirst((string) $user->role);

                // Ignora logins repetidos do mesmo usuário dentro de 1 minuto
        if (! Cache::add("login-log:{$user->id}", true, now()->addMinute())) {
            return;
        }

        try {
            ActivityLog::create([
                'store_id'    => $user->store_id,
                'user_id'     => $user->id,
                'user_name'   => $user->name,
                'action'      => 'login',
                'description' => "{$papel} entrou no sistema",
            ]);
        } catch (\Throwable $e) {
            // O log nunca pode impedir alguém de entrar
            report($e);
        }
    }
}