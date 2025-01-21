<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PayRegister extends Model
{
    // Define the table name
    protected $table = 'pay_register';

    // Define the primary key
    protected $primaryKey = 'pay_reg_id';

    // Specify which attributes can be mass-assigned
    protected $fillable = [
        'employee_id',
        'emp_details',
        'monthly_start_date',
        'monthly_end_date',
        'branch_entity_id',
        'company_id', // Include this if 'company_id' exists in the table
        'is_active',
    ];

    // Relationship with EmpCompanyTable
    public function empCompanyTable()
    {
        return $this->belongsTo(EmpCompanyTable::class, 'company_branch_id')->select([
            'emp_comapny_job_id',
            'employee_id',
            'employee_personal_id',
            'company_id',
            'company_entity_id',
            'company_branch_id',
        ]);
    }

    // Relationship with CompanyModel
    public function company()
    {
        return $this->belongsTo(CompanyModel::class, 'company_id')->select([
            'company_id',
            'company_name',
        ]);
    }

    // Relationship with CompanyEntity
    public function companyEntity()
    {
        return $this->belongsTo(CompanyEntity::class, 'branch_entity_id')->select([
            'company_entity_id',
            'entity_name',
        ]);
    }

    // Relationship with BranchEntity
    public function branchEntity()
    {
        return $this->belongsTo(BranchEntity::class, 'branch_entity_id')->select([
            'branch_entity_id',
            'branch_name',
        ]);
    }

    // Active scope to fetch active records
    public function scopeActive($query)
    {
        return $query->where('is_active', 1); // Only fetch records where 'is_active' is 1 (active)
    }
}
