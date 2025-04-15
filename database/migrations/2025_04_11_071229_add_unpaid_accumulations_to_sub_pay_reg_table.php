<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::table('sub_pay_reg', function (Blueprint $table) {
            $table->decimal('UNPAID_ACCUMULATIONS', 2)->nullable()->after('GRATUITY_AMOUNT'); // Replace 'last_column_name' with the actual column
        });
    }
    
    public function down()
    {
        Schema::table('sub_pay_reg', function (Blueprint $table) {
            $table->dropColumn('UNPAID_ACCUMULATIONS');
        });
    }
    
};
