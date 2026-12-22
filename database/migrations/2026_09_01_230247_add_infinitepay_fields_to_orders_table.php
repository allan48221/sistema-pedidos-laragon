<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->string('infinitepay_transaction_nsu')->nullable();
            $table->string('infinitepay_invoice_slug')->nullable();
            $table->string('infinitepay_receipt_url')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['infinitepay_transaction_nsu', 'infinitepay_invoice_slug', 'infinitepay_receipt_url']);
        });
    }
};