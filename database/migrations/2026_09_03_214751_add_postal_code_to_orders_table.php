<?php
 
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
 
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->string('postal_code', 9)->nullable()->after('neighborhood');
        });
    }
 
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn('postal_code');
        });
    }
};
 