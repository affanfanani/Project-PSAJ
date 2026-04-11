<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Ensure 'nonaktif' is an allowed value for users.status
        DB::statement("ALTER TABLE `users` MODIFY `status` ENUM('pending','aktif','nonaktif') NOT NULL DEFAULT 'pending'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // revert to original set (if needed)
        DB::statement("ALTER TABLE `users` MODIFY `status` ENUM('pending','aktif') NOT NULL DEFAULT 'pending'");
    }
};
