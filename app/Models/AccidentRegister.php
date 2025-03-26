<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AccidentRegister extends Model
{
    protected $table = 'accident_register';

    // Specify the primary key
    protected $primaryKey = 'accident_id';
    public $timestamps = false;

    protected $fillable = ['company_id',
        'company_entity_id',
        'branch_entity_id',
        'branch_code',
        'employee_id',
        'date_of_notice',
        'time_of_notice',
        'insurance_no',
        'cause_of_injury',
        'nature_of_injury',
        'date_of_injury',
        'time_of_injury',
        'place_of_injury',
        'activity_at_time_of_accident',
        'person_giving_notice',
        'person_entry_in_accident_book',
        'witness_one',
        'witness_two',
        'remarks',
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
