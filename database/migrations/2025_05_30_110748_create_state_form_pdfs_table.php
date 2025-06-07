<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateStateFormPdfsTable extends Migration
{
    public function up()
    {
        Schema::create('state_form_pdfs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->unsignedBigInteger('company_id');
            $table->unsignedBigInteger('entity_id');
            $table->unsignedBigInteger('branch_id');
            $table->unsignedBigInteger('state_id');
            $table->string('form_name');
            $table->string('pdf_path');
            $table->unsignedTinyInteger('month');
            $table->unsignedSmallInteger('year');
            $table->timestamps();

            // Add indexes if needed
            $table->index(['company_id', 'entity_id', 'branch_id', 'state_id']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('state_form_pdfs');
    }
}
