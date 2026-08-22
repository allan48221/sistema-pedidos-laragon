<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('store_id')->constrained()->cascadeOnDelete();
            $table->foreignId('table_id')->nullable()->constrained('tables')->nullOnDelete();

            $table->enum('type', ['delivery', 'local'])->default('delivery');

            $table->enum('status', [
                'recebido',
                'em_preparo',
                'pronto',
                'saiu_para_entrega',
                'entregue',
                'cancelado',
            ])->default('recebido');

            // Dados do cliente (delivery)
            $table->string('customer_name')->nullable();
            $table->string('customer_whatsapp')->nullable();
            $table->string('address')->nullable();
            $table->string('address_number')->nullable();
            $table->string('neighborhood')->nullable();
            $table->string('complement')->nullable();

            $table->enum('payment_method', ['pix', 'dinheiro', 'credito', 'debito'])->nullable();
            $table->decimal('change_for', 10, 2)->nullable(); // troco para

            $table->decimal('total', 10, 2)->default(0);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};