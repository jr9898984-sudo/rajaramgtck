<?php




use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Check if FK exists before dropping
        $fkExists = DB::table('information_schema.TABLE_CONSTRAINTS')
            ->where('CONSTRAINT_SCHEMA', DB::getDatabaseName())
            ->where('TABLE_NAME', 'ease_compliance_lwf')
            ->where('CONSTRAINT_NAME', 'ease_compliance_lwf_employee_id_foreign')
            ->exists();

        if ($fkExists) {
            Schema::table('ease_compliance_lwf', function (Blueprint $table) {
                $table->dropForeign('ease_compliance_lwf_employee_id_foreign');
            });
        }
    }

    public function down(): void
    {
        // optional: restore FK if needed
    }
};
