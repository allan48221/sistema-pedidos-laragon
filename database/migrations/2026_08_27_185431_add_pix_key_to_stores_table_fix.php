<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('stores', 'pix_key')) {
            Schema::table('stores', function (Blueprint $table) {
                $table->string('pix_key')->nullable()->after('phone');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('stores', 'pix_key')) {
            Schema::table('stores', function (Blueprint $table) {
                $table->dropColumn('pix_key');
            });
        }
    }
};