<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Add 'files' column if not exists
        if (!Schema::hasColumn('tasks', 'files')) {
            Schema::table('tasks', function (Blueprint $table) {
                $table->json('files')->nullable()->after('comments');
            });
        }
        
        // 2. Modify status ENUM to include all needed values
        DB::statement("ALTER TABLE tasks MODIFY COLUMN status ENUM('todo', 'assigned', 'in_progress', 'pending_approval', 'done', 'rejected') NOT NULL DEFAULT 'todo'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Remove files column
        if (Schema::hasColumn('tasks', 'files')) {
            Schema::table('tasks', function (Blueprint $table) {
                $table->dropColumn('files');
            });
        }
        
        // Revert status ENUM (optional)
        DB::statement("ALTER TABLE tasks MODIFY COLUMN status ENUM('todo', 'assigned', 'in_progress', 'pending_approval', 'done') NOT NULL DEFAULT 'todo'");
    }
};
