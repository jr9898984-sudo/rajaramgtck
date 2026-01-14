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
        //
        Schema::table('pay_register', function (Blueprint $table) {
            $table->index('monthly_start_date', 'pay_register_monthly_start_date_idx');
            $table->index('monthly_end_date', 'pay_register_monthly_end_date_idx');
            $table->index('branch_entity_id', 'pay_register_branch_entity_id');
            $table->index('is_active', 'pay_register_is_active');


        });

         //
        Schema::table('monthly_attendance_records', function (Blueprint $table) {
            $table->index('monthly_end_date', 'monthly_attendance_records_monthly_end_date_idx');
        });

         Schema::table('pdf_registrations', function (Blueprint $table) {
            $table->index('branch_id', 'pdf_registrations_branch_id_idx');
            $table->index('formdate', 'pdf_registrations_formdate_idx');
            $table->index('todate', 'pdf_registrations_todate_idx');
            $table->index('is_active', 'pdf_registrations_is_active_idx');
            $table->index('formtype', 'pdf_registrations_formtype_idx');

        });

         Schema::table('company_branch', function (Blueprint $table) {
            $table->index('company_entity_id', 'company_branch_company_entity_id_idx');
            $table->index('company_id', 'company_branch_company_id_idx');
            $table->index('branch_category_id', 'company_branch_branch_category_id_idx');
            $table->index('branch_state_id', 'company_branch_branch_state_id_idx');
            $table->index('branch_city_id', 'company_branch_branch_city_id_idx');
            $table->index('is_active', 'company_branch_is_active_idx');

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
