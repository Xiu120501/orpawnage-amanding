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
    // For MySQL, we need to use raw SQL to modify ENUM
    DB::statement("ALTER TABLE bug_reports MODIFY COLUMN status ENUM('pending', 'in_progress', 'resolved', 'archived') NOT NULL DEFAULT 'pending'");
  }

  /**
   * Reverse the migrations.
   */
  public function down(): void
  {
    // Remove 'archived' from the ENUM
    DB::statement("ALTER TABLE bug_reports MODIFY COLUMN status ENUM('pending', 'in_progress', 'resolved') NOT NULL DEFAULT 'pending'");

    // Set any archived reports back to resolved before removing the enum value
    DB::table('bug_reports')
      ->where('status', 'archived')
      ->update(['status' => 'resolved']);
  }
};
