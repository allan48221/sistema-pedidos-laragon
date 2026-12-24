<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('stores', function (Blueprint $table) {
            // dentro de up()
Schema::table('stores', fn (Blueprint $table) => $table->timestamp('payment_warning_started_at')->nullable());
            //
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('stores', function (Blueprint $table) {

// dentro de down()
Schema::table('stores', fn (Blueprint $table) => $table->dropColumn('payment_warning_started_at'));
            //
        });
    }
};
