<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE invoices MODIFY COLUMN series ENUM('FAC', 'FS', 'ALB', 'REC', 'PRE') NOT NULL DEFAULT 'FAC'");
        }
    }

    public function down(): void
    {
        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE invoices MODIFY COLUMN series ENUM('FAC', 'FS', 'REC', 'PRE') NOT NULL DEFAULT 'FAC'");
        }
    }
};
