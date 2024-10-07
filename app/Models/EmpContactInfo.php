<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmpContactInfo extends Model
{
    use HasFactory;

    // Table name
    protected $table = 'emp_contact_info';

    // Primary key
    protected $primaryKey = 'con_id';

    // Auto-incrementing primary key (default is true, so can be omitted)
    public $incrementing = true;

    // Fillable fields
    protected $fillable = [
        'mobile_number',
        'alternate_mobile_number',
        'official_email',
        'personal_email',
        'work_phone_number',
    ];
}
