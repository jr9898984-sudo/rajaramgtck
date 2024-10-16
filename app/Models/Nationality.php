<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Nationality extends Model
{
    use HasFactory;

    protected $table = 'nationalities';

    protected $primaryKey = 'nationality_id';

    // Specify which attributes can be mass-assigned
    protected $fillable = ['country_code', 'nationality_name'];

    // You can disable timestamps if they are not being used
    // public $timestamps = false;
}
