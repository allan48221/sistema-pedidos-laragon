<?php

namespace App\Http\Controllers\Lojista;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(): View
    {
        $products = auth()->user()->store->products()
            ->with('category', 'addons')
            ->latest()
            ->paginate(12);

        return view('lojista.products.index', compact('products'));
    }

    public function create(): View
    {
        $categories = auth()->user()->store->categories()->orderBy('order')->pluck('name', 'id');

        return view('lojista.products.create', compact('categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $store = auth()->user()->store;

        $validated = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'price' => ['required', 'numeric', 'min:0'],
            'image_base64' => ['nullable', 'string'],
        ]);

        abort_if(
            $store->categories()->whereKey($validated['category_id'])->doesntExist(),
            403
        );

        if (!empty($validated['image_base64'])) {
            $validated['image'] = $this->saveBase64Image($validated['image_base64']);
        }
        unset($validated['image_base64']);

                $validated['available'] = true;

        $product = $store->products()->create($validated);

        \App\Services\ActivityLogger::log(
            'product_created',
            "Cadastrou o produto \"{$product->name}\" (R$ " . number_format($product->price, 2, ',', '.') . ")"
        );

        return redirect()->route('lojista.products.index')
            ->with('success', 'Produto criado com sucesso!');
    }

    public function edit(Product $product): View
    {
        $this->authorizeStoreOwnership($product);

        $categories = auth()->user()->store->categories()->orderBy('order')->pluck('name', 'id');
        $product->load('addons');

        return view('lojista.products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $this->authorizeStoreOwnership($product);

        $validated = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'price' => ['required', 'numeric', 'min:0'],
            'image_base64' => ['nullable', 'string'],
        ]);

        if (!empty($validated['image_base64'])) {
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }
            $validated['image'] = $this->saveBase64Image($validated['image_base64']);
        }
        unset($validated['image_base64']);

        $product->update($validated);

        return redirect()->route('lojista.products.index')
            ->with('success', 'Produto atualizado com sucesso!');
    }

    public function toggleAvailable(Product $product): RedirectResponse
    {
        $this->authorizeStoreOwnership($product);

        $product->update(['available' => ! $product->available]);

        return back()->with('success', 'Disponibilidade atualizada!');
    }

    public function destroy(Product $product): RedirectResponse
    {
        $this->authorizeStoreOwnership($product);

        if ($product->orderItems()->exists()) {
            return back()->with('error', 'Este produto já foi vendido em algum pedido e não pode ser excluído. Marque-o como indisponível em vez disso.');
        }

        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }

        $product->delete();

        return redirect()->route('lojista.products.index')
            ->with('success', 'Produto removido com sucesso!');
    }

    private function saveBase64Image(string $base64): string
    {
        $imageData = preg_replace('#^data:image/\w+;base64,#', '', $base64);
        $imageData = base64_decode($imageData);

        $filename = 'products/' . uniqid() . '.jpg';
        Storage::disk('public')->put($filename, $imageData);

        return $filename;
    }

    private function authorizeStoreOwnership(Product $product): void
    {
        abort_if($product->store_id !== auth()->user()->store_id, 403);
    }
}