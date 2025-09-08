<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasColumn('state_wise_forms', 'occurrence')) {
            Schema::table('state_wise_forms', function (Blueprint $table) {
                $table->enum('occurrence', ['monthly','quarterly','half_yearly','yearly'])
                      ->nullable()
                      ->after('bulkss3pdfsave_functions');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('state_wise_forms', 'occurrence')) {
            Schema::table('state_wise_forms', function (Blueprint $table) {
                $table->dropColumn('occurrence');
            });
        }
    }
};
