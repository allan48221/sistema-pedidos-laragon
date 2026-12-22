<?php

namespace App\Http\Controllers\Lojista;

use App\Http\Controllers\Controller;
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

    return back()->with('success', 'Dados da loja atualizados com sucesso!');
}

    public function toggleTemporarilyClosed(): RedirectResponse
    {
        $store = auth()->user()->store;

        $store->update(['temporarily_closed' => !$store->temporarily_closed]);

        return back()->with('success', $store->temporarily_closed
            ? 'Loja fechada temporariamente. Os clientes não conseguirão fazer pedidos até você reabrir.'
            : 'Loja reaberta! Já pode receber pedidos normalmente.');
    }

    public function toggleAutoPrintAll(): RedirectResponse
    {
        $store = auth()->user()->store;

        $store->update(['auto_print_all_orders' => !$store->auto_print_all_orders]);

        return back()->with('success', $store->auto_print_all_orders
            ? 'Impressão automática ativada para todos os pedidos, incluindo Pix.'
            : 'Impressão automática ajustada: pedidos via Pix só imprimem após confirmação do pagamento.');
    }
}