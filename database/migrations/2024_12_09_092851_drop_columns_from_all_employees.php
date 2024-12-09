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
        // This will drop the entire 'all_employees' table
        Schema::dropIfExists('all_employees');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // This will recreate the 'all_employees' table
       
    }
};
