<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{


    public function up()
    {
        Schema::table('missing_pet_reports', function (Blueprint $table) {
            $table->string('slug')->nullable()->after('report_number');
        });

        // Generate slugs for existing records
        $reports = \App\Models\MissingPetReport::all();
        foreach ($reports as $report) {
            $report->slug = Str::slug($report->pet_name . ' ' . $report->report_number);
            $counter = 1;
            $originalSlug = $report->slug;
            while (\App\Models\MissingPetReport::where('slug', $report->slug)->where('id', '!=', $report->id)->exists()) {
                $report->slug = $originalSlug . '-' . $counter;
                $counter++;
            }
            $report->save();
        }

        Schema::table('missing_pet_reports', function (Blueprint $table) {
            $table->string('slug')->nullable(false)->change();
            $table->unique('slug');
        });
    }

    public function down()
    {
        Schema::table('missing_pet_reports', function (Blueprint $table) {
            $table->dropUnique(['slug']);
            $table->dropColumn('slug');
        });
    }
};
