<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('delivery_zones', function (Blueprint $table) {
            $table->unsignedSmallInteger('estimated_time_min')->nullable()->after('fee');
            $table->unsignedSmallInteger('estimated_time_max')->nullable()->after('estimated_time_min');
        });
    }

    public function down(): void
    {
        Schema::table('delivery_zones', function (Blueprint $table) {
            $table->dropColumn(['estimated_time_min', 'estimated_time_max']);
        });
    }
};