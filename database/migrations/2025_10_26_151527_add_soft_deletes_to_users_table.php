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
        Schema::table('users', function (Blueprint $table) {
            // 1. Add soft deletes column only if it doesn't exist
            if (!Schema::hasColumn('users', 'deleted_at')) {
                $table->softDeletes()->after('updated_at');
            }
        });

        Schema::table('users', function (Blueprint $table) {
            // 2. Drop unique constraints and add indexes

            // Drop username unique constraint if it exists
            $usernameIndexes = DB::select("SHOW INDEX FROM users WHERE Column_name = 'username' AND Key_name = 'users_username_unique'");
            if (count($usernameIndexes) > 0) {
                $table->dropUnique(['username']);
            }

            // Drop email unique constraint if it exists
            $emailIndexes = DB::select("SHOW INDEX FROM users WHERE Column_name = 'email' AND Key_name = 'users_email_unique'");
            if (count($emailIndexes) > 0) {
                $table->dropUnique(['email']);
            }

            // Add composite indexes only if they don't exist
            $existingIndexes = collect(DB::select("SHOW INDEX FROM users"))->pluck('Key_name')->toArray();

            if (!in_array('users_email_deleted_at_index', $existingIndexes)) {
                $table->index(['email', 'deleted_at']);
            }

            if (!in_array('users_username_deleted_at_index', $existingIndexes)) {
                $table->index(['username', 'deleted_at']);
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Drop the composite indexes if they exist
            $existingIndexes = collect(DB::select("SHOW INDEX FROM users"))->pluck('Key_name')->toArray();

            if (in_array('users_email_deleted_at_index', $existingIndexes)) {
                $table->dropIndex(['email', 'deleted_at']);
            }

            if (in_array('users_username_deleted_at_index', $existingIndexes)) {
                $table->dropIndex(['username', 'deleted_at']);
            }

            // Restore the unique constraints
            $emailIndexes = DB::select("SHOW INDEX FROM users WHERE Column_name = 'email' AND Key_name = 'users_email_unique'");
            if (count($emailIndexes) == 0) {
                $table->unique('email');
            }

            $usernameIndexes = DB::select("SHOW INDEX FROM users WHERE Column_name = 'username' AND Key_name = 'users_username_unique'");
            if (count($usernameIndexes) == 0) {
                $table->unique('username');
            }
        });

        Schema::table('users', function (Blueprint $table) {
            // Remove soft deletes column if it exists
            if (Schema::hasColumn('users', 'deleted_at')) {
                $table->dropSoftDeletes();
            }
        });
    }
};
