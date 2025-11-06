<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('surrender_applications', function (Blueprint $table) {
            // Add the new animal_type column with default value 'domestic'
            $table->enum('animal_type', ['domestic', 'wild_endangered_other'])
                ->default('domestic')
                ->after('citizenship');

            // Since we're changing the species field behavior, we might want to keep the existing data
            // but we'll handle the form logic separately
        });

        // Update existing records to have 'domestic' as animal_type since they were previously only cats/dogs
        DB::table('surrender_applications')->update(['animal_type' => 'domestic']);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('surrender_applications', function (Blueprint $table) {
            $table->dropColumn('animal_type');
        });
    }
};
