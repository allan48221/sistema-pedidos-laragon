<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('stores', function (Blueprint $table) {
            $table->unsignedSmallInteger('dine_in_estimated_time_min')->nullable();
            $table->unsignedSmallInteger('dine_in_estimated_time_max')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('stores', function (Blueprint $table) {
            $table->dropColumn(['dine_in_estimated_time_min', 'dine_in_estimated_time_max']);
        });
    }
};