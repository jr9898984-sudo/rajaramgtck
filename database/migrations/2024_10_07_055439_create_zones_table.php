<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateZonesTable extends Migration
{
    public function up()
    {
        Schema::create('zones', function (Blueprint $table) {
            $table->id(); // Auto-incrementing primary key 'id'
            $table->string('zone_name'); // Name of the zone
            $table->integer('is_active')->default(1); // New column to indicate if the zone is active (0 = inactive, 1 = active)
            $table->timestamps(); // Created and updated timestamps
        });
    }

    public function down()
    {
        Schema::dropIfExists('zones'); // Drop the zones table if rolling back
    }
}
