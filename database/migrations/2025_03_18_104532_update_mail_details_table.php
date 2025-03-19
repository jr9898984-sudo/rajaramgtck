<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up() {
        Schema::table('mail_details', function (Blueprint $table) {
            // Check if the column does not exist before adding it
            if (!Schema::hasColumn('mail_details', 'from_address')) {
                $table->string('from_address')->nullable();
            }

            // Changing sending_mail column to string
            $table->string('sending_mail')->change();

            // Dropping specified columns if they exist
            if (Schema::hasColumn('mail_details', 'company_id')) {
                $table->dropColumn('company_id');
            }
            if (Schema::hasColumn('mail_details', 'entity_id')) {
                $table->dropColumn('entity_id');
            }
            if (Schema::hasColumn('mail_details', 'branch_id')) {
                $table->dropColumn('branch_id');
            }
        });
    }

    public function down() {
        Schema::table('mail_details', function (Blueprint $table) {
            // Check if column exists before dropping
            if (Schema::hasColumn('mail_details', 'from_address')) {
                $table->dropColumn('from_address');
            }

            // Reverting sending_mail column to text
            $table->text('sending_mail')->change();

            // Re-adding dropped columns if needed
            if (!Schema::hasColumn('mail_details', 'company_id')) {
                $table->unsignedBigInteger('company_id')->nullable();
            }
            if (!Schema::hasColumn('mail_details', 'entity_id')) {
                $table->unsignedBigInteger('entity_id')->nullable();
            }
            if (!Schema::hasColumn('mail_details', 'branch_id')) {
                $table->unsignedBigInteger('branch_id')->nullable();
            }
        });
    }
};
