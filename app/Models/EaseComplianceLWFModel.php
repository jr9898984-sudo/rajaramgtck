<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EaseComplianceLWFModel extends Model
{
    protected $table = 'ease_compliance_lwf';

    // Specify the primary key
    protected $primaryKey = 'ease_compliance_id';
    public $timestamps = false;

    protected $fillable = ['employee_id',
     'branch_entity_id',
     'category',
     'ease_compliance_date',
     'esc_start_date',
     'esc_end_date',
     'is_active'];
}
