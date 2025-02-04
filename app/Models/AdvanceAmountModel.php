<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AdvanceAmountModel extends Model
{
    protected $table = 'advance_amount';

    // Specify the primary key
    protected $primaryKey = 'advance_amount_id';
    public $timestamps = false;

    protected $fillable = ['company_id',
     'company_entity_id',
     'branch_entity_id',
     'employee_id',
     'month',
     'advance_amount_paid',
     'advance_amount_date',
     'advance_purpose',
     'no_of_advance_installment',
     'postponements_advance_date',
     'postponements_granted',
     'date_of_total_amount_repaid',
     'remarks',
     'branch_code',
     'is_active'];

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

    // Active scope
    public function scopeActive($query)
    {
        return $query->where('is_active', 1);  // Only fetch records where 'is_active' is 1 (active)
    }

}
