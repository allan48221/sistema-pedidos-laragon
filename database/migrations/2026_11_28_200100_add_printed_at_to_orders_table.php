<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $t) {
            $t->timestamp('printed_at')->nullable();
        });

        // Pedidos antigos contam como "ja impressos" (evita imprimir retroativo)
        DB::table('orders')->update(['printed_at' => now()]);
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $t) {
            $t->dropColumn('printed_at');
        });
    }
};
