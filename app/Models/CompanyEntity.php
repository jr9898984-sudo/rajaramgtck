<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CompanyEntity extends Model
{
    use HasFactory;

    protected $table = 'company_entity';
    protected $primaryKey = 'company_id';

    protected $fillable = [
        'company_entity_id',
        'group_name', 
        'company_type',
        'entity_name',
        'registered_office_address',
        'branch_address',
        'branch_code',
        'branch_name',
        'branch_state',
        'number_of_states',
        'number_of_branch_offices',
        'gst_number',
        'pf_code_number',
        'pan',
        'lin_number',
        'tan',
        'incorporation_date',
        'commencement_date',
        'entity_type',
        'entity_category',
        'number_of_employees',
        'number_of_contractors',
        'number_of_contract_employees',
        'nature_of_work',
        'director_name',
    ];

    // If you want to manage timestamps manually
    public $timestamps = true; // This will use created_at and updated_at fields
    public function company()
    {
        return $this->belongsTo(CompanyModel::class, 'company_id');
    }
    public function branches()
    {
        return $this->hasMany(BranchEntity::class, 'company_entity_id');  // Adjust foreign key if necessary
    }
    public function branch()
    {
        return $this->hasMany(BranchEntity::class, 'company_entity_id', 'company_entity_id');  // Adjust foreign key if necessary
    } 

}
