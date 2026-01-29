<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BranchEntity extends Model
{
    use HasFactory;

    protected $table = 'company_branch';

    // Specify the primary key field
    protected $primaryKey = 'branch_entity_id'; // Set your primary key here

    protected $fillable = [
        'company_entity_id',
        'company_id',
        'branch_address',
        'branch_name',
        'branch_state_id',
        'branch_city_id',
        'commencement_date',
        'branch_category_id',
        'location_code',
        'reg_no',
        'emp_name',
        'branch_manager',
        'mobile_number',
        'Emp_mail',
        'registration_date',
        'branch_prefix',
        'lwf_number',
        'pt_number',
        'lwf_doc_path',
        'pt_doc_path',
        'se_doc_path',
        'working_from_time',
        'working_to_time',
        'interval_from_time',
        'interval_to_time',
        'working_days',
        // 'no_of_on_roll_employees',
        // 'no_of_off_roll_employees',
        'is_active',
    ];

    public $timestamps = true; // This will use created_at and updated_at fields

    public function companyEntity()
    {
        return $this->hasMany(BranchEntity::class, 'company_entity_id');
    }
    // CompanyBranch.php
public function maternityBenefits()
{
    return $this->hasMany(Maternity_Benefit::class, 'company_branch_id');
}

}
