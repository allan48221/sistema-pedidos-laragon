<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('printers', function (Blueprint $t) {
            $t->id();
            $t->foreignId('store_id')->constrained()->cascadeOnDelete();
            $t->string('name');
            $t->string('connection')->default('usb');   // usb | network
            $t->string('windows_name')->nullable();     // nome da impressora no Windows (USB)
            $t->string('ip')->nullable();               // IP (rede)
            $t->unsignedInteger('port')->default(9100);
            $t->unsignedTinyInteger('copies')->default(1);
            $t->boolean('print_all')->default(false);   // imprime tudo (ignora categorias)
            $t->boolean('active')->default(true);
            $t->timestamps();
        });

        Schema::create('category_printer', function (Blueprint $t) {
            $t->id();
            $t->foreignId('printer_id')->constrained()->cascadeOnDelete();
            $t->foreignId('category_id')->constrained()->cascadeOnDelete();
            $t->unique(['printer_id', 'category_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('category_printer');
        Schema::dropIfExists('printers');
    }
};
