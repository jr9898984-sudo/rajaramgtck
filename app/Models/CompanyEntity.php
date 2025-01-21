<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CompanyEntity extends Model
{
    use HasFactory;

    // Define the table
    protected $table = 'company_entity';
    protected $primaryKey = 'company_entity_id';

    // Define fillable fields for mass assignment
    protected $fillable = [
        'company_entity_id',
        'entity_name',
        'entity_reg_office_address',
        'entity_state_id',
        'entity_city_id',
        'gst_number',
        'pf_code_number',
        'pan',
        'lin_number',
        'tan',
        'incorporation_date',
        'commencement_date',
        'entity_type_id',
        'esic_number',
        'is_active',
        'pan_doc_path',
        'gst_doc_path',
       ' esic_doc_path',
        'pf_doc_path',
        'esic_number',
        'incorporation_certificate_path',
        'nature_of_work',
    ];

    // Enable timestamps for created_at and updated_at
    public $timestamps = true;

    // Define relationship to CompanyModel (many-to-one)
    public function company()
    {
        return $this->belongsTo(CompanyModel::class, 'company_id');
    }

    // Define relationship to BranchEntity (one-to-many)
    public function branches()
    {
        return $this->hasMany(BranchEntity::class, 'company_entity_id');  // Adjust foreign key if necessary
    }
    // CompanyEntity.php
public function maternityBenefits()
{
    return $this->hasMany(Maternity_Benefit::class, 'company_entity_id');
}

}
