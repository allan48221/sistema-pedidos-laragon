<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('admin', 'lojista', 'cozinha', 'entregador', 'atendente') NOT NULL DEFAULT 'lojista'");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('admin', 'lojista', 'cozinha', 'entregador') NOT NULL DEFAULT 'lojista'");
    }
};