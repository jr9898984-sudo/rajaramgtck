<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddEmpPersonalDetailsIdToContactDetailTable extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('contact_detail', function (Blueprint $table) {
            // Check if the column doesn't exist before adding it
            if (!Schema::hasColumn('contact_detail', 'emp_personal_details_id')) {
                $table->unsignedBigInteger('emp_personal_details_id')->after('contact_id'); 

                // Add foreign key if necessary
                $table->foreign('emp_personal_details_id')
                      ->references('emp_per_id')
                      ->on('employee_personal_details')
                      ->onDelete('cascade');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('contact_detail', function (Blueprint $table) {
            // Drop the foreign key if it exists
            if (Schema::hasColumn('contact_detail', 'emp_personal_details_id')) {
                $table->dropForeign(['emp_personal_details_id']);
                $table->dropColumn('emp_personal_details_id');
            }
        });
    }
}
