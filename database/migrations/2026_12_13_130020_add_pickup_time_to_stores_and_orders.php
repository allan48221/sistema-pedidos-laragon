<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('stores', function (Blueprint $table) {
            $table->unsignedSmallInteger('pickup_time_min')->nullable();
            $table->unsignedSmallInteger('pickup_time_max')->nullable();
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->unsignedSmallInteger('pickup_time_min')->nullable();
            $table->unsignedSmallInteger('pickup_time_max')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('stores', function (Blueprint $table) {
            $table->dropColumn(['pickup_time_min', 'pickup_time_max']);
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['pickup_time_min', 'pickup_time_max']);
        });
    }
};