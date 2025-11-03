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
        Schema::table('animal_abuse_reports', function (Blueprint $table) {
            // Add admin_name column to track which admin is handling the case
            $table->string('admin_name')->nullable()->after('admin_notes');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('animal_abuse_reports', function (Blueprint $table) {
            // Remove admin_name column
            $table->dropColumn('admin_name');
        });
    }
};
