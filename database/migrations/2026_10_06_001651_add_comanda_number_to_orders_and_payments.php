<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->string('comanda_number', 20)->nullable()->index();
        });

        Schema::table('payments', function (Blueprint $table) {
            $table->string('comanda_number', 20)->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn('comanda_number');
        });

        Schema::table('payments', function (Blueprint $table) {
            $table->dropColumn('comanda_number');
        });
    }
};