<?php

namespace Database\Seeders;

use App\Models\Store;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class StoreSeeder extends Seeder
{
    public function run(): void
    {
        // Usuário admin do sistema (você)
        User::create([
            'name' => 'Administrador',
            'email' => 'admin@sistema.com',
            'password' => Hash::make('123456'),
            'role' => 'admin',
            'store_id' => null,
        ]);

        // Loja de teste
        $store = Store::create([
            'name' => 'Pizzaria Doze',
            'slug' => 'pizzariadoze',
            'plan' => 'completo',
            'active' => true,
            'phone' => '(11) 99999-9999',
        ]);

        // Usuário lojista dessa loja
        User::create([
            'name' => 'João da Pizzaria',
            'email' => 'lojista@pizzariadoze.com',
            'password' => Hash::make('123456'),
            'role' => 'lojista',
            'store_id' => $store->id,
        ]);

        // Usuário da cozinha
        User::create([
            'name' => 'Cozinha',
            'email' => 'cozinha@pizzariadoze.com',
            'password' => Hash::make('123456'),
            'role' => 'cozinha',
            'store_id' => $store->id,
        ]);

        // Usuário entregador
        User::create([
            'name' => 'Carlos Entregador',
            'email' => 'entregador@pizzariadoze.com',
            'password' => Hash::make('123456'),
            'role' => 'entregador',
            'store_id' => $store->id,
        ]);

        // Algumas mesas (plano QR Code)
        for ($i = 1; $i <= 5; $i++) {
            $store->tables()->create([
                'name' => 'Mesa 0' . $i,
                'code' => 'mesa-' . $i . '-' . uniqid(),
            ]);
        }
    }
}