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
            $table->enum('pet_species', ['cat', 'dog', 'other'])->default('other')->after('pet_sex');
        });
    }

    public function down()
    {
        Schema::table('missing_pet_reports', function (Blueprint $table) {
            $table->dropColumn(['pet_species']);
        });
    }
};
