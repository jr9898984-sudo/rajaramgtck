<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SubPayRegister extends Model
{
    use HasFactory;

    protected $table = 'sub_pay_registers'; // Table name
    protected $primaryKey = 'id'; // Primary key

    protected $fillable = [
        'employee_id',
        'branch_entity_id',
        'pay_reg_id',
        'basic',
        'hra',
        'esi',
        'pf',
        'pt',
        'salary_advance',
        'net_payable',
        'timestamp',
        'is_active',
    ];

   
}
