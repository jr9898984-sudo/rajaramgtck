<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StateWiseForm extends Model
{
    protected $table = 'state_wise_forms';
    protected $fillable = [
        'state_id',
        'form_name',
        'description',
        'is_active',
    ];

    public function state()
    {
        return $this->belongsTo(State::class, 'state_id');
    }
}
