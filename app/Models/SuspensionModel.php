<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SuspensionModel extends Model
{
    protected $table = 'suspension';

    // Specify the primary key
    protected $primaryKey = 'suspension_id';
    public $timestamps = false;

    protected $fillable = ['company_id',
     'company_entity_id',
     'branch_entity_id',
     'employee_id',
     'nature_of_misconduct',
     'date_of_suspension',
     'commencement_start_date',
     'commencement_end_date',
     'result_of_enquiry',
     'percentage_subsistance_allowance',
     'amount_of_subsistance_allowance_paid',
     'suspension_remarks',
     'branch_code',
     'date_of_offence',
     'subsistence_allowance_period',
     'punishment',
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
