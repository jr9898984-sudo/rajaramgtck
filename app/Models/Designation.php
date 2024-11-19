<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Designation extends Model
{
    use HasFactory;
    protected $table = 'designation';

    
    // Specify the primary key
    protected $primaryKey = 'designation_id';
    protected $fillable = [
        'company_id',
        'company_entity_id',
        'company_branch_id',
        'designation_name',
        'is_active',
        
    ];
}
  

