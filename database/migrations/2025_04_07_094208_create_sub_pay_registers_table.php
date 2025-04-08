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
        if (!Schema::hasTable('sub_pay_registers')) {
            Schema::create('sub_pay_registers', function (Blueprint $table) {
                $table->id();
                $table->string('employee_id');
                $table->float('basic')->nullable();
                $table->float('hra')->nullable();
                $table->float('esi')->nullable();
                $table->float('pf')->nullable();
                $table->float('pt')->nullable(); // Professional Tax
                $table->float('salary_advance')->nullable();
                $table->float('net_payable')->nullable();
                $table->boolean('is_active')->default(1);
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sub_pay_registers');
    }
};
