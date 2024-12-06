<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LeaveTypes extends Model
{
    protected $table = 'leave_types';

    // Specify the primary key (optional if it's 'id')
    protected $primaryKey = 'leavetype_id';

    // Disable timestamps if not needed (optional)
    public $timestamps = true;
    
    // Specify fillable attributes
    protected $fillable = [
        'leave_type_names ',
        'company_id	',
        'company_entity_id',
        'branch_entity_id',
        'is_active',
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
        // Select 'branch_entity_name' along with the id
        return $this->belongsTo(BranchEntity::class, 'branch_entity_id')->select('branch_entity_id', 'branch_name');
    }

    // Active scope
    public function scopeActive($query)
    {
        return $query->where('is_active', 1);  // Only fetch records where 'is_active' is 1 (active)
    }
}
