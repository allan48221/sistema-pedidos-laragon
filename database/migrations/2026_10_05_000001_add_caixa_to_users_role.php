<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("ALTER TABLE users MODIFY role ENUM('admin','lojista','cozinha','entregador','atendente','caixa') NOT NULL DEFAULT 'lojista'");
    }

    public function down(): void
    {
        DB::statement("UPDATE users SET role = 'atendente' WHERE role = 'caixa'");
        DB::statement("ALTER TABLE users MODIFY role ENUM('admin','lojista','cozinha','entregador','atendente') NOT NULL DEFAULT 'lojista'");
    }
};