<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AttendanceRegister extends Model
{
    protected $table = 'attendance_register';

    protected $primaryKey = 'attendance_reg_id';

    // Specify which attributes can be mass-assigned
    protected $fillable = ['employee_id','emp_details', 'monthly_start_date', 'monthly_end_date','branch_entity_id'];
}
