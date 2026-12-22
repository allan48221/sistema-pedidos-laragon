<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('stores', function (Blueprint $table) {
            $table->string('cover')->nullable()->after('logo');
            $table->string('bg_type')->default('gradient');
            $table->string('bg_color_1', 7)->default('#4f46e5');
            $table->string('bg_color_2', 7)->default('#7c3aed');
            $table->string('bg_direction')->default('135deg');
        });
    }

    public function down(): void
    {
        Schema::table('stores', function (Blueprint $table) {
            $table->dropColumn(['cover', 'bg_type', 'bg_color_1', 'bg_color_2', 'bg_direction']);
        });
    }
};