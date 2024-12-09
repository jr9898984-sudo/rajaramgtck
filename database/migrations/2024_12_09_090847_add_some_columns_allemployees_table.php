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
        Schema::table('all_employees', function (Blueprint $table) {
            $table->string('common_id_emp_details'); // Changed 'comman_id_emp_details' to 'common_id_emp_details'
            $table->string('phonenumber')->unique();
            $table->date('date_of_birth'); // Changed from string to date type

            // Add foreign keys if necessary
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('all_employees', function (Blueprint $table) {
            $table->dropColumn('common_id_emp_details');
            $table->dropColumn('phonenumber');
            $table->dropColumn('date_of_birth');
            $table->dropTimestamps();
        });
    }
};
