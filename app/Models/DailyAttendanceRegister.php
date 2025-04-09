<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DailyAttendanceRegister extends Model
{
    protected $table = 'daily_attendance_register'; // Table name
    protected $primaryKey = 'id'; // Primary key column

    // Specify which attributes can be mass-assigned
    protected $fillable = [
        'employee_id',
        'attendance_date',
        'attendance_status',
    ];
}
