<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('printers', function (Blueprint $t) {
            // 32 = papel 58mm | 48 = papel 80mm
            $t->unsignedTinyInteger('columns')->default(32)->after('copies');
        });
    }

    public function down(): void
    {
        Schema::table('printers', function (Blueprint $t) {
            $t->dropColumn('columns');
        });
    }
};