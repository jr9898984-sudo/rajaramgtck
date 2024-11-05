<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AddressDetail extends Model
{
    use HasFactory;

    // Specify the table associated with the model (optional if it follows Laravel's conventions)
    protected $table = 'address_details'; 

    // Specify the primary key (optional if it's 'id')
    protected $primaryKey = 'address_id'; 

    // Disable timestamps if not needed (optional)
    public $timestamps = true; 

    // Specify fillable attributes
    protected $fillable = [
        'current_address_line1',
        'current_city',
        'current_state',
        'current_zip_code',
        'current_country',
        'permanent_address_line1',
        'permanent_city',
        'permanent_state',
        'permanent_zip_code',
        'permanent_country',
        'emp_personal_details_id',
        'is_active',
    ];

    // Specify hidden attributes (optional)
    protected $hidden = [
        // Add any attributes you want to hide from arrays or JSON
    ];
}
