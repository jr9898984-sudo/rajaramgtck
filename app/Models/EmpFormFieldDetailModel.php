<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmpFormFieldDetailModel extends Model
{
    use HasFactory;

    protected $table = 'field_for_empy_form';
    protected $primaryKey = 'f_emp_id';

    protected $fillable = [
        'field_name',
        'input_type',
         'is_active',

    ];
}
