<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Directors extends Model
{
    use HasFactory;
    protected $table = 'directors';

    
    // Specify the primary key
    protected $primaryKey = 'director_id';
    protected $fillable = [
        'director_id',
        'company_entity_id',
        'director_names',
        'compliance_lead',
        'is_active',
        
    ];
}
