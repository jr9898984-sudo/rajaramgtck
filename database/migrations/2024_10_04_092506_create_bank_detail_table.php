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
        Schema::create('bank_detail', function (Blueprint $table) {
            $table->increments('bank_id'); // Auto-incrementing primary key, no nullable
            $table->string('bank_name')->nullable(); // Bank Name
            $table->string('account_holder_name')->nullable(); // Account Holder Name (As per the proof submitted)
            $table->string('bank_account_number')->unique()->nullable(); // Bank Account Number (As per the proof submitted)
            $table->string('ifsc_code')->nullable(); // IFSC Code (As per the proof submitted)
            $table->timestamps(); // Automatically managed created_at and updated_at columns
        });
    }
 
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bank_detail');
    }
};
