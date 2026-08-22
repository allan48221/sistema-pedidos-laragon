<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\DiningTable;
use App\Models\Store;
use Illuminate\View\View;

class TableMenuController extends Controller
{
    public function show(string $slug, string $code): View
    {
        $store = Store::where('slug', $slug)->where('active', true)->firstOrFail();

        abort_unless($store->hasQrCode(), 404);

        $table = DiningTable::where('store_id', $store->id)->where('code', $code)->firstOrFail();

        $categories = $store->categories()
            ->with(['products' => function ($query) {
                $query->where('available', true)->with('addons');
            }])
            ->orderBy('order')
            ->get()
            ->filter(fn ($category) => $category->products->isNotEmpty());

        return view('public.table-menu', compact('store', 'table', 'categories'));
    }
}