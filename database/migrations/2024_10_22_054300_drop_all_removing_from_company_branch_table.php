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
        Schema::table('company_branch', function (Blueprint $table) {
            $table->dropColumn('registered_office_address');
            $table->dropColumn('number_of_states');
            $table->dropColumn('number_of_branch_offices');
            $table->dropColumn('gst_number');
            $table->dropColumn('pf_code_number');
            $table->dropColumn('pan');
            $table->dropColumn('lin_number');
            $table->dropColumn('tan');
            $table->dropColumn('incorporation_date');
            $table->dropColumn('number_of_employees');
            $table->dropColumn('number_of_contractors');
            $table->dropColumn('number_of_contract_employees');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('company_branch', function (Blueprint $table) {
            //
        });
    }
};
