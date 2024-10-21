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
        'registered_office_address',
        'branch_address',
        'branch_code',
        'branch_name',
        'branch_state',
        'branch_city',
        'number_of_states',
        'number_of_branch_offices',
        'gst_number',
        'pf_code_number',
        'pan',
        'lin_number',
        'tan',
        'incorporation_date',
        'commencement_date',
        'number_of_employees',
        'number_of_contractors',
        'number_of_contract_employees',
        'location_code',
         'entity_category'
    ];

    public $timestamps = true; // This will use created_at and updated_at fields
    public function companyEntity()
    {
        return $this->belongsTo(CompanyEntity::class, 'company_entity_id');  // Adjust foreign key if necessary
    }
    public function branches()
    {
    return $this->hasMany(BranchEntity::class, 'company_entity_id');
    }

}
