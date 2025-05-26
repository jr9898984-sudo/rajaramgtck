<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UnpaidAccumulation extends Model
{
    use HasFactory;

    protected $primaryKey = 'unpaid_accumulation_id';

    protected $fillable = [
        'employee_id',
        'unpaid_emp_details',
        'unpaid_monthly_start_date',
        'unpaid_monthly_end_date',
        'is_active',
        'branch_entity_id',
    ];

 
}
