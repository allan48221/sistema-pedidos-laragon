
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("
            ALTER TABLE orders
            MODIFY COLUMN type
            ENUM('delivery', 'local', 'pickup')
            NOT NULL DEFAULT 'delivery'
        ");
    }

    public function down(): void
    {
        DB::statement("
            ALTER TABLE orders
            MODIFY COLUMN type
            ENUM('delivery', 'local')
            NOT NULL DEFAULT 'delivery'
        ");
    }
};
