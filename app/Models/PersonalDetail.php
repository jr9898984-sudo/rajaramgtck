<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PersonalDetail extends Model
{
    use HasFactory;

    // Specify the table associated with the model (optional if it follows Laravel's conventions)
    protected $table = 'personal_detail';

    // Specify the primary key (optional if it's 'id')
    protected $primaryKey = 'system_id';

    // Disable timestamps if not needed (optional)
    public $timestamps = true;

    // Specify fillable attributes
    protected $fillable = [
        'employee_id',
        'first_name',
        'middle_name',
        'last_name',
        'full_name',
        'date_of_birth',
        'age',
        'place_of_birth',
        'father_name',
        'mother_name',
        'marital_status',
    ];

    // Specify hidden attributes (optional)
    protected $hidden = [
        // Add any attributes you want to hide from arrays or JSON
    ];
}
