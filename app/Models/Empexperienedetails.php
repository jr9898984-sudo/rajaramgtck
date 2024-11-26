<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Empexperienedetails extends Model
{
    use HasFactory;
    protected $table = 'emp_experience_details';
    protected $primaryKey = 'exp_id';
    protected $fillable = [
        'exp_id',
        'company_name',
        'employee_personal_id',
        'job_title',
        'date_of_joining',
        'date_of_relieving',
        'pincode',
        'state_id',
        'city_id',
        'exp_doc_path',
        'is_active',// Ensure this is included

    ];
}
