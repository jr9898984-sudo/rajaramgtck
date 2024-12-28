<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CompanyHolidaysModel extends Model
{
    protected $table = 'company_holidays_list';

    protected $fillable = [
        'company_id','entity_id','branch_id','holiday_id', 'is_active' 

    ];

    protected $primaryKey ="company_holidays_id";
}
