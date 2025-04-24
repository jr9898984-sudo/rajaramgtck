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
        Schema::table('state_wise_forms', function (Blueprint $table) {
            $table->string('bulkss3pdfsave_functions')->nullable(); // Add your new column here
        });
    }
    
    public function down()
    {
        Schema::table('state_wise_forms', function (Blueprint $table) {
            $table->dropColumn('bulkss3pdfsave_functions'); // Remove the column in case of rollback
        });
    }
    
};
