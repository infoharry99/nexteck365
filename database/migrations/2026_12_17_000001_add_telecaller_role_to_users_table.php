<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('super_admin', 'business_admin', 'business_viewer', 'telecaller') NOT NULL DEFAULT 'business_admin'");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('super_admin', 'business_admin', 'business_viewer') NOT NULL DEFAULT 'business_admin'");
    }
};
