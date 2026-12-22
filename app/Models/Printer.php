<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Collection;

class Printer extends Model
{
    protected $fillable = [
        'store_id', 'name', 'connection', 'windows_name', 'ip', 'port',
        'copies', 'columns', 'print_all', 'active',
    ];

    protected $casts = [
        'print_all' => 'boolean',
        'active' => 'boolean',
        'port' => 'integer',
        'copies' => 'integer',
        'columns' => 'integer',
    ];

    public function store(): BelongsTo
    {
        return $this->belongsTo(Store::class);
    }

    public function categories(): BelongsToMany
    {
        return $this->belongsToMany(Category::class, 'category_printer');
    }

    /** Itens do pedido que esta impressora deve imprimir. */
    public function itemsFor(Collection $items): Collection
    {
        if ($this->print_all) {
            return $items->values();
        }

        $ids = $this->categories()->pluck('categories.id')->map(fn ($id) => (int) $id)->all();

        return $items
            ->filter(fn ($item) => in_array((int) $item->product?->category_id, $ids, true))
            ->values();
    }
}
