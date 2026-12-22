<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('stores', function (Blueprint $table) {
            $table->enum('delivery_fee_type', ['distancia', 'bairro'])->default('bairro')->after('phone');
            $table->decimal('delivery_fee_per_km', 8, 2)->nullable()->after('delivery_fee_type');
        });
    }

    public function down(): void
    {
        Schema::table('stores', function (Blueprint $table) {
            $table->dropColumn(['delivery_fee_type', 'delivery_fee_per_km']);
        });
    }
};