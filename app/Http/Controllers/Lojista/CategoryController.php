<?php

namespace App\Http\Controllers\Lojista;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function index(): View
    {
        $categories = auth()->user()->store->categories()
            ->withCount('products')
            ->orderBy('order')
            ->get();

        return view('lojista.categories.index', compact('categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
        ]);

        $store = auth()->user()->store;

        $validated['order'] = $store->categories()->count();

        $category = $store->categories()->create($validated);

        ActivityLogger::log('category_created', "Criou a categoria \"{$category->name}\"");

        return redirect()->route('lojista.categories.index')
            ->with('success', 'Categoria criada com sucesso!');
    }

    public function update(Request $request, Category $category): RedirectResponse
    {
        $this->authorizeStoreOwnership($category);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
        ]);

        $nomeAntigo = $category->name;

        $category->update($validated);

        // Só registra se o nome mudou de verdade
        if ($category->wasChanged('name')) {
            ActivityLogger::log('category_updated', "Renomeou a categoria \"{$nomeAntigo}\" para \"{$category->name}\"");
        }

        return redirect()->route('lojista.categories.index')
            ->with('success', 'Categoria atualizada com sucesso!');
    }

    public function destroy(Category $category): RedirectResponse
    {
        $this->authorizeStoreOwnership($category);

        if ($category->products()->exists()) {
            return back()->with('error', 'Não é possível excluir uma categoria que possui produtos.');
        }

        $nome = $category->name;

        $category->delete();

        ActivityLogger::log('category_deleted', "Excluiu a categoria \"{$nome}\"");

        return redirect()->route('lojista.categories.index')
            ->with('success', 'Categoria removida com sucesso!');
    }

    private function authorizeStoreOwnership(Category $category): void
    {
        abort_if($category->store_id !== auth()->user()->store_id, 403);
    }
}