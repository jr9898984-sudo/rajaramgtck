<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ModifyEmpContactInfoTable extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('emp_contact_info', function (Blueprint $table) {
            // Check if the column already exists before adding it
            if (!Schema::hasColumn('emp_contact_info', 'mobile_number')) {
                $table->string('mobile_number')->nullable(); // Make mobile_number nullable
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('emp_contact_info', function (Blueprint $table) {
            if (Schema::hasColumn('emp_contact_info', 'mobile_number')) {
                $table->dropColumn('mobile_number'); // Drop the column if it exists
            }
        });
    }
}
