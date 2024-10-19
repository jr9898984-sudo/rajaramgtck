<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddEmpPersonalDetailsIdToEmpContactInfoTable extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('emp_contact_info', function (Blueprint $table) {
            // Add the new column
            $table->unsignedBigInteger('emp_personal_details_id')->after('con_id');

            // Optionally add the foreign key constraint
            $table->foreign('emp_personal_details_id')
                  ->references('emp_per_id')
                  ->on('employee_personal_details') // Change this to your actual personal details table name
                  ->onDelete('cascade'); // Handle deletion behavior
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('emp_contact_info', function (Blueprint $table) {
            $table->dropForeign(['emp_personal_details_id']); // Drop foreign key constraint
            $table->dropColumn('emp_personal_details_id'); // Drop the column
        });
    }
}
