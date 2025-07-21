<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::table('monthly_attendance_records', function (Blueprint $table) {
            $table->integer('is_active')->default(1);
            $table->integer('branch_entity_id')->nullable();
        });
    }

    public function down()
    {
        Schema::table('monthly_attendance_records', function (Blueprint $table) {
            $table->dropColumn(['is_active', 'branch_entity_id']);
        });
    }
};
