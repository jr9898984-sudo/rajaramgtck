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
        'is_active',
    ];
    public function state()
    {
        return $this->belongsTo(State::class, 'state_id', 'id');
    }
    public function formPrefixMapping()
    {
        return $this->hasOne(FormPrefixMapping::class, 'form_prefix', 'form_prefix');
    }
    

}
