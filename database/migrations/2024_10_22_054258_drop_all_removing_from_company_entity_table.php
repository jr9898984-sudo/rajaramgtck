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
        Schema::table('company_entity', function (Blueprint $table) {
            //
            $table->dropColumn('company_type');
            $table->dropColumn('branch_address');
            $table->dropColumn('branch_code');
            $table->dropColumn('branch_name');
            $table->dropColumn('number_of_states');
            $table->dropColumn('entity_category');
            $table->dropColumn('number_of_employees');
            $table->dropColumn('number_of_contractors');
            $table->dropColumn('number_of_contract_employees');
            $table->dropColumn('nature_of_work');
            $table->dropColumn('number_of_branch_offices');
            


        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('company_entity', function (Blueprint $table) {
            //
        });
    }
};
