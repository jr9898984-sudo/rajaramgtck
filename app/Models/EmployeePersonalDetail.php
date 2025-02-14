<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmployeePersonalDetail extends Model 
{
    use HasFactory;

    // Specify the table name if it doesn't follow Laravel's naming conventions
    protected $table = 'employee_personal_details';

    // Specify the primary key
    protected $primaryKey = 'emp_per_id';

    // Specify which attributes are mass assignable
    protected $fillable = [
        'title',
        'first_name',
        'middle_name',
        'last_name',
        'date_of_birth',
        'place_of_birth',
        'gender',
        'father_name',
        'mother_name',
        'marital_status',
        'nationality',
        'blood_group',
        'physical_handicapped',
        'religion',
        'age',
        'spouse_name',
        'handicapped_doc_image_path',
        'is_active',
    ];

    // Enable or disable timestamps
    public $timestamps = true; // true by default, set to false if you don't want timestamps
}
