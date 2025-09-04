<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class leave_management extends Model
{


    public $timestamps = true;
    protected $table = 'leave_management';
    protected $primaryKey = 'leave_id';
    protected $fillable = ['employee_id ', 'leave_type', 'start_date', 'end_date', 'approval_status',  'is_active'];

    public function employee()
    {
        return $this->belongsTo(Employee::class, 'employee_id', 'employee_personal_id');
    }
}
