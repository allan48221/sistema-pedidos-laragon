<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('stores', function (Blueprint $table) {
            $table->boolean('auto_accept_pickup')->default(false);
            $table->boolean('accept_cash_on_delivery')->default(true); // mantém como é hoje
        });
    }

    public function down(): void
    {
        Schema::table('stores', function (Blueprint $table) {
            $table->dropColumn(['auto_accept_pickup', 'accept_cash_on_delivery']);
        });
    }
};