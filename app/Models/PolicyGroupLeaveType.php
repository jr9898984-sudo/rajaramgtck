<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PolicyGroupLeaveType extends Model
{
    use HasFactory;

    protected $table = 'policy_group_leave_types';

    protected $fillable = [
        'policy_group_id',
        'company_leave_policy_id',
    ];

    public function policyGroup()
    {
        return $this->belongsTo(PolicyGroup::class, 'policy_group_id');
    }

    public function companyLeavePolicy()
    {
        return $this->belongsTo(CompanyLeavePolicy::class, 'company_leave_policy_id');
    }
}
