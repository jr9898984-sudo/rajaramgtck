<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StateWiseRegisterOption extends Model
{
    protected $table = 'state_wise_register_option';

    protected $fillable = [
    'state_id',
    // unified form/register metadata
    'html_form_name',
    'directory_name',
    'view_file_name',
    'function_url_name',
    'bulkss3pdfsave_functions',
    'occurrence',
    // legacy columns kept (if still present)
    'register_name',
    'register_prefix',
    'description',
    'is_active'
    ];

    // Treat state_id==0 as global/all states
    public function state()
    {
        return $this->belongsTo(State::class, 'state_id');
    }
}
