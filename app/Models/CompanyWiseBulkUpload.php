<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CompanyWiseBulkUpload extends Model
{
    protected $table = 'bulk_submit_documents';

    // Specify the primary key
    protected $primaryKey = 'id';

    protected $fillable = ['company_id',
     'entity_id',
     'branch_id',
     'state_id',
     'document_type',
     'document_file_path',
     'month_year','status'];
}
