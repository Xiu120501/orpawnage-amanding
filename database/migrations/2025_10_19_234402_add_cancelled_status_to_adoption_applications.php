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
        Schema::table('adoption_applications', function (Blueprint $table) {
            $table->enum('status', [
                'to be confirmed',
                'confirmed',
                'to be scheduled',
                'adoption on-going',
                'picked up',
                'rejected',
                'cancelled',
                'archived'
            ])->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('adoption_applications', function (Blueprint $table) {
            $table->enum('status', [
                'to be confirmed',
                'confirmed',
                'to be scheduled',
                'adoption on-going',
                'picked up',
                'rejected',
                'archived'
            ])->change();
        });
    }
};
