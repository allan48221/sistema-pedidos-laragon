<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Store;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class StoreController extends Controller
{
    public function index(): View
    {
        $stores = Store::withCount('users')->latest()->paginate(10);

        return view('admin.stores.index', compact('stores'));
    }

    public function create(): View
    {
        return view('admin.stores.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', 'unique:stores,slug', 'alpha_dash'],
            'plan' => ['required', 'in:delivery,qrcode,completo'],
            'phone' => ['nullable', 'string', 'max:20'],
        ]);

        $validated['slug'] = $validated['slug'] ?: Str::slug($validated['name']);
        $validated['active'] = true;

        Store::create($validated);

        return redirect()->route('admin.stores.index')
            ->with('success', 'Loja cadastrada com sucesso!');
    }

    public function edit(Store $store): View
    {
        return view('admin.stores.edit', compact('store'));
    }

    public function update(Request $request, Store $store): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', 'alpha_dash', 'unique:stores,slug,' . $store->id],
            'plan' => ['required', 'in:delivery,qrcode,completo'],
            'phone' => ['nullable', 'string', 'max:20'],
        ]);

        $store->update($validated);

        return redirect()->route('admin.stores.index')
            ->with('success', 'Loja atualizada com sucesso!');
    }

    public function toggleActive(Store $store): RedirectResponse
    {
        $store->update(['active' => ! $store->active]);

        return back()->with('success', 'Status da loja atualizado!');
    }

        public function destroy(Store $store): RedirectResponse
    {
        // se algo falhar, nada é apagado
        \Illuminate\Support\Facades\DB::transaction(fn () => $store->delete());

        return redirect()->route('admin.stores.index')
            ->with('success', 'Loja e usuários removidos com sucesso!');
    }
}