<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\CompanyModel;
use App\Models\CompanyEntity;  // Add the CompanyEntity model
use App\Models\BranchEntity;   // Add the BranchEntity model

class LeavePolicy extends Model
{
    use HasFactory;

    protected $table = 'leave_policies';
    protected $primaryKey = 'policy_id';
    protected $fillable = ['company_id', 'company_entity_id', 'branch_entity_id', 'leave_type', 'allowed_days_per_year', 'carry_over_days', 'is_active'];

    // Company relationship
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
