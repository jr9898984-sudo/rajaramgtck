<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SalaryComponentsModel extends Model
{
    protected $table = 'salary_components';

    protected $primaryKey = 'salary_component_id';

    // Specify which attributes can be mass-assigned
    protected $fillable = ['payroll_id','component_type', 'amount'];

}
