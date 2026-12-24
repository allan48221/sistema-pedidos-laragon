<?php

namespace App\Http\Controllers\Lojista;

use App\Http\Controllers\Controller;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class StoreSettingsController extends Controller
{
    public function edit(): View
    {
        $store = auth()->user()->store;

        return view('lojista.settings.edit', compact('store'));
    }

    public function update(Request $request): RedirectResponse
    {
        $store = auth()->user()->store;

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:20'],
            'pix_key' => ['nullable', 'string', 'max:255'],
            'logo_base64' => ['nullable', 'string'],
            'remove_logo' => ['nullable', 'boolean'],
            'operating_hours' => ['nullable', 'array'],
            'temporarily_closed' => ['nullable', 'boolean'],
            'service_mode' => ['required', 'in:mesa,comanda'],

            // Aparência do cardápio
            'cover' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
            'remove_cover' => ['nullable', 'boolean'],
            'bg_type' => ['required', 'in:solid,gradient'],
            'bg_color_1' => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'bg_color_2' => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'bg_direction' => ['required', 'in:to bottom,to right,135deg,45deg'],
        ]);

        // Como estava antes de salvar (para os Logs)
        $antes = $store->fresh()->getAttributes();

        // Logo
        if (!empty($validated['logo_base64'])) {
            if ($store->logo) {
                Storage::disk('public')->delete($store->logo);
            }

            $imageData = preg_replace('#^data:image/\w+;base64,#', '', $validated['logo_base64']);
            $imageData = base64_decode($imageData);

            $filename = 'logos/' . uniqid() . '.png';
            Storage::disk('public')->put($filename, $imageData);

            $store->update(['logo' => $filename]);
        } elseif ($request->boolean('remove_logo') && $store->logo) {
            Storage::disk('public')->delete($store->logo);

            $store->update(['logo' => null]);
        }

        // Capa
        $coverPath = $store->cover;

        if ($request->hasFile('cover')) {
            if ($store->cover) {
                Storage::disk('public')->delete($store->cover);
            }
            $coverPath = $request->file('cover')->store('covers', 'public');
        } elseif ($request->boolean('remove_cover') && $store->cover) {
            Storage::disk('public')->delete($store->cover);
            $coverPath = null;
        }

        $store->update([
            'name' => $validated['name'],
            'phone' => $validated['phone'] ?? null,
            'pix_key' => $validated['pix_key'] ?? null,
            'operating_hours' => $validated['operating_hours'] ?? null,
            'temporarily_closed' => $request->boolean('temporarily_closed'),
            'service_mode' => $validated['service_mode'],
            'cover' => $coverPath,
            'bg_type' => $validated['bg_type'],
            'bg_color_1' => $validated['bg_color_1'],
            'bg_color_2' => $validated['bg_color_2'],
            'bg_direction' => $validated['bg_direction'],
        ]);

        $this->registrarAlteracoes($antes, $store->fresh()->getAttributes());

        return back()->with('success', 'Dados da loja atualizados com sucesso!');
    }

    public function toggleTemporarilyClosed(): RedirectResponse
    {
        $store = auth()->user()->store;

        $store->update(['temporarily_closed' => !$store->temporarily_closed]);

        ActivityLogger::log('settings_updated', $store->temporarily_closed
            ? 'Fechou a loja temporariamente'
            : 'Reabriu a loja');

        return back()->with('success', $store->temporarily_closed
            ? 'Loja fechada temporariamente. Os clientes não conseguirão fazer pedidos até você reabrir.'
            : 'Loja reaberta! Já pode receber pedidos normalmente.');
    }

    public function toggleAutoPrintAll(): RedirectResponse
    {
        $store = auth()->user()->store;

        $store->update(['auto_print_all_orders' => !$store->auto_print_all_orders]);

        ActivityLogger::log('settings_updated', $store->auto_print_all_orders
            ? 'Ativou a impressão automática de todos os pedidos'
            : 'Desativou a impressão automática de todos os pedidos');

        return back()->with('success', $store->auto_print_all_orders
            ? 'Impressão automática ativada para todos os pedidos, incluindo Pix.'
            : 'Impressão automática ajustada: pedidos via Pix só imprimem após confirmação do pagamento.');
    }

    private function registrarAlteracoes(array $antes, array $depois): void
    {
        // Campos em que vale mostrar o valor antigo e o novo
        $comValor = [
            'name' => 'Nome da loja',
            'phone' => 'Telefone',
            'pix_key' => 'Chave Pix',
            'service_mode' => 'Modo de atendimento',
        ];

        foreach ($comValor as $campo => $nome) {
            $de = (string) ($antes[$campo] ?? '');
            $para = (string) ($depois[$campo] ?? '');

            if ($de !== $para) {
                $de = $de === '' ? 'vazio' : $de;
                $para = $para === '' ? 'vazio' : $para;

                ActivityLogger::log('settings_updated', "{$nome}: {$de} → {$para}");
            }
        }

        // Demais campos: só avisa que mudou
        $grupos = [
            'Alterou a logo' => ['logo'],
            'Alterou a foto de capa' => ['cover'],
            'Alterou as cores do cardápio' => ['bg_type', 'bg_color_1', 'bg_color_2', 'bg_direction'],
        ];

        foreach ($grupos as $mensagem => $campos) {
            foreach ($campos as $campo) {
                if (($antes[$campo] ?? null) !== ($depois[$campo] ?? null)) {
                    ActivityLogger::log('settings_updated', $mensagem);
                    break;
                }
            }
        }

        // Horários são salvos em JSON
        $horariosAntes = json_decode($antes['operating_hours'] ?? '', true);
        $horariosDepois = json_decode($depois['operating_hours'] ?? '', true);

        if ($horariosAntes != $horariosDepois) {
            ActivityLogger::log('settings_updated', 'Alterou o horário de funcionamento');
        }
    }
}