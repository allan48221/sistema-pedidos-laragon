<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('stores', function (Blueprint $table) {
            $table->boolean('auto_accept_local')->default(false)->after('auto_print_all_orders');
            $table->boolean('auto_accept_delivery')->default(false)->after('auto_accept_local');
            $table->boolean('auto_ready_enabled')->default(false)->after('auto_accept_delivery');
            $table->unsignedInteger('auto_ready_minutes_local')->nullable()->after('auto_ready_enabled');
            $table->unsignedInteger('auto_ready_minutes_delivery')->nullable()->after('auto_ready_minutes_local');
            $table->boolean('auto_assign_delivery_enabled')->default(false)->after('auto_ready_minutes_delivery');
            $table->foreignId('last_assigned_delivery_user_id')->nullable()->after('auto_assign_delivery_enabled')->constrained('users')->nullOnDelete();
            $table->unsignedInteger('stalled_alert_minutes')->nullable()->after('last_assigned_delivery_user_id');
        });
    }

    public function down(): void
    {
        Schema::table('stores', function (Blueprint $table) {
            $table->dropConstrainedForeignId('last_assigned_delivery_user_id');
            $table->dropColumn([
                'auto_accept_local',
                'auto_accept_delivery',
                'auto_ready_enabled',
                'auto_ready_minutes_local',
                'auto_ready_minutes_delivery',
                'auto_assign_delivery_enabled',
                'stalled_alert_minutes',
            ]);
        });
    }
};