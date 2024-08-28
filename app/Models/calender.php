<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class calender extends Model
{

    protected $table = 'calender_data';
    protected $primaryKey = 'id';
    use HasFactory;
}
