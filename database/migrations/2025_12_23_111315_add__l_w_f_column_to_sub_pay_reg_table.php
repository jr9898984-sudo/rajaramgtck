<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('sub_pay_reg', function (Blueprint $table) {

            if (!Schema::hasColumn('sub_pay_reg', 'LWF')) {
                // Column does not exist → create it
                $table->decimal('LWF', 10, 2)->default(0)->after('CONV');
            } else {
                // Column exists → optional update logic (no schema change needed usually)
                // Example: ensure default value
                Schema::table('sub_pay_reg', function (Blueprint $table) {
                    $table->decimal('LWF', 10, 2)->default(0)->change();
                });
            }

        });
    }

    public function down()
    {
        Schema::table('sub_pay_reg', function (Blueprint $table) {
            if (Schema::hasColumn('sub_pay_reg', 'LWF')) {
                $table->dropColumn('LWF');
            }
        });
    }
};
