// Create migration: php artisan make:migration add_details_to_missing_pet_reports_table
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('missing_pet_reports', function (Blueprint $table) {
            $table->string('pet_age')->nullable()->after('pet_name');
            $table->enum('pet_sex', ['male', 'female', 'unknown'])->default('unknown')->after('pet_age');
            $table->string('pet_breed')->nullable()->after('pet_sex');
            $table->string('pet_color')->nullable()->after('pet_breed');
        });
    }

    public function down()
    {
        Schema::table('missing_pet_reports', function (Blueprint $table) {
            $table->dropColumn(['pet_age', 'pet_sex', 'pet_breed', 'pet_color']);
        });
    }
};
