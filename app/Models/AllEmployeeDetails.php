<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AllEmployeeDetails extends Model
{
    use HasFactory;

    protected $table = 'all_employee_details';

    protected $primaryKey = 'id';

    protected $fillable = [
        'company_id',
        'company_entity_id',
        'branch_entity_id',
        'common_id_emp_details',
        'phonenumber',
        'date_of_birth',
        'name',
        'email',
        'designation',
        'employment_status',
        'joined_date',
        'is_active',
    ];
}
