<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $colunas = ['pickup_address', 'address_street', 'address_number', 'address_district', 'address_city'];

        foreach ($colunas as $coluna) {
            if (! Schema::hasColumn('stores', $coluna)) {
                Schema::table('stores', function (Blueprint $table) use ($coluna) {
                    $table->string($coluna)->nullable();
                });
            }
        }
    }

    public function down(): void
    {
        //
    }
};