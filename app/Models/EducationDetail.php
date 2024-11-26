<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EducationDetail extends Model
{
    use HasFactory;

    protected $primaryKey = 'education_id';

    protected $table = 'emp_education_details';

    // Auto-incrementing primary key (default is true, so can be omitted)
    public $incrementing = true;

    // Fillable fields
    protected $fillable = [
        'employee_personal_id',
        'degree_name',
        'college_name',
        'branch_name',
        'degree_joining_date',
        'degree_ending_date',
        'degree_status',
        'cgpa',
        'education_doc_path',
        'is_active',// Ensure this is included

    ];
}
