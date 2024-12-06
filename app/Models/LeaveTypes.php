<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LeaveTypes extends Model
{
    protected $table = 'leave_types';

    // Specify the primary key (optional if it's 'id')
    protected $primaryKey = 'leavetype_id';

    // Disable timestamps if not needed (optional)
    public $timestamps = true;
    
    // Specify fillable attributes
    protected $fillable = [
        'leave_type_names ',
        'company_id	',
        'company_entity_id',
        'branch_entity_id',
        'is_active',
    ];
}
