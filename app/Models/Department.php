<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Department extends Model
{
    use HasFactory;
    protected $table = 'department';

    
    // Specify the primary key
    protected $primaryKey = 'department_id';

    // protected $fillable = ['id', 'name','is_active'];
    protected $fillable = [
        'company_id',
        'company_entity_id',
        'company_branch_id',
        'department_name',
        'is_active',
        
    ];
}
