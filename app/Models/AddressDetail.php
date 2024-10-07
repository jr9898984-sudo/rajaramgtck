<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AddressDetail extends Model
{
    use HasFactory;

    // Specify the table associated with the model (optional if it follows Laravel's conventions)
    protected $table = 'address_detail';

    // Specify the primary key (optional if it's 'id')
    protected $primaryKey = 'address_id';

    // Disable timestamps if not needed (optional)
    public $timestamps = true;

    // Specify fillable attributes (optional)
    protected $fillable = [
        'present_address',
        'present_address_postal_code',
        'present_address_state',
        'present_address_country',
        'permanent_address',
        'permanent_address_postal_code',
        'permanent_address_state',
        'permanent_address_country',
    ];

    // Specify hidden attributes (optional)
    protected $hidden = [
        // Add any attributes you want to hide from arrays or JSON
    ];
}
