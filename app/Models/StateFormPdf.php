<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StateFormPdf extends Model
{
    // Define the table name if it is NOT the default "state_form_pdfs"
    protected $table = 'state_form_pdfs'; // replace with your actual table name if different

    protected $fillable = [
        'user_id',
        'company_id',
        'entity_id',
        'branch_id',
        'state_id',
        'form_name',
        'pdf_path',
        'month',
        'year',
        'created_at',
        'updated_at',
    ];
}
