<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if(!Schema::hasTable('state_wise_register_option')){
            Schema::create('state_wise_register_option', function (Blueprint $table) {
                $table->bigIncrements('id');
                // 0 => all states, else references states.id (no FK constraint to allow 0 sentinel)
                $table->unsignedBigInteger('state_id')->default(0)->index();
                $table->string('register_name');
                $table->string('register_prefix', 50)->nullable();
                $table->string('description')->nullable();
                $table->tinyInteger('is_active')->default(1)->index();
                $table->timestamps();
                $table->index(['state_id','is_active']);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('state_wise_register_option');
    }
};
