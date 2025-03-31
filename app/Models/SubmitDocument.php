<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SubmitDocument extends Model
{
    //
    protected $table = 'submit_document';

    protected $fillable = [
        'document_table',
        'document_id',
        'document_type',
        'document_file_path'
    ];
}
