<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HolidayModel extends Model
{
    use HasFactory;

    protected $table = 'master_holidays';

    // Specify the primary key (optional if it's 'id')
    protected $primaryKey = 'holiday_id';

    // Disable timestamps if not needed (optional)
    public $timestamps = true;
    
    // Specify fillable attributes
    protected $fillable = [
        'state_id ',
        'holiday_name	',
        'date',
        'holiday_type',
        'is_active',
    ];

}
