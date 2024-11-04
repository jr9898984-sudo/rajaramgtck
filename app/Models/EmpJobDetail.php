<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class EmpJobDetail extends Model
{
    use HasFactory;

    protected $table = 'emp_job_detail'; // Table name
    protected $primaryKey = 'job_id'; // Primary key

    public $timestamps = true; // Use timestamps for created_at and updated_at

    protected $fillable = [
        'employee_id',           // Ensure this is filled correctly
        'company_id',
        'company_entity_id',
        'company_branch_id',
        'department',
        'grade',
        'band',
        'designation',
        'reporting_manager_name',
        'work_location',
        'employment_type',
        'employee_status',
        'is_active',
    ];

    public function personalDetails()
    {
        return $this->belongsTo(EmpPersonalDetail::class, 'employee_id'); // Ensure relationship is correctly defined
    }

    // Additional relationships can be defined as needed
}
