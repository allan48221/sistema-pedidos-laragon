<?php

namespace App\Http\Controllers\Lojista;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use App\Services\ActivityLogger;

class AutomationSettingsController extends Controller
{
    public function edit(): View
    {
        $store = auth()->user()->store;

        return view('lojista.automation', compact('store'));
    }

    public function update(Request $request): RedirectResponse
    {
        $store = auth()->user()->store;

        $validated = $request->validate([
            'auto_accept_local' => ['nullable', 'boolean'],
            'auto_accept_delivery' => ['nullable', 'boolean'],
            'auto_accept_pickup' => ['nullable', 'boolean'],
            'auto_accept_pix' => ['nullable', 'boolean'],
            'accept_cash_on_delivery' => ['nullable', 'boolean'],
            'require_pix_proof' => ['nullable', 'boolean'],
            'payment_gateway' => ['nullable', 'in:manual,infinitepay'],
            'infinitepay_handle' => ['nullable', 'required_if:payment_gateway,infinitepay', 'string', 'max:255'],
            'auto_ready_enabled' => ['nullable', 'boolean'],
            'auto_ready_minutes_local' => ['nullable', 'integer', 'min:1', 'max:240', 'required_if:auto_ready_enabled,1'],
            'auto_ready_minutes_delivery' => ['nullable', 'integer', 'min:1', 'max:240', 'required_if:auto_ready_enabled,1'],
            'auto_assign_delivery_enabled' => ['nullable', 'boolean'],
            'stalled_alert_minutes' => ['nullable', 'integer', 'min:1', 'max:240'],
            'dine_in_estimated_time_min' => ['nullable', 'integer', 'min:1', 'max:240'],
            'dine_in_estimated_time_max' => ['nullable', 'integer', 'min:1', 'max:240', 'gte:dine_in_estimated_time_min'],
            'pickup_time_min' => ['nullable', 'integer', 'min:1', 'max:240'],
            'pickup_time_max' => ['nullable', 'integer', 'min:1', 'max:240', 'gte:pickup_time_min'],
        ]);

        // Sem dinheiro, o cliente precisa ter como pagar online.
        if (! $request->boolean('accept_cash_on_delivery') && $request->input('payment_gateway') !== 'infinitepay') {
            return back()->withInput()->withErrors([
                'accept_cash_on_delivery' => 'Para desativar o dinheiro, ative a InfinityPay.',
            ]);
        }

        $data = [
            'auto_accept_local' => $request->boolean('auto_accept_local'),
            'auto_accept_delivery' => $request->boolean('auto_accept_delivery'),
            'auto_accept_pickup' => $request->boolean('auto_accept_pickup'),
            'auto_accept_pix' => $request->boolean('auto_accept_pix'),
            'accept_cash_on_delivery' => $request->boolean('accept_cash_on_delivery'),
            'require_pix_proof' => $request->boolean('require_pix_proof'),
            'payment_gateway' => $validated['payment_gateway'] ?? 'manual',
            'infinitepay_handle' => $validated['infinitepay_handle'] ?? null,
            'auto_ready_enabled' => $request->boolean('auto_ready_enabled'),
            'auto_ready_minutes_local' => $validated['auto_ready_minutes_local'] ?? null,
            'auto_ready_minutes_delivery' => $validated['auto_ready_minutes_delivery'] ?? null,
            'auto_assign_delivery_enabled' => $request->boolean('auto_assign_delivery_enabled'),
            'stalled_alert_minutes' => $validated['stalled_alert_minutes'] ?? null,
            // Retirada na loja (campos presentes na tela)
            'pickup_time_min' => $validated['pickup_time_min'] ?? null,
            'pickup_time_max' => $validated['pickup_time_max'] ?? null,
        ];

        // Tempo de mesa: esta tela nao tem esses campos. So altera se vierem no formulario,
        // para nao apagar o valor salvo a cada "Salvar configuracoes".
        if ($request->has('dine_in_estimated_time_min') || $request->has('dine_in_estimated_time_max')) {
            $data['dine_in_estimated_time_min'] = $validated['dine_in_estimated_time_min'] ?? null;
            $data['dine_in_estimated_time_max'] = $validated['dine_in_estimated_time_max'] ?? null;
        }
        $antes = auth()->user()->store->fresh()->getAttributes();
        $store->update($data);
        
        $depois = auth()->user()->store->fresh()->getAttributes();

$liga = fn ($v) => $v ? 'Ativado' : 'Desativado';
$texto = fn ($v) => ($v === null || $v === '') ? 'vazio' : $v;

$campos = [
    'auto_accept_local'            => ['Auto-aceitar pedido local', $liga],
    'auto_accept_delivery'         => ['Auto-aceitar delivery', $liga],
    'auto_accept_pickup'           => ['Auto-aceitar retirada', $liga],
    'auto_accept_pix'              => ['Auto-aceitar Pix', $liga],
    'require_pix_proof'            => ['Exigir comprovante do Pix', $liga],
    'payment_gateway'              => ['Forma de recebimento', $texto],
    'infinitepay_handle'           => ['InfiniteTag', $texto],
    'accept_cash_on_delivery'      => ['Dinheiro na entrega/retirada', $liga],
    'auto_ready_enabled'           => ['Auto-avançar para Pronto', $liga],
    'auto_ready_minutes_local'     => ['Minutos até Pronto (local)', $texto],
    'auto_ready_minutes_delivery'  => ['Minutos até Pronto (delivery)', $texto],
    'auto_assign_delivery_enabled' => ['Auto-atribuir entregador', $liga],
    'pickup_time_min'              => ['Retirada: tempo mínimo', $texto],
    'pickup_time_max'              => ['Retirada: tempo máximo', $texto],
    'stalled_alert_minutes'        => ['Alerta de pedido parado (min)', $texto],
];

foreach ($campos as $campo => [$nome, $formatar]) {
    $de = $formatar($antes[$campo] ?? null);
    $para = $formatar($depois[$campo] ?? null);

    if ((string) $de !== (string) $para) {
        ActivityLogger::log('settings_updated', "{$nome}: {$de} → {$para}");
    }
}


        return back()->with('success', 'Configurações de automação salvas com sucesso!');
    }
}