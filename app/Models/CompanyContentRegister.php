<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CompanyContentRegister extends Model
{
    //
    protected $table = 'company_content_register'; // Table name
    protected $primaryKey = 'id'; // Primary key
    public $timestamps = true; // Enable timestamps

    protected $fillable = [
        'page_id',
        'company_id',
        'entity_id',
        'branch_id',
        'status',
        'header_details',
        'status'
    ];
       // Relationships
       public function page()
       {
           return $this->belongsTo(ContentRegister::class, 'page_id');
       }
   
       public function company()
       {
           return $this->belongsTo(CompanyModel::class, 'company_id');
       }
   
       public function entity()
       {
           return $this->belongsTo(CompanyEntity::class, 'entity_id', 'company_entity_id');
       }
   
       public function branch()
       {
           return $this->belongsTo(BranchEntity::class, 'branch_id', 'branch_entity_id');
       }
}
