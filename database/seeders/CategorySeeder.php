<?php

namespace Database\Seeders;

use App\Models\Store;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $store = Store::where('slug', 'pizzariadoze')->first();

        $categories = ['Pizzas', 'Bebidas', 'Sobremesas', 'Lanches'];

        foreach ($categories as $index => $name) {
            $store->categories()->create([
                'name' => $name,
                'order' => $index,
            ]);
        }
    }
}