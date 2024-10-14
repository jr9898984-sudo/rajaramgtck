<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class DropEmpPersonalDetailsIdFromContactDetailTable extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('contact_detail', function (Blueprint $table) {
            // Drop the column if it exists
            if (Schema::hasColumn('contact_detail', 'emp_personal_details_id')) {
                // Drop the foreign key constraint first
                $table->dropForeign(['emp_personal_details_id']); // Drop the foreign key constraint
                $table->dropColumn('emp_personal_details_id'); // Then drop the column
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('contact_detail', function (Blueprint $table) {
            // Restore the column in the down method
            $table->unsignedBigInteger('emp_personal_details_id')->after('contact_id');

            // Re-add the foreign key if needed
            $table->foreign('emp_personal_details_id')
                  ->references('emp_per_id')
                  ->on('employee_personal_details')
                  ->onDelete('cascade');
        });
    }
}
