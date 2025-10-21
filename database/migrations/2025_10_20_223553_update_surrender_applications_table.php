<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('surrender_applications', function (Blueprint $table) {
            // Remove unused statuses and add completed status
            $table->json('admin_notes')->nullable()->after('animal_photos');
        });

        // Update existing records
        \App\Models\SurrenderApplication::where('status', 'to be scheduled')
            ->orWhere('status', 'surrender on-going')
            ->orWhere('status', 'picked up')
            ->update(['status' => 'completed']);
    }

    public function down()
    {
        Schema::table('surrender_applications', function (Blueprint $table) {
            $table->dropColumn('admin_notes');
        });
    }
};
