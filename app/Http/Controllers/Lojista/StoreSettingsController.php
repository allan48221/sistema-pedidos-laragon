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
            'logo_base64' => ['nullable', 'string'],
            'operating_hours' => ['nullable', 'array'],
            'temporarily_closed' => ['nullable', 'boolean'],
        ]);

        if (!empty($validated['logo_base64'])) {
            if ($store->logo) {
                Storage::disk('public')->delete($store->logo);
            }

            $imageData = preg_replace('#^data:image/\w+;base64,#', '', $validated['logo_base64']);
            $imageData = base64_decode($imageData);

            $filename = 'logos/' . uniqid() . '.png';
            Storage::disk('public')->put($filename, $imageData);

            $store->update(['logo' => $filename]);
        }

        $store->update([
            'name' => $validated['name'],
            'phone' => $validated['phone'] ?? null,
            'operating_hours' => $validated['operating_hours'] ?? null,
            'temporarily_closed' => $request->boolean('temporarily_closed'),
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
}