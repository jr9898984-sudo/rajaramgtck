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
        Schema::create('leave_policies', function (Blueprint $table) {
            $table->id('policy_id'); // Primary Key
            $table->integer('company_id');
            $table->string('leave_type', 50); // Type of leave
            $table->integer('allowed_days_per_year'); // Allowed days per year
            $table->integer('carry_over_days')->nullable(); // Carry-over days
            $table->integer('is_active')->default(1);
            $table->timestamps();
    
        });
    }
    
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('leave_policies');
    }
};
