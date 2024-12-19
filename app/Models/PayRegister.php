<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PayRegister extends Model
{
    //
    protected $table = 'pay_register';

    protected $primaryKey = 'pay_reg_id';

    // Specify which attributes can be mass-assigned
    protected $fillable = ['employee_id','emp_details', 'monthly_start_date', 'monthly_end_date','branch_entity_id'];
 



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
        // Select 'branch_entity_name' along with the id
        return $this->belongsTo(BranchEntity::class, 'branch_entity_id')->select('branch_entity_id', 'branch_name');
    }
    public function branchstates()
    {
        // Select 'branch_entity_name' along with the id
        return $this->belongsTo(State::class, 'id')->select('id', 'state_name');
    }


    // Active scope
    public function scopeActive($query)
    {
        return $query->where('is_active', 1);  // Only fetch records where 'is_active' is 1 (active)
    }
}
