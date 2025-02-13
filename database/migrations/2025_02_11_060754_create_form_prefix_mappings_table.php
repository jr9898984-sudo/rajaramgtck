<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('form_prefix_mappings', function (Blueprint $table) {
            $table->id(); // Auto-increment primary key
            $table->string('form_prefix')->unique();
            $table->string('directory_name');
            $table->integer('is_active')->default(1); // Default to active
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('form_prefix_mappings');
    }
};
