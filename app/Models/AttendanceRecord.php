<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AttendanceRecord extends Model
{
    protected $table = 'emp_attendance_records';

    protected $primaryKey = 'emp_attendance_record_id';

    // Specify which attributes can be mass-assigned
    protected $fillable = ['employee_id','date', 'branch_entity_id', 'check_in', 'check_out', 'status'];
}
