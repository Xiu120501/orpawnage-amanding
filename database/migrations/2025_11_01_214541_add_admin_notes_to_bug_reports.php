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
        Schema::table('bug_reports', function (Blueprint $table) {
            // Add admin_notes column if it doesn't exist
            if (!Schema::hasColumn('bug_reports', 'admin_notes')) {
                $table->json('admin_notes')->nullable()->after('status');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bug_reports', function (Blueprint $table) {
            if (Schema::hasColumn('bug_reports', 'admin_notes')) {
                $table->dropColumn('admin_notes');
            }
        });
    }
};
