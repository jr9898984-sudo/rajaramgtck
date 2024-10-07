<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ContactDetail extends Model
{
    use HasFactory;

    // Specify the table associated with the model (optional if it follows Laravel's conventions)
    protected $table = 'contact_detail';

    // Specify the primary key (optional if it's 'id')
    protected $primaryKey = 'contact_id';

    // Disable timestamps if not needed (optional)
    public $timestamps = true;

    // Specify fillable attributes
    protected $fillable = [
        'mobile_number',
        'alternate_mobile_number',
        'official_email_id',
        'personal_email_id',
        'work_phone_number',
    ];

    // Specify hidden attributes (optional)
    protected $hidden = [
        // Add any attributes you want to hide from arrays or JSON
    ];
}
