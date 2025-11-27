<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StateWiseAllForms extends Model
{
    //


    protected $table = 'state_wise_forms'; // Specify the table name

    protected $fillable = [
        'form_name',
        'state_id',
        'form_prefix',
        'html_form_name',
        'directory_name',
        'is_active',
        'view_file_name',
        'function_url_name',
    'bulkss3pdfsave_functions',
    'occurrence',
    'paper_size',
    'orientation'

    ];
    public function state()
    {
        return $this->belongsTo(State::class, 'state_id', 'id');
    }



}
