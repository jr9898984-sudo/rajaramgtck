<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LeaveTypes extends Model
{
    protected $table = 'leave_types';
    // PK is 'id' by default
    public $timestamps = true;

    protected $fillable = [
        'name',
        'is_special',
    ];

    protected $casts = [
        'is_special' => 'boolean',
    ];

   
}
