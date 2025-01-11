<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ChildLabour extends Model
{
    use HasFactory;

    // The table associated with the model.
    protected $table = 'child_labour';

    // The attributes that are mass assignable.
    protected $fillable = [
        'id',
        'branch_entity_id',
        'child_name',
        'employer_name_address',
        'month_year',
        'father_name',
        'date_of_birth',
        'permanent_address',
        'date_of_joining',
        'daily_hours_of_work',
        'nature_of_work',
        'intervals_of_rest',
        'wages_paid',
        'remarks',
    ];

    // The attributes that should be cast to native types.
    protected $casts = [
        'date_of_birth' => 'date',
        'date_of_joining' => 'date',
        'wages_paid' => 'decimal:2',
    ];

    // Relationship with Company through the company_branch table
    public function company()
    {
        // Assuming 'company_branch' links 'ChildLabour' and 'Company' through 'branch_entity_id'
        return $this->belongsToThrough(Company::class, CompanyBranch::class, 'branch_entity_id', 'company_id');
    }

    // Relationship with BranchEntity (company_branch table)
    public function branchEntity()
    {
        return $this->belongsTo(CompanyBranch::class, 'branch_entity_id');
    }
}
