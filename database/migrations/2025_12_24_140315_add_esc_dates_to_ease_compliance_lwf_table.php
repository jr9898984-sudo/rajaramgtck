<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::table('ease_compliance_lwf', function (Blueprint $table) {

            if (!Schema::hasColumn('ease_compliance_lwf', 'esc_start_date')) {
                $table->date('esc_start_date')->nullable()->after('branch_entity_id');
            }

            if (!Schema::hasColumn('ease_compliance_lwf', 'esc_end_date')) {
                $table->date('esc_end_date')->nullable()->after('esc_start_date');
            }

        }); 
    }

    public function down()
    {
        Schema::table('ease_compliance_lwf', function (Blueprint $table) {

            if (Schema::hasColumn('ease_compliance_lwf', 'esc_start_date')) {
                $table->dropColumn('esc_start_date');
            }

            if (Schema::hasColumn('ease_compliance_lwf', 'esc_end_date')) {
                $table->dropColumn('esc_end_date');
            }

        }); 
    }
};
