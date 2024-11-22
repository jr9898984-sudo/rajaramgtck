<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmpFormDetailModel extends Model
{
    use HasFactory;


    protected $table = 'empy_form_details';
    protected $primaryKey = 'form_id';
    protected $fillable = [
        'form_name	',
         'is_active',

    ];
}
