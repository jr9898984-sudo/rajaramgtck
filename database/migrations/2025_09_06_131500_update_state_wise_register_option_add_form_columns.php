<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('state_wise_register_option', function (Blueprint $table) {
            if(!Schema::hasColumn('state_wise_register_option','form_name')){
                $table->string('form_name')->nullable()->after('state_id');
            }
            if(!Schema::hasColumn('state_wise_register_option','form_prefix')){
                $table->string('form_prefix',255)->nullable()->after('form_name');
            }
            if(!Schema::hasColumn('state_wise_register_option','html_form_name')){
                $table->string('html_form_name')->nullable()->after('form_prefix');
            }
            if(!Schema::hasColumn('state_wise_register_option','directory_name')){
                $table->string('directory_name')->nullable()->after('html_form_name');
            }
            if(!Schema::hasColumn('state_wise_register_option','view_file_name')){
                $table->string('view_file_name')->nullable()->after('directory_name');
            }
            if(!Schema::hasColumn('state_wise_register_option','function_url_name')){
                $table->string('function_url_name')->nullable()->after('view_file_name');
            }
            if(!Schema::hasColumn('state_wise_register_option','bulkss3pdfsave_functions')){
                $table->string('bulkss3pdfsave_functions')->nullable()->after('function_url_name');
            }
            if(!Schema::hasColumn('state_wise_register_option','occurrence')){
                $table->enum('occurrence',['monthly','quarterly','half_yearly','yearly'])->nullable()->after('bulkss3pdfsave_functions');
            }
        });

        // Data backfill: move existing register_name/register_prefix into new columns if present
        if(Schema::hasColumn('state_wise_register_option','register_name')){
            DB::table('state_wise_register_option')->whereNull('form_name')->update([
                'form_name' => DB::raw('register_name')
            ]);
        }
        if(Schema::hasColumn('state_wise_register_option','register_prefix')){
            DB::table('state_wise_register_option')->whereNull('form_prefix')->update([
                'form_prefix' => DB::raw('register_prefix')
            ]);
        }

        // Optionally drop old columns (keep for safety now) – uncomment to drop later
        // Schema::table('state_wise_register_option', function (Blueprint $table) {
        //     if(Schema::hasColumn('state_wise_register_option','register_name')) $table->dropColumn('register_name');
        //     if(Schema::hasColumn('state_wise_register_option','register_prefix')) $table->dropColumn('register_prefix');
        //     if(Schema::hasColumn('state_wise_register_option','description')) $table->dropColumn('description');
        // });
    }

    public function down(): void
    {
        Schema::table('state_wise_register_option', function (Blueprint $table) {
            foreach(['form_name','form_prefix','html_form_name','directory_name','view_file_name','function_url_name','bulkss3pdfsave_functions','occurrence'] as $col){
                if(Schema::hasColumn('state_wise_register_option',$col)){
                    $table->dropColumn($col);
                }
            }
        });
    }
};
