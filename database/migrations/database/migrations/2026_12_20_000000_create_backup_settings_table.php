<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('backup_settings', function (Blueprint $table) {
            $table->id();
            $table->string('frequency', 10)->default('daily'); // off, daily, weekly, monthly
            $table->string('time', 5)->default('03:00');
            $table->unsignedTinyInteger('weekday')->default(1);   // 0 = domingo
            $table->unsignedTinyInteger('month_day')->default(1); // 1 a 28
            $table->unsignedTinyInteger('keep')->default(14);     // quantos backups manter
            $table->timestamp('last_run_at')->nullable();
            $table->string('last_status', 10)->nullable();
            $table->text('last_message')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('backup_settings');
    }
};