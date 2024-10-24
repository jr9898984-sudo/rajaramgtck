<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CompanyEntity extends Model
{
    use HasFactory;

    protected $table = 'company_entity';
    protected $primaryKey = 'company_entity_id';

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
