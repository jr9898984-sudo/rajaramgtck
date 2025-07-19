<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class RenameBarchindIdToBarchidInPdfRegistrationsTable extends Migration
{
    public function up()
    {
        Schema::table('pdf_registrations', function (Blueprint $table) {
            $table->renameColumn('barchind_id', 'branch_id');
        });
    }

    public function down()
    {
        Schema::table('pdf_registrations', function (Blueprint $table) {
            $table->renameColumn('branch_id', 'barchind_id');
        });
    }
}

