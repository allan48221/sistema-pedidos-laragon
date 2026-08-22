<?php

namespace App\Http\Controllers\Lojista;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductAddon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ProductAddonController extends Controller
{
    public function store(Request $request, Product $product): RedirectResponse
    {
        abort_if($product->store_id !== auth()->user()->store_id, 403);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'price' => ['required', 'numeric', 'min:0'],
        ]);

        $product->addons()->create($validated);

        return back()->with('success', 'Adicional criado com sucesso!');
    }

    public function destroy(ProductAddon $addon): RedirectResponse
    {
        abort_if($addon->product->store_id !== auth()->user()->store_id, 403);

        $addon->delete();

        return back()->with('success', 'Adicional removido com sucesso!');
    }
}