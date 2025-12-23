<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DeductionRegister extends Model
{
    // Table name
    protected $table = 'deduction_registers';

    // Primary key
    protected $primaryKey = 'ded_reg_id';

    // Auto-incrementing primary key
    public $incrementing = true;

    // Primary key type
    protected $keyType = 'int';

    // Timestamps (created_at, updated_at)
    public $timestamps = true;

    // Fillable columns
    protected $fillable = [
        'employee_personal_id',
        'state_id',
        'branch_id',
        'wage_start_date',
        'wage_end_date',
        'wages_payable',
        'amount_deducted',
        'fault_for_which_deduction_made',
        'date_of_deduction',
        'emp_cause',
        'amount_deduction_utilized_purpose',
        'date_of_utilization',
        'balance_employer',
        'acts_approved',
        'remarks',
        'bonus_exgratia_amount',
        'other_bonus_paid',
        'total_bonus_paid',
        'bonus_paid_date',
        'bonus_advance_amount', 
        'bonus_advance_date',
        'income_tax_deducted',
        'is_active',
        'created_at',
        'updated_at',
    ];

     public function company()
    {
        // Ensure that we are selecting the 'company_name' along with the id
        return $this->belongsTo(CompanyModel::class, 'company_id')->select('company_id', 'company_name');
    }

    // Company Entity relationship
    public function companyEntity()
    {
        // Select 'company_entity_name' along with the id
        return $this->belongsTo(CompanyEntity::class, 'company_entity_id')->select('company_entity_id', 'entity_name');
    }

    // Branch Entity relationship
    public function branchEntity()
    {
        return $this->belongsTo(BranchEntity::class, 'branch_id', 'branch_entity_id')
                    ->select('branch_entity_id', 'branch_name');
    }


    // Active scope
    public function scopeActive($query)
    {
        return $query->where('is_active', 1);  // Only fetch records where 'is_active' is 1 (active)
    }

}
