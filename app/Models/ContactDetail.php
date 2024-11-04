<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ContactDetail extends Model
{
    use HasFactory;

    protected $table = 'contact_detail';
    protected $primaryKey = 'contact_id';
    public $timestamps = true;

    protected $fillable = [
        'mobile_number',
        'alternate_mobile_number',
        'official_email_id',
        'personal_email_id',
        'work_phone_number',
        'is_active', 
    ];

    protected $hidden = [];
}
