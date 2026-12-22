<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('delivery_zones', function (Blueprint $table) {
            $table->string('type', 20)->default('circle')->after('color'); // 'circle' | 'polygon'
            $table->decimal('center_latitude', 10, 7)->nullable()->after('type');
            $table->decimal('center_longitude', 10, 7)->nullable()->after('center_latitude');
            $table->longText('points')->nullable()->after('center_longitude'); // json: [[lat,lng], ...]
        });

        // radius_meters só é obrigatório pra zonas do tipo círculo agora
        Schema::table('delivery_zones', function (Blueprint $table) {
            $table->unsignedInteger('radius_meters')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('delivery_zones', function (Blueprint $table) {
            $table->dropColumn(['type', 'center_latitude', 'center_longitude', 'points']);
            $table->unsignedInteger('radius_meters')->nullable(false)->change();
        });
    }
};