<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('company_wise_register', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('branch_id');
            $table->unsignedBigInteger('state_wise_register_option_id');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('company_wise_register');
    }
};
