<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PolicyGroup extends Model
{
    use HasFactory;

    protected $table = 'policy_groups';

    protected $fillable = [
        'branch_id',
        'name',
        'description',
    ];

    public function branch()
    {
        return $this->belongsTo(CompanyBranch::class, 'branch_id');
    }

    public function leaveTypes()
    {
        return $this->hasMany(PolicyGroupLeaveType::class, 'policy_group_id');
    }
}
