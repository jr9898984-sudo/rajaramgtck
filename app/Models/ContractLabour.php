<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContractLabour extends Model
{
    protected $table = 'contract_labour';

    // Specify the primary key
    protected $primaryKey = 'contract_labour_id';
    public $timestamps = false;

    protected $fillable = ['company_id',
     'company_entity_id',
     'branch_entity_id',
     'contract_labour_name',
     'contract_labour_address',
     'contract_start_date',
     'contract_end_date',
     'nature_of_work',
     'no_of_contract_workmen_employed',
     'no_of_days_worked',
     'no_of_mandays_worked',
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
