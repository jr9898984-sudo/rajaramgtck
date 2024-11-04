<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class IdentityInformation extends Model
{
    use HasFactory;

    // Specify the table associated with the model (optional if it follows Laravel's conventions)
    protected $table = 'identity_information';

    // Specify the primary key (optional if it's 'id')
    protected $primaryKey = 'idef_id';

    // Disable timestamps if not needed (optional)
    public $timestamps = true;

    // Specify fillable attributes
    protected $fillable = [
        'aadhaar_card_number',
        'pan_card_number',
        'emp_personal_details_id',
        'pdf_image_path',
        'adhar_image_path',
        'is_active',



    ];

    // Specify hidden attributes (optional)
    protected $hidden = [
        // Add any attributes you want to hide from arrays or JSON
    ];
}
