<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MonthlyAttendanceRecord extends Model
{
    use HasFactory;

    protected $table = 'monthly_attendance_records'; // Table name

    protected $primaryKey = 'id'; // Default is 'id' so this is optional
    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = [
        'branch_code',
        'monthly_start_date',
        'monthly_end_date',
        'employee_id',
        'eages_fixed_including_vda',
        'absent',
        'present',
        'leaves',
        'holiday',
        'no_of_payable_days',
        'total_ot_hours_worked',
        'carry_forward_leave',
        'remarks',
        'ot_from_time',
        'ot_to_time',
        'date_of_application',
        'date_of_application_status',
        'leave_due_at_beginning_of_year',
        'is_active',
        'branch_entity_id',

    ];

    protected $casts = [
        'monthly_start_date' => 'date',
        'monthly_end_date'   => 'date',
        'date_of_application' => 'date',
        'ot_from_time'        => 'datetime:H:i:s',
        'ot_to_time'          => 'datetime:H:i:s',
    ];
}
