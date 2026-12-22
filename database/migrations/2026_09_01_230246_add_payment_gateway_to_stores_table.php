<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('stores', function (Blueprint $table) {
            $table->string('payment_gateway')->default('manual')->after('require_pix_proof'); // 'manual' | 'infinitepay'
            $table->string('infinitepay_handle')->nullable()->after('payment_gateway');
        });
    }

    public function down(): void
    {
        Schema::table('stores', function (Blueprint $table) {
            $table->dropColumn(['payment_gateway', 'infinitepay_handle']);
        });
    }
};