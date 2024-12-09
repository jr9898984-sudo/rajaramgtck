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
        Schema::create('all_employees', function (Blueprint $table) {
            $table->id(); // auto-incrementing primary key for employees

            // Foreign keys for company, entity, and branch
            $table->integer('company_id');
            $table->integer('company_entity_id');
            $table->integer('branch_entity_id');

            // Other employee-related columns
            $table->string('name');
            $table->string('email')->unique();
            $table->string('designation');
            $table->enum('employment_status', ['Active', 'On Leave', 'Terminated'])->default('Active');
            $table->date('joined_date');
            $table->integer('is_active')->default(1);

     
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('all_employees');
    }
};
