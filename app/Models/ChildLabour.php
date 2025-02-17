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
        'branch_code',
        'remarks',
    ];

    // The attributes that should be cast to native types.
    protected $casts = [
        'date_of_birth' => 'date',
        'date_of_joining' => 'date',
        'wages_paid' => 'decimal:2',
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
