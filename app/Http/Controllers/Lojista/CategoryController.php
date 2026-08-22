<?php

namespace App\Http\Controllers\Lojista;

use App\Http\Controllers\Controller;
use App\Models\Category;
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

        $store->categories()->create($validated);

        return redirect()->route('lojista.categories.index')
            ->with('success', 'Categoria criada com sucesso!');
    }

    public function update(Request $request, Category $category): RedirectResponse
    {
        $this->authorizeStoreOwnership($category);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
        ]);

        $category->update($validated);

        return redirect()->route('lojista.categories.index')
            ->with('success', 'Categoria atualizada com sucesso!');
    }

    public function destroy(Category $category): RedirectResponse
    {
        $this->authorizeStoreOwnership($category);

        if ($category->products()->exists()) {
            return back()->with('error', 'Não é possível excluir uma categoria que possui produtos.');
        }

        $category->delete();

        return redirect()->route('lojista.categories.index')
            ->with('success', 'Categoria removida com sucesso!');
    }

    private function authorizeStoreOwnership(Category $category): void
    {
        abort_if($category->store_id !== auth()->user()->store_id, 403);
    }
}