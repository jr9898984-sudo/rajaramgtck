<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AttendanceRegister extends Model
{
    protected $table = 'attendance_register'; // Table name
    protected $primaryKey = 'attendance_reg_id'; // Primary key column

    // Specify which attributes can be mass-assigned
    protected $fillable = [
        'employee_id',
        'emp_details',
        'monthly_start_date',
        'monthly_end_date',
        'branch_entity_id',
    ];

    // Relationship with EmpCompanyTable
    public function empCompanyTable()
    {
        return $this->belongsTo(EmpCompanyTable::class, 'branch_entity_id', 'company_branch_id')
            ->select([
                'emp_company_table.company_id',           // Fully qualified column name
                'emp_company_table.employee_personal_id',
                'emp_company_table.employee_id',
                'emp_company_table.employee_personal_id',
                'emp_company_table.company_entity_id',
                'emp_company_table.company_branch_id',
            ]);
    }

    // Relationship with CompanyModel through EmpCompanyTable
    public function company()
    {
        return $this->hasOneThrough(
            CompanyModel::class,
            EmpCompanyTable::class,
            'company_branch_id',  // Foreign key on EmpCompanyTable
            'company_id',         // Foreign key on CompanyModel
            'branch_entity_id',   // Local key on AttendanceRegister
            'company_id'          // Local key on EmpCompanyTable
        )->select([
            'company.company_id', // Fully qualified column name
            'company.company_name',
        ]);
    }

    // Relationship with CompanyEntity through EmpCompanyTable
    public function companyEntity()
    {
        return $this->hasOneThrough(
            CompanyEntity::class,
            EmpCompanyTable::class,
            'company_branch_id',   // Foreign key on EmpCompanyTable
            'company_entity_id',   // Foreign key on CompanyEntity
            'branch_entity_id',    // Local key on AttendanceRegister
            'company_entity_id'    // Local key on EmpCompanyTable
        )->select([
            'company_entity.company_entity_id', // Fully qualified column name
            'company_entity.entity_name',
        ]);
    }

    // Relationship with BranchEntity
// Relationship with BranchEntity
public function branchEntity()
{
    // Ensure the correct column name is used for the relationship
    return $this->belongsTo(BranchEntity::class, 'branch_entity_id', 'branch_entity_id')  // Make sure the foreign key and local key are correct
        ->select([
            'branch_entity_id', // Column exists in BranchEntity
            'branch_name',      // Adjust this based on actual column name in the BranchEntity table
        ]);
}


    // Scope to fetch active records
    public function scopeActive($query)
    {
        return $query->where('is_active', 1); // Only fetch records where 'is_active' is 1 (active)
    }
}
