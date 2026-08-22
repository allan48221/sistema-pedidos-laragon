<?php

namespace Database\Seeders;

use App\Models\Store;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $store = Store::where('slug', 'pizzariadoze')->first();

        $pizzas = $store->categories()->where('name', 'Pizzas')->first();
        $bebidas = $store->categories()->where('name', 'Bebidas')->first();
        $sobremesas = $store->categories()->where('name', 'Sobremesas')->first();
        $lanches = $store->categories()->where('name', 'Lanches')->first();

        $products = [
            ['category_id' => $pizzas->id, 'name' => 'Pizza Margherita', 'price' => 39.90, 'description' => 'Molho de tomate, mussarela e manjericão'],
            ['category_id' => $pizzas->id, 'name' => 'Pizza Pepperoni', 'price' => 44.90, 'description' => 'Molho de tomate, mussarela e pepperoni'],
            ['category_id' => $pizzas->id, 'name' => 'Pizza Quatro Queijos', 'price' => 47.90, 'description' => 'Mussarela, provolone, parmesão e gorgonzola'],
            ['category_id' => $bebidas->id, 'name' => 'Coca-Cola 2L', 'price' => 12.00, 'description' => null],
            ['category_id' => $bebidas->id, 'name' => 'Guaraná 2L', 'price' => 10.00, 'description' => null],
            ['category_id' => $sobremesas->id, 'name' => 'Petit Gateau', 'price' => 18.00, 'description' => 'Com sorvete de creme'],
            ['category_id' => $lanches->id, 'name' => 'X-Burguer', 'price' => 22.00, 'description' => 'Pão, carne, queijo, alface e tomate'],
        ];

        foreach ($products as $product) {
            $created = $store->products()->create([
                'category_id' => $product['category_id'],
                'name' => $product['name'],
                'description' => $product['description'],
                'price' => $product['price'],
                'available' => true,
            ]);

            // Exemplo de adicional só na primeira pizza
            if ($product['name'] === 'Pizza Margherita') {
                $created->addons()->create(['name' => 'Borda Recheada', 'price' => 8.00]);
                $created->addons()->create(['name' => 'Queijo Extra', 'price' => 5.00]);
            }
        }
    }
}