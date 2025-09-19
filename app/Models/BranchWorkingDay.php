<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BranchWorkingDay extends Model
{
    use HasFactory;

    protected $table = 'branch_working_days';

    protected $fillable = [
        'branch_id',
        'working_days_per_week',
    ];

    public function branch()
    {
        return $this->belongsTo(CompanyBranch::class, 'branch_id', 'branch_entity_id');
    }
}
