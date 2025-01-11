<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateChildLabourTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('child_labour', function (Blueprint $table) {
            $table->id(); // Auto-incrementing primary key
            $table->integer('branch_entity_id'); // Name of the child
            $table->string('child_name'); // Name of the child
            $table->string('employer_name_address'); // Name and address of the employer
            $table->string('month_year'); // Month and year
            $table->string('father_name'); // Father's name
            $table->date('date_of_birth'); // Date of birth
            $table->string('permanent_address'); // Permanent address
            $table->date('date_of_joining'); // Date of joining in the establishment
            $table->string('daily_hours_of_work'); // Daily hours of work
            $table->string('nature_of_work'); // Nature of work employed
            $table->string('intervals_of_rest'); // Intervals of rest
            $table->decimal('wages_paid', 10, 2); // Wages paid (decimal for monetary values)
            $table->text('remarks')->nullable(); // Remarks (optional)
            $table->timestamps(); // Created and updated timestamps
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('child_labour');
    }
}
