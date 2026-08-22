<?php

namespace App\Http\Controllers\Lojista;

use App\Http\Controllers\Controller;
use App\Models\DiningTable;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class TableController extends Controller
{
    public function index(): View
    {
        $store = auth()->user()->store;

        abort_unless($store->hasQrCode(), 403, 'Seu plano não inclui o módulo QR Code.');

        $tables = $store->tables()->orderBy('name')->get();

        return view('lojista.tables.index', compact('tables', 'store'));
    }

    public function store(Request $request): RedirectResponse
    {
        $store = auth()->user()->store;

        abort_unless($store->hasQrCode(), 403);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
        ]);

        $validated['code'] = Str::random(10);

        $store->tables()->create($validated);

        return redirect()->route('lojista.tables.index')
            ->with('success', 'Mesa criada com sucesso!');
    }

    public function print(DiningTable $table): View
    {
        abort_if($table->store_id !== auth()->user()->store_id, 403);

        $tableUrl = url('/' . $table->store->slug . '/mesa/' . $table->code);

        return view('lojista.tables.print', compact('table', 'tableUrl'));
    }

    public function destroy(DiningTable $table): RedirectResponse
    {
        abort_if($table->store_id !== auth()->user()->store_id, 403);

        $table->delete();

        return redirect()->route('lojista.tables.index')
            ->with('success', 'Mesa removida com sucesso!');
    }
}