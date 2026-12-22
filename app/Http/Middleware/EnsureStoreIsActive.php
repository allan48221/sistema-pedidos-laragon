<?php

namespace App\Http\Middleware;

use App\Models\Store;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureStoreIsActive
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        // Sem usuário ou sem loja (ex.: seu admin): segue normal
        if (! $user || ! $user->store_id) {
            return $next($request);
        }

        $store = Store::select('id', 'name', 'active')->find($user->store_id);

        if ($store && ! $store->active) {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Sistema suspenso. Entre em contato para regularizar.',
                ], 403);
            }

            return response()->view('store-suspended', [
                'store' => $store,
                'phone' => config('billing.contact_phone'),
                'phoneDisplay' => config('billing.contact_phone_display'),
            ], 403);
        }

        return $next($request);
    }
}