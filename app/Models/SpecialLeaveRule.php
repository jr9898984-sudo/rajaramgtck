<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SpecialLeaveRule extends Model
{
    use HasFactory;

    protected $table = 'special_leave_rules';

    protected $fillable = [
        'company_leave_policy_id',
        'min_service_days',
        'extra_conditions',
    ];

    protected $casts = [
        'extra_conditions' => 'array',
    ];

    public function policy()
    {
        return $this->belongsTo(CompanyLeavePolicy::class, 'company_leave_policy_id');
    }
}
