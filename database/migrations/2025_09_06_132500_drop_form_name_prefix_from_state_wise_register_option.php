<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('state_wise_register_option', function (Blueprint $table) {
            if (Schema::hasColumn('state_wise_register_option','form_name')) {
                $table->dropColumn('form_name');
            }
            if (Schema::hasColumn('state_wise_register_option','form_prefix')) {
                $table->dropColumn('form_prefix');
            }
        });
    }

    public function down(): void
    {
        Schema::table('state_wise_register_option', function (Blueprint $table) {
            if (!Schema::hasColumn('state_wise_register_option','form_name')) {
                $table->string('form_name')->nullable()->after('state_id');
            }
            if (!Schema::hasColumn('state_wise_register_option','form_prefix')) {
                $table->string('form_prefix',255)->nullable()->after('form_name');
            }
        });
    }
};
