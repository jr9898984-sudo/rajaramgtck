<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if(!Schema::hasTable('branch_feature_options')){
            Schema::create('branch_feature_options', function (Blueprint $table) {
                $table->id();
                $table->string('slug')->unique();
                $table->string('label');
                $table->string('category')->nullable();
                $table->text('description')->nullable();
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        }

        if(!Schema::hasTable('branch_feature_settings')){
            Schema::create('branch_feature_settings', function (Blueprint $table) {
                $table->id();
                // Assumption: primary key on branch entities table is branch_entity_id
                $table->unsignedBigInteger('branch_entity_id');
                $table->foreign('branch_entity_id')
                      ->references('branch_entity_id')
                      ->on('branch_entities')
                      ->onDelete('cascade');
                $table->foreignId('feature_option_id')
                      ->constrained('branch_feature_options')
                      ->cascadeOnDelete();
                $table->boolean('enabled')->default(true);
                $table->json('config')->nullable();
                $table->timestamps();
                $table->unique(['branch_entity_id','feature_option_id']);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('branch_feature_settings');
        Schema::dropIfExists('branch_feature_options');
    }
};
