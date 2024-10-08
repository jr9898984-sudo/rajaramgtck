<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateStatesTable extends Migration
{
    public function up()
    {
        Schema::create('states', function (Blueprint $table) {
            $table->id(); // Auto-incrementing primary key 'id'
            $table->foreignId('zone_id')->constrained('zones')->onDelete('cascade'); // Foreign key referencing zones
            $table->string('state_name'); // Name of the state
            $table->integer('is_active')->default(1); // New column to indicate if the zone is active (0 = inactive, 1 = active)
            $table->timestamps(); // Created and updated timestamps
        });
    }

    public function down()
    {
        Schema::dropIfExists('states'); // Drop the states table if rolling back
    }
}
