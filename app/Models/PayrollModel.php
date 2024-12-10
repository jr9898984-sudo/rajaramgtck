<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PayrollModel extends Model
{
    protected $table = 'payrolls';

    protected $primaryKey = 'payroll_id';

    // Specify which attributes can be mass-assigned
    protected $fillable = ['employee_id','payroll_month', 'gross_salary', 'deductions', 'net_salary','pay_date'];
}
