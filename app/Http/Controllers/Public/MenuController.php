<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Store;
use Illuminate\View\View;

class MenuController extends Controller
{
    public function show(string $slug): View
    {
        $store = Store::where('slug', $slug)
            ->where('active', true)
            ->firstOrFail();

        abort_unless($store->hasDelivery(), 404);

        $categories = $store->categories()
            ->with(['products' => function ($query) {
                $query->where('available', true)
                    ->with('addons');
            }])
            ->orderBy('order')
            ->get()
            ->filter(fn ($category) => $category->products->isNotEmpty());

        return view('public.menu', compact('store', 'categories'));
    }
}