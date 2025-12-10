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
    public function up()
    {
        Schema::table('adoption_applications', function (Blueprint $table) {
            $table->string('occupation')->after('citizenship')->nullable();
        });

        // Update existing records with random occupations
        $occupations = [
            'Real Estate Agent',
            'Work From Home',
            'LGU',
            'Teacher',
            'Call Center Agent',
            'College Instructor',
            'Admin Assistant',
            'Receptionist',
            'Consultant',
            'Employee',
            'Government Employee',
            'Data Encoder',
            'IT Specialist',
            'BPO (WFH)',
        ];

        $applications = DB::table('adoption_applications')->whereNull('occupation')->get();

        foreach ($applications as $application) {
            DB::table('adoption_applications')
                ->where('id', $application->id)
                ->update(['occupation' => $occupations[array_rand($occupations)]]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down()
    {
        Schema::table('adoption_applications', function (Blueprint $table) {
            $table->dropColumn('occupation');
        });
    }
};
