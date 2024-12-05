<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\CompanyModel ;

class LeavePolicy extends Model
{
    use HasFactory;

    protected $table = 'leave_policies';
    protected $primaryKey = 'policy_id';
    protected $fillable = ['company_id', 'leave_type', 'allowed_days_per_year', 'carry_over_days', 'is_active'];

   // In the LeavePolicy Model
public function company()
{
    // Ensure that we are selecting the 'company_name' along with the id
    return $this->belongsTo(CompanyModel::class, 'company_id')->select('company_id', 'company_name');

}

    // Active scope
    public function scopeActive($query)
    {
        return $query->where('is_active', 1);  // Only fetch records where 'is_active' is 1 (active)
    }
}
